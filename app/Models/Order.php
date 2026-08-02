<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Traits\HasBranch;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasBranch, HasFactory;

    protected static function booted(): void
    {
        static::saved(function (Order $order) {
            $deductStatuses = ['processing', 'shipped', 'delivered', 'completed'];

            if (
                (in_array($order->status, $deductStatuses, true) || $order->payment_status === 'paid')
                && ! $order->stock_deducted_at
            ) {
                try {
                    $order->deductStock();
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::error('Auto stock deduction failed for order ' . $order->order_number . ': ' . $e->getMessage());
                }
            }

            // Send email if status was changed
            if ($order->wasChanged('status') && $order->user?->email) {
                try {
                    \Illuminate\Support\Facades\Mail::to($order->user->email)
                        ->queue(new \App\Mail\OrderStatusUpdatedMail($order));
                    \Illuminate\Support\Facades\Log::info("Status update email queued for order {$order->order_number} to {$order->status}");
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::error("Failed to send status update email for order {$order->order_number}: " . $e->getMessage());
                }
            }
        });
    }

    public const STATUS_PENDING = 'pending';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_SHIPPED = 'shipped';
    public const STATUS_DELIVERED = 'delivered';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_REFUNDED = 'refunded';

    protected $fillable = [
        'order_number',
        'user_id',
        'branch_id',
        'status',
        'subtotal',
        'tax_percentage',
        'tax_amount',
        'shipping_fee',
        'discount_percentage',
        'discount_amount',
        'total_amount',
        'shipping_address_id',
        'billing_address_id',
        'payment_status',
        'payment_method',
        'notes',
        'stock_deducted_at',
    ];

    protected $casts = [
        'stock_deducted_at' => 'datetime',
        'subtotal' => 'decimal:2',
        'tax_percentage' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'shipping_fee' => 'decimal:2',
        'discount_percentage' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function shippingAddress(): BelongsTo
    {
        return $this->belongsTo(Address::class, 'shipping_address_id');
    }

    public function billingAddress(): BelongsTo
    {
        return $this->belongsTo(Address::class, 'billing_address_id');
    }

    public function getStatusEnumAttribute(): OrderStatus
    {
        return OrderStatus::from($this->status);
    }

    public static function statusOptions(): array
    {
        return OrderStatus::values();
    }

    public static function statusLabel(string $status): string
    {
        return OrderStatus::from($status)->label();
    }

    public static function paymentStatusLabel(string $status): string
    {
        $isEnglish = app()->getLocale() === 'en';

        return match ($status) {
            'pending' => $isEnglish ? 'Pending' : 'قيد الانتظار',
            'paid' => $isEnglish ? 'Paid' : 'مدفوع',
            'failed' => $isEnglish ? 'Failed' : 'فشل الدفع',
            default => $status,
        };
    }

    public static function paymentMethodLabel(string $method): string
    {
        $isEnglish = app()->getLocale() === 'en';

        return match ($method) {
            'cod' => $isEnglish ? 'Cash on delivery' : 'الدفع عند الاستلام',
            'card' => $isEnglish ? 'Card' : 'بطاقة بنكية',
            'bank_transfer' => $isEnglish ? 'Bank transfer' : 'تحويل بنكي',
            default => str_replace('_', ' ', ucfirst($method)),
        };
    }

    public function markAsPaid(string $provider): bool
    {
        if ($this->payment_status === 'paid') {
            return false;
        }

        return $this->update([
            'payment_status' => 'paid',
            'status' => self::STATUS_PROCESSING,
            'notes' => ($this->notes ? $this->notes."\n" : '')."Paid via {$provider} at ".now(),
        ]);
    }

    public function deductStock(): void
    {
        if ($this->stock_deducted_at) {
            return;
        }

        $this->loadMissing('items.product');

        \Illuminate\Support\Facades\DB::transaction(function () {
            foreach ($this->items as $item) {
                $branchId = $this->branch_id ?? $item->product?->branch_id;

                if (! $branchId) {
                    throw new \Exception('No branch_id for order ' . $this->order_number);
                }

                $inventory = Inventory::where('product_id', $item->product_id)
                    ->where('branch_id', $branchId)
                    ->lockForUpdate()
                    ->first();

                if (! $inventory) {
                    $inventory = Inventory::create([
                        'product_id' => $item->product_id,
                        'branch_id' => $branchId,
                        'quantity' => 0,
                    ]);
                }

                if ($inventory->quantity < $item->quantity) {
                    throw new \Exception('Not enough stock for product: ' . ($item->product?->display_name ?? $item->product_name));
                }

                $inventory->decrement('quantity', $item->quantity);

                Product::where('id', $item->product_id)
                    ->decrement('stock_quantity', $item->quantity);
            }

            $this->forceFill(['stock_deducted_at' => now()])->save();
        });
    }

    public function restoreStock(): void
    {
        if (! $this->stock_deducted_at) {
            return;
        }

        $this->loadMissing('items.product');

        \Illuminate\Support\Facades\DB::transaction(function () {
            foreach ($this->items as $item) {
                $branchId = $this->branch_id ?? $item->product?->branch_id;

                if (! $branchId) {
                    continue;
                }

                $inventory = Inventory::where('product_id', $item->product_id)
                    ->where('branch_id', $branchId)
                    ->lockForUpdate()
                    ->first();

                if ($inventory) {
                    $inventory->increment('quantity', $item->quantity);
                }

                Product::where('id', $item->product_id)
                    ->increment('stock_quantity', $item->quantity);
            }

            $this->forceFill(['stock_deducted_at' => null])->save();
        });
    }
}
