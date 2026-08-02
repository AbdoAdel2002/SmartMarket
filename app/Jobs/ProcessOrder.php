<?php

namespace App\Jobs;

use App\Models\Order;
use App\Notifications\OrderCreated;
use App\Notifications\OrderStatusChanged;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessOrder implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $backoff = 60;

    public function __construct(
        public Order $order,
        public ?string $oldStatus = null,
        public ?string $newStatus = null
    ) {}

    public function handle(): void
    {
        if ($this->newStatus && $this->oldStatus !== null && $this->oldStatus !== $this->newStatus) {
            $this->order->user?->notify(new OrderStatusChanged(
                $this->order,
                $this->oldStatus,
                $this->newStatus
            ));
        }

        if (! $this->oldStatus && $this->newStatus === 'pending') {
            $this->order->user?->notify(new OrderCreated($this->order));
        }

        if ($this->newStatus === 'paid' || $this->newStatus === 'processing') {
            try {
                $this->order->deductStock();
            } catch (\Throwable $e) {
                Log::error('ProcessOrder: stock deduction failed', [
                    'order_id' => $this->order->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('ProcessOrder job failed', [
            'order_id' => $this->order->id,
            'error' => $exception->getMessage(),
        ]);
    }
}
