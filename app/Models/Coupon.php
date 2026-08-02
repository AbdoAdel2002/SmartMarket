<?php

namespace App\Models;

use App\Traits\HasBranch;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasBranch, HasFactory;

    protected $fillable = [
        'code',
        'type',
        'value',
        'min_order_amount',
        'max_uses',
        'used_count',
        'is_active',
        'expires_at',
        'starts_at',
        'ends_at',
        'per_user_limit',
        'flash_sale',
        'flash_type',
        'flash_value',
        'max_discount',
        'branch_id',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'min_order_amount' => 'decimal:2',
        'is_active' => 'boolean',
        'expires_at' => 'datetime',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'per_user_limit' => 'integer',
        'flash_sale' => 'boolean',
        'flash_type' => 'string',
        'flash_value' => 'decimal:2',
        'max_discount' => 'decimal:2',
        'used_count' => 'integer',
        'max_uses' => 'integer',
    ];

    public function isValid(): bool
    {
        if (! $this->is_active) {
            return false;
        }

        if ($this->expires_at && $this->expires_at->isPast()) {
            return false;
        }

        if ($this->max_uses && $this->used_count >= $this->max_uses) {
            return false;
        }

        // Branch check is handled by Global Scope if session is set,
        // but we should allow global coupons (branch_id = null)
        return true;
    }

    public function scopeForBranch($query)
    {
        if (session()->has('current_branch_id')) {
            return $query->where('branch_id', session('current_branch_id'));
        }

        return $query;
    }

    public function scopeVisibleToUser($query, $user = null)
    {
        $user = $user ?? auth()->user();
        if (! $user) {
            return $query;
        }
        if ($user->isAdmin()) {
            return $query;
        }
        if ($user->isManager()) {
            return $query->where('branch_id', $user->branch_id);
        }

        return $query;
    }
}
