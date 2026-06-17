<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Frontend;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Ayam Bakarin! Monolith
|--------------------------------------------------------------------------
|
| Struktur namespace:
|   Frontend\ → Customer-facing pages (tanpa auth)
|   Admin\    → Admin panel (dilindungi middleware 'admin')
|
*/

// ─── Frontend / Customer Routes ───────────────────────────────────────────────

// Entry pemesanan (scan QR signed URL) — bukan landing marketing
Route::get('/', [Frontend\HomeController::class, 'index'])->name('home');

// Landing marketing (placeholder tim desain; tidak menggantikan alur QR)
Route::get('/landing', [Frontend\LandingController::class, 'index'])->name('landing');

// Onboarding setelah QR terverifikasi (belum butuh keranjang aktif)
Route::post('/order/init', [Frontend\OrderController::class, 'init'])->name('order.init');

// Menu & checkout — wajib sesi meja + sudah init
Route::middleware('table.session')->group(function () {
    Route::get('/menu', [Frontend\MenuController::class, 'index'])->name('menu.index');
    Route::get('/menu/{slug}', [Frontend\MenuController::class, 'show'])->name('menu.show');
    Route::post('/menu/{menuItem}/add-to-cart', [Frontend\MenuController::class, 'addToCart'])->name('menu.add-to-cart');

    Route::get('/order', [Frontend\OrderController::class, 'create'])->name('order.create');
    Route::post('/order', [Frontend\OrderController::class, 'store'])->name('order.store');
    Route::post('/order/cart/update', [Frontend\OrderController::class, 'updateCart'])->name('order.cart.update');
    Route::post('/order/cart/remove', [Frontend\OrderController::class, 'removeFromCart'])->name('order.cart.remove');
});
Route::get('/order/{order}/status',     [Frontend\OrderController::class, 'status'])->name('order.status');
Route::get('/order/{order}/pending',    [Frontend\OrderController::class, 'pending'])->name('order.pending');
Route::get('/order/{order}/poll',       [Frontend\OrderController::class, 'pollStatus'])->name('order.poll');
Route::post('/order/{order}/rating',    [Frontend\OrderController::class, 'submitRating'])->name('order.rating');

// Riwayat pesanan customer — tracking by order ID, tanpa login/session
Route::get('/orders',          [Frontend\OrderController::class, 'history'])->name('orders.history');
Route::post('/orders/lookup',  [Frontend\OrderController::class, 'lookup'])->name('orders.lookup');

// Payment (Midtrans)
Route::get('/order/{order}/pay',        [Frontend\PaymentController::class, 'show'])->name('order.pay');
Route::get('/order/{order}/pay/va',     [Frontend\PaymentController::class, 'showVa'])->name('order.pay.va');
Route::post('/order/{order}/pay/qris',  [Frontend\PaymentController::class, 'getQris'])->name('order.pay.qris');
Route::post('/order/{order}/pay/token', [Frontend\PaymentController::class, 'getToken'])->name('order.pay.token');
Route::get('/payment/finish',           [Frontend\PaymentController::class, 'finish'])->name('payment.finish');
Route::get('/payment/unfinish',         [Frontend\PaymentController::class, 'unfinish'])->name('payment.unfinish');
Route::get('/payment/error',            [Frontend\PaymentController::class, 'error'])->name('payment.error');

// Webhook Midtrans — dikecualikan dari CSRF di bootstrap/app.php
Route::post('/payment/notification', [Frontend\PaymentController::class, 'notification'])
    ->name('payment.notification');

// ─── Admin Auth Routes ────────────────────────────────────────────────────────

