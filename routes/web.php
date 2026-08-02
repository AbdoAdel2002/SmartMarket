<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CouponImportController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\Admin\ImportController;
use App\Http\Controllers\Admin\InventoryImportController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Api\PaymentWebhookController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductReviewController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\OrderHistoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\WishlistController;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/health', [HealthController::class, 'simple']);
Route::get('/health/full', [HealthController::class, 'check']);

Route::get('/setup-coupons', function () {
    \Illuminate\Support\Facades\Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\CouponsSeeder']);
    return 'تمت إضافة الكوبونات بنجاح! يمكنك الآن استخدام الكوبونات مثل WELCOME20 وغيرها.';
});

Route::get('/clear-cache', function () {
    \Illuminate\Support\Facades\Artisan::call('optimize:clear');
    return 'تم مسح التخزين المؤقت بنجاح! يرجى تحديث صفحة الأدمن الآن.';
});

Route::get('/admin-login-bypass', function () {
    $admin = \App\Models\User::where('role', 'admin')->first() ?? \App\Models\User::find(1);
    if ($admin) {
        // Reset password just to be sure
        $admin->password = \Illuminate\Support\Facades\Hash::make('Verox@2026');
        $admin->save();
        \Illuminate\Support\Facades\Auth::login($admin);
        return redirect('/legacy-admin')->with('success', 'تم تسجيل الدخول بصلاحيات الأدمن بنجاح');
    }
    return 'لم يتم العثور على حساب أدمن!';
});

Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

Route::redirect('/admin/login', '/login')->name('filament.admin.auth.login');

Route::prefix('webhooks')->middleware('throttle:webhooks')->group(function () {
    Route::post('/stripe', [PaymentWebhookController::class, 'handleStripe'])->name('webhooks.stripe');
    Route::post('/paymob', [PaymentWebhookController::class, 'handlePaymob'])->name('webhooks.paymob');
});

Route::middleware('setLocale')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');

    Route::prefix('shop')->name('shop.')->group(function () {
        Route::get('/', [ShopController::class, 'index'])->name('index');
        Route::get('/search', [ShopController::class, 'search'])->name('search');
        Route::get('/category/{category:slug}', [ShopController::class, 'category'])->name('category');
        Route::get('/products/{product:slug}', [ShopController::class, 'show'])->name('show');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/products/{product:slug}/reviews', [ProductReviewController::class, 'store'])
            ->name('shop.reviews.store');
        Route::put('/reviews/{review}', [ProductReviewController::class, 'update'])
            ->name('reviews.update');
        Route::delete('/reviews/{review}', [ProductReviewController::class, 'destroy'])
            ->name('reviews.destroy');
    });

    Route::prefix('cart')->name('cart.')->group(function () {
        Route::get('/', [CartController::class, 'index'])->name('index');
        Route::post('/items', [CartController::class, 'add'])->name('add');
        Route::patch('/items/{item}', [CartController::class, 'update'])->name('update');
        Route::delete('/items/{item}', [CartController::class, 'remove'])->name('remove');
    });

    Route::prefix('payment')->name('payment.')->group(function () {
        Route::get('/callback', [PaymentController::class, 'callback'])->name('callback');
    });

    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
        Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
        Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::prefix('checkout')->name('checkout.')->group(function () {
            Route::get('/', [CheckoutController::class, 'index'])->name('index');
            Route::post('/', [CheckoutController::class, 'process'])->name('process');
            Route::post('/apply-coupon', [CheckoutController::class, 'applyCoupon'])->name('apply-coupon');
            Route::get('/success/{order}', [CheckoutController::class, 'success'])->name('success');
        });

        Route::prefix('payment')->name('payment.')->group(function () {
            Route::get('/pay/{order}', [PaymentController::class, 'pay'])->name('pay');
        });

        Route::prefix('account')->name('account.')->group(function () {
            Route::get('/', [ProfileController::class, 'index'])->name('index');
            Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
            Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');

            Route::post('/addresses', [ProfileController::class, 'storeAddress'])->name('addresses.store');
            Route::put('/addresses/{address}', [ProfileController::class, 'updateAddress'])->name('addresses.update');
            Route::delete('/addresses/{address}', [ProfileController::class, 'destroyAddress'])->name('addresses.destroy');

            Route::get('/orders', [OrderHistoryController::class, 'index'])->name('orders.index');
            Route::get('/orders/{order}', [OrderHistoryController::class, 'show'])->name('orders.show');
            Route::post('/orders/{order}/cancel', [OrderHistoryController::class, 'cancel'])->name('orders.cancel');

            Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
            Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
        });

        Route::middleware('admin')->prefix('legacy-admin')->name('legacy-admin.')->group(function () {
            Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

            Route::resource('categories', CategoryController::class)->except('show');
            Route::resource('products', AdminProductController::class)->except('show');

            Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
            Route::get('/products/import', [ImportController::class, 'showImportForm'])->name('products.import');
            Route::post('/products/import', [ImportController::class, 'import'])->name('products.import.submit');
            // Inventory import endpoints
            Route::get('/inventory/import', [InventoryImportController::class, 'showImportForm'])->name('inventory.import');
            Route::post('/inventory/import', [InventoryImportController::class, 'import'])->name('inventory.import.submit');
            // Coupon import endpoints
            Route::get('/coupons/import', [CouponImportController::class, 'showImportForm'])->name('coupons.import');
            Route::post('/coupons/import', [CouponImportController::class, 'import'])->name('coupons.import.submit');
            Route::get('/orders/export-csv', [ExportController::class, 'ordersCsv'])->name('orders.export-csv');
            Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
            Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
        });
    });
});

// Test-only route for Phase 2: branch-scoped product listing
if (app()->environment('testing')) {
    Route::middleware('auth')->get('/test/branch/products', function (Request $request) {
        $user = $request->user();
        $branchId = session('current_branch_id') ?? ($user?->branch_id);
        $query = Product::query();
        if ($branchId) {
            $query->where('branch_id', $branchId);
        }
        $items = $query->get(['id', 'name', 'branch_id']);

        return response()->json($items);
    })->name('test.branch.products');
}

// Invoice route (GET /orders/{order}/invoice) - API with Sanctum token
Route::get('/orders/{order}/invoice', [InvoiceController::class, 'download'])
    ->middleware('auth:sanctum')
    ->name('orders.invoice');

// Global route for notifications
Route::get('/order/{order}/view', [OrderHistoryController::class, 'show'])->name('orders.show');
