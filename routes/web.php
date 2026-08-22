<?php

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\VendorController as AdminVendorController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\SubscriptionAlertController;
use App\Http\Controllers\Vendor\VendorDashboardController;
use App\Http\Controllers\Vendor\ProductController as VendorProductController;
use App\Http\Controllers\Vendor\OrderController as VendorOrderController;
use App\Http\Controllers\Vendor\CustomerController as VendorCustomerController;
use App\Http\Controllers\Vendor\POSController as VendorPOSController;
use App\Http\Controllers\Vendor\DeliveryController as VendorDeliveryController;
use App\Http\Controllers\Vendor\ReportController as VendorReportController;
use App\Http\Controllers\Vendor\FinanceController as VendorFinanceController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Customer\WishlistController as CustomerWishlistController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ============================================
// 1. ROUTES PUBLIQUES (sans paramètres dynamiques)
// ============================================

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/test-mail', function () {
    Mail::raw('Test SMTP Gmail pour rolanddroh@gmail.com', function ($message) {
        $message->to('rolanddroh@gmail.com')
            ->subject('Test SMTP Gmail');
    });

    return 'Email envoyé';
});
Route::get('/search', [HomeController::class, 'search'])->name('search');
Route::get('/category/{slug}', [HomeController::class, 'category'])->name('category');
Route::get('/product/{slug}', [HomeController::class, 'product'])->name('product');
Route::get('/vendors', [HomeController::class, 'vendors'])->name('vendors.index');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');
Route::post('/cart/add', [HomeController::class, 'addToCart'])->name('cart.add');
Route::patch('/cart', [HomeController::class, 'updateCart'])->name('cart.update');
Route::delete('/cart', [HomeController::class, 'removeFromCart'])->name('cart.remove');
Route::get('/cart', [HomeController::class, 'cart'])->name('cart.index');
Route::get('/checkout/success', [HomeController::class, 'checkoutSuccess'])->name('checkout.success');
Route::post('/cart/checkout', [HomeController::class, 'checkout'])->name('cart.checkout');

// ============================================
// 2. AUTHENTIFICATION
// ============================================

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    Route::get('/forgot-password', [PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
});

// ============================================
// 3. ROUTES AUTHENTIFIÉES (sans rôle spécifique)
// ============================================

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::post('/wishlist/toggle', [HomeController::class, 'toggleWishlist'])->name('wishlist.toggle');
    Route::post('/notifications/read', [HomeController::class, 'markNotificationsAsRead'])->name('notifications.read');
});

// ============================================
// 4. ROUTES SUPER-ADMIN (avec préfixe /admin)
// ============================================