Route::get('/admin/login',  [Admin\AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [Admin\AuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout',[Admin\AuthController::class, 'logout'])->name('admin.logout');

// ─── Admin Protected Routes ───────────────────────────────────────────────────

Route::prefix('admin')
    ->name('admin.')
    ->middleware('admin')
    ->group(function () {

        // Dashboard — semua role
        Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

        // Profile — semua role (edit profil sendiri)
        Route::get('/profile',  [Admin\ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile',  [Admin\ProfileController::class, 'update'])->name('profile.update');

        // ── Manajemen Meja + QR ──────────────────────────────────────────────
        // Admin, Manager, Staff bisa kelola; Cashier hanya lihat
        Route::get('/tables/qr/print', [Admin\RestaurantTableController::class, 'printQr'])->name('tables.qr.print');

        // Route tanpa parameter harus didaftarkan SEBELUM resource {restaurant_table}
        // agar tidak tertangkap sebagai nilai parameter (menyebabkan 404)
        Route::middleware('role:admin,manager,staff')->group(function () {
            Route::post('/tables/initialize',      [Admin\RestaurantTableController::class, 'initialize'])->name('tables.initialize');
            Route::post('/tables/qr/generate-all', [Admin\RestaurantTableController::class, 'generateAllQr'])->name('tables.qr.generate-all');
            Route::get('/tables/create',           [Admin\RestaurantTableController::class, 'create'])->name('tables.create');
            Route::post('/tables',                 [Admin\RestaurantTableController::class, 'store'])->name('tables.store');
        });

        // Resource index & show (tanpa create/store agar tidak duplikat)
        Route::resource('tables', Admin\RestaurantTableController::class)
            ->parameters(['tables' => 'restaurant_table'])
            ->only(['index', 'show']);

        // Resource dengan parameter {restaurant_table} — edit, update, destroy
        Route::middleware('role:admin,manager,staff')->group(function () {
            Route::post('/tables/{restaurant_table}/qr', [Admin\RestaurantTableController::class, 'generateQr'])->name('tables.qr.generate');
            Route::resource('tables', Admin\RestaurantTableController::class)
                ->parameters(['tables' => 'restaurant_table'])
                ->only(['edit', 'update', 'destroy']);
        });

        // ── Manajemen Menu ───────────────────────────────────────────────────
        // Admin & Manager bisa CRUD; Staff & Cashier hanya lihat
        // Route tanpa parameter harus didaftarkan SEBELUM resource {menu_item}
        // agar /admin/menu/create tidak tertangkap sebagai show(menu_item="create")
        Route::middleware('role:admin,manager')->group(function () {
            Route::get('/menu/create',          [Admin\MenuItemController::class, 'create'])->name('menu.create');
            Route::post('/menu',                [Admin\MenuItemController::class, 'store'])->name('menu.store');
        });

        Route::resource('menu', Admin\MenuItemController::class)
            ->parameters(['menu' => 'menu_item'])
            ->only(['index', 'show']);

        Route::middleware('role:admin,manager')->group(function () {
            Route::resource('menu', Admin\MenuItemController::class)
                ->parameters(['menu' => 'menu_item'])
                ->only(['edit', 'update', 'destroy']);
        });

        // ── Manajemen Order ──────────────────────────────────────────────────
        // Semua role bisa lihat; Staff bisa update status; Admin/Manager bisa CRUD penuh

        // Route create harus didaftarkan SEBELUM resource agar tidak tertangkap {order}
        Route::middleware('role:admin,manager')->group(function () {
            Route::get('/orders/create',          [Admin\OrderController::class, 'create'])->name('orders.create');
            Route::post('/orders',                [Admin\OrderController::class, 'store'])->name('orders.store');
            Route::get('/orders/{order}/edit',    [Admin\OrderController::class, 'edit'])->name('orders.edit');
            Route::put('/orders/{order}',         [Admin\OrderController::class, 'update'])->name('orders.update');
            Route::delete('/orders/{order}',      [Admin\OrderController::class, 'destroy'])->name('orders.destroy');
            Route::patch('/orders/{id}/restore',  [Admin\OrderController::class, 'restore'])->name('orders.restore');
            Route::delete('/orders/{id}/force',   [Admin\OrderController::class, 'forceDelete'])->name('orders.force-delete');
        });

        Route::resource('orders', Admin\OrderController::class)->only(['index', 'show']);
        Route::patch('/orders/{order}/status', [Admin\OrderController::class, 'updateStatus'])
            ->name('orders.update-status')
            ->middleware('role:admin,manager,staff');
        Route::patch('/orders/{order}/payment', [Admin\OrderController::class, 'updatePayment'])
            ->name('orders.update-payment')
            ->middleware('role:admin,manager,cashier');

        // ── Transaksi Pembayaran (CRUD) ──────────────────────────────────────
        // /payments/create harus SEBELUM /payments/{paymentTransaction} (hindari 404)
        Route::middleware('role:admin,manager')->group(function () {
            Route::get('/payments/create',                        [Admin\PaymentController::class, 'create'])->name('payments.create');
            Route::post('/payments',                              [Admin\PaymentController::class, 'store'])->name('payments.store');
            Route::get('/payments/{paymentTransaction}/edit',     [Admin\PaymentController::class, 'edit'])->name('payments.edit');
            Route::match(['put', 'patch'], '/payments/{paymentTransaction}', [Admin\PaymentController::class, 'update'])->name('payments.update');
            Route::delete('/payments/{paymentTransaction}',       [Admin\PaymentController::class, 'destroy'])->name('payments.destroy');
            Route::patch('/payments/{id}/restore',                [Admin\PaymentController::class, 'restore'])->name('payments.restore');
            Route::delete('/payments/{id}/force',                 [Admin\PaymentController::class, 'forceDelete'])->name('payments.force-delete');
        });

        Route::middleware('role:admin,manager,cashier')->group(function () {
            Route::get('/payments',                      [Admin\PaymentController::class, 'index'])->name('payments.index');
            Route::get('/payments/{paymentTransaction}', [Admin\PaymentController::class, 'show'])->name('payments.show');
        });

        // ── Analytics Rating & Reports ─────────────────────────────────────────────────
        // Admin & Manager

        // Rating
        Route::middleware('role:admin,manager')->group(function () {
            Route::get('/ratings/export', [Admin\RatingController::class, 'export'])->name('ratings.export');
            Route::get('/ratings', [Admin\RatingController::class, 'index'])->name('ratings.index');
            Route::delete('/ratings/{orderItemRating}', [Admin\RatingController::class, 'destroy'])->name('ratings.destroy');
            Route::patch('/ratings/{id}/restore', [Admin\RatingController::class, 'restore'])->name('ratings.restore');
            Route::delete('/ratings/{id}/force', [Admin\RatingController::class, 'forceDelete'])->name('ratings.force-delete');

            // Reports
            Route::get('/reports', [Admin\ReportController::class, 'index'])->name('reports.index');
        });

        // ── Manajemen User ───────────────────────────────────────────────────
        // Admin only
        Route::middleware('role:admin')->group(function () {
            Route::patch('/users/{user}/toggle-active', [Admin\UserController::class, 'toggleActive'])
                ->name('users.toggle-active');
            Route::patch('/users/{id}/restore',  [Admin\UserController::class, 'restore'])
                ->name('users.restore');
            Route::delete('/users/{id}/force',   [Admin\UserController::class, 'forceDelete'])
                ->name('users.force-delete');
            Route::resource('users', Admin\UserController::class);
        });
    });
