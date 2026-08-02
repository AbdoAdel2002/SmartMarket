<?php

namespace App\Providers;

use App\Models\Branch;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\Product;
use App\Policies\BranchPolicy;
use App\Policies\CartPolicy;
use App\Policies\CouponPolicy;
use App\Policies\InventoryPolicy;
use App\Policies\OrderPolicy;
use App\Policies\ProductPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Product::class => ProductPolicy::class,
        Order::class => OrderPolicy::class,
        Cart::class => CartPolicy::class,
        Coupon::class => CouponPolicy::class,
        Inventory::class => InventoryPolicy::class,
        Branch::class => BranchPolicy::class,
    ];

    public function boot()
    {
        $this->registerPolicies();
    }
}