Route::middleware(['auth', 'role:super-admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Gestion des vendeurs
        Route::get('/vendors/export', [AdminVendorController::class, 'export'])->name('vendors.export');
        Route::resource('vendors', AdminVendorController::class);
        Route::post('/vendors/{vendor}/approve', [AdminVendorController::class, 'approve'])->name('vendors.approve');
        Route::post('/vendors/{vendor}/pending', [AdminVendorController::class, 'pending'])->name('vendors.pending');
        Route::post('/vendors/{vendor}/suspend', [AdminVendorController::class, 'suspend'])->name('vendors.suspend');
        Route::post('/vendors/{vendor}/activate', [AdminVendorController::class, 'activate'])->name('vendors.activate');
        Route::post('/vendors/{vendor}/withdraw', [AdminVendorController::class, 'withdraw'])->name('vendors.withdraw');

        // Gestion des utilisateurs
        Route::get('/users/export', [AdminUserController::class, 'export'])->name('users.export');
        Route::resource('users', AdminUserController::class);

        // Gestion des catégories
        Route::resource('categories', AdminCategoryController::class);

        // Gestion des produits
        Route::get('/products/export', [AdminProductController::class, 'export'])->name('products.export');
        Route::resource('products', AdminProductController::class);

        // Gestion des commandes
        Route::get('/orders/export', [AdminOrderController::class, 'export'])->name('orders.export');
        Route::resource('orders', AdminOrderController::class);
        Route::put('/orders/{order}/update-status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');

        // Alertes d’abonnement
        Route::get('/subscription-alerts', [SubscriptionAlertController::class, 'index'])->name('subscription-alerts.index');
        Route::patch('/subscription-alerts/{alert}/read', [SubscriptionAlertController::class, 'markAsRead'])->name('subscription-alerts.read');

        // Paramètres
        Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings');
        Route::post('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
    });

// ============================================
// 5. ROUTES VENDEUR (avec préfixe /vendor)
// ============================================

Route::post('/stripe/webhook', [\App\Http\Controllers\Vendor\StripeWebhookController::class, 'handle'])->name('stripe.webhook');

Route::middleware(['auth', 'role:vendor'])
    ->prefix('vendor')
    ->name('vendor.')
    ->group(function () {
        // Dashboard
        Route::get('/dashboard', [VendorDashboardController::class, 'index'])->name('dashboard');

        // Produits
        Route::get('/products/export', [VendorProductController::class, 'export'])->name('products.export');
        Route::resource('products', VendorProductController::class);
        Route::post('/products/{product}/toggle-status', [VendorProductController::class, 'toggleStatus'])
            ->name('products.toggle-status');

        // Commandes
        Route::get('/orders/export', [VendorOrderController::class, 'export'])->name('orders.export');
        Route::resource('orders', VendorOrderController::class)
            ->only(['index', 'show', 'edit', 'update']);
        Route::put('/orders/{order}/update-status', [VendorOrderController::class, 'updateStatus'])
            ->name('orders.update-status');
        Route::get('/orders/{order}/invoice', [VendorOrderController::class, 'invoice'])
            ->name('orders.invoice');
        Route::get('/orders/{order}/print', [VendorOrderController::class, 'print'])
            ->name('orders.print');

        // POS
        Route::prefix('pos')->name('pos.')->group(function () {
            Route::get('/', [VendorPOSController::class, 'index'])->name('index');
            Route::get('/search', [VendorPOSController::class, 'search'])->name('search');
            Route::get('/cart', [VendorPOSController::class, 'getCart'])->name('cart');
            Route::post('/add', [VendorPOSController::class, 'addToCart'])->name('add');
            Route::post('/remove', [VendorPOSController::class, 'removeFromCart'])->name('remove');
            Route::post('/clear', [VendorPOSController::class, 'clearCart'])->name('clear');
            Route::post('/checkout', [VendorPOSController::class, 'checkout'])->name('checkout');
            Route::post('/session/open', [VendorPOSController::class, 'openSession'])->name('session.open');
            Route::post('/session/close', [VendorPOSController::class, 'closeSession'])->name('session.close');
            Route::get('/history', [VendorPOSController::class, 'history'])->name('history');
        });

        // Clients
        Route::get('/customers/export', [VendorCustomerController::class, 'export'])->name('customers.export');
        Route::resource('customers', VendorCustomerController::class)
            ->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy']);

        // Livraisons
        Route::resource('deliveries', VendorDeliveryController::class)->only(['index']);

        // Rapports
        Route::get('/reports', [VendorReportController::class, 'index'])->name('reports');
        Route::get('/reports/sales', [VendorReportController::class, 'sales'])->name('reports.sales');
        Route::get('/reports/sales/export', [VendorReportController::class, 'exportSales'])->name('reports.sales.export');
        Route::get('/reports/products', [VendorReportController::class, 'products'])->name('reports.products');
        Route::get('/reports/products/export', [VendorReportController::class, 'exportProducts'])->name('reports.products.export');

        // Gestion financière
        Route::get('/finance', [VendorFinanceController::class, 'index'])->name('finance');
        Route::get('/finance/expenses', [VendorFinanceController::class, 'expenses'])->name('finance.expenses');
        Route::post('/finance/expenses', [VendorFinanceController::class, 'storeExpense'])->name('finance.expenses.store');
        Route::post('/finance/categories', [VendorFinanceController::class, 'storeCategory'])->name('finance.categories.store');
        Route::get('/finance/sales', [VendorFinanceController::class, 'sales'])->name('finance.sales');
        Route::get('/finance/sales/export', [VendorFinanceController::class, 'exportSales'])->name('finance.sales.export');

        // Abonnement
        Route::get('/subscription', [\App\Http\Controllers\Vendor\SubscriptionController::class, 'index'])->name('subscription');
        Route::post('/subscription/checkout', [\App\Http\Controllers\Vendor\SubscriptionController::class, 'checkout'])->name('subscription.checkout');
        Route::get('/subscription/success', [\App\Http\Controllers\Vendor\SubscriptionController::class, 'success'])->name('subscription.success');
        Route::get('/subscription/cancelled', [\App\Http\Controllers\Vendor\SubscriptionController::class, 'cancelled'])->name('subscription.cancelled');
        Route::post('/subscription/renew', [\App\Http\Controllers\Vendor\SubscriptionController::class, 'renew'])->name('subscription.renew');
        Route::post('/subscription/cancel', [\App\Http\Controllers\Vendor\SubscriptionController::class, 'cancel'])->name('subscription.cancel');
    });

// ============================================
// 6. ROUTES CLIENTS (avec préfixe /customer)
// ============================================

Route::middleware(['auth', 'role:customer'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {
        Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');
        Route::get('/orders', [CustomerOrderController::class, 'index'])->name('orders');
        Route::get('/orders/{id}', [CustomerOrderController::class, 'show'])->name('orders.show');
        Route::get('/wishlist', [CustomerWishlistController::class, 'index'])->name('wishlist');
    });

// ============================================
// 7. ROUTES PUBLIQUES AVEC PARAMÈTRES DYNAMIQUES (à placer en dernier)
// ============================================

// ⚠️ IMPORTANT : Cette route doit être APRÈS toutes les routes avec préfixe
// car elle capture tout ce qui commence par /vendor/
Route::get('/vendor/{slug}', [HomeController::class, 'vendor'])
    ->where('slug', '^(?!dashboard$)[^/]+$')
    ->name('vendors.show');

// ============================================
// 8. ROUTES DE TEST (à placer en dernier)
// ============================================

Route::get("/vendor-dashboard-test", function () {
    $user = auth()->user();
    if (!$user) {
        return "Non connecté";
    }
    return view("vendor.dashboard", [
        "vendor" => $user->vendor,
        "totalProducts" => 0,
        "productsInStock" => 0,
        "productsOutOfStock" => 0,
        "totalOrders" => 0,
        "pendingOrders" => 0,
        "processingOrders" => 0,
        "completedOrders" => 0,
        "totalCustomers" => 0,
        "totalRevenue" => 0,
        "monthlyRevenue" => 0,
        "dailyRevenue" => 0,
        "averageCart" => 0,
        "recentOrders" => collect([]),
        "bestSellers" => collect([]),
        "chartData" => ["labels" => ["Lun", "Mar", "Mer", "Jeu", "Ven", "Sam", "Dim"], "values" => [0, 0, 0, 0, 0, 0, 0]],
        "recentActivity" => [],
    ]);
})->middleware(["auth"]);

Route::get("/vendor-direct", function () {
    $user = auth()->user();
    if (!$user) {
        return "Non connecté. Veuillez vous connecter.";
    }
    return "Connecté en tant que: " . $user->name . " - Vendor ID: " . ($user->vendor_id ?? "Aucun");
});
