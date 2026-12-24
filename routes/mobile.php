<?php

use App\NativeComponents\AdminPermissionAccess;
use App\NativeComponents\AdminPermissionFails;
use App\NativeComponents\AdminRoles;
use App\NativeComponents\AdminUserForm;
use App\NativeComponents\AdminUsers;
use App\NativeComponents\Dashboard;
use App\NativeComponents\Login;
use App\NativeComponents\Layouts\StockflowAuthLayout;
use App\NativeComponents\Layouts\StockflowStackLayout;
use App\NativeComponents\Layouts\StockflowTabsLayout;
use App\NativeComponents\More;
use App\NativeComponents\Notifications;
use App\NativeComponents\OrderDetail;
use App\NativeComponents\OrderForm;
use App\NativeComponents\Orders;
use App\NativeComponents\ProductDetail;
use App\NativeComponents\ProductForm;
use App\NativeComponents\Products;
use App\NativeComponents\ReportDownload;
use App\NativeComponents\Reports;
use App\NativeComponents\StockIn;
use App\NativeComponents\StockMovements;
use Illuminate\Support\Facades\Route;

Route::native('/login', Login::class)
    ->layout(StockflowAuthLayout::class)
    ->name('mobile.login');

Route::middleware('stockflow.auth')->group(function (): void {
    Route::nativeGroup(StockflowTabsLayout::class, function (): void {
        Route::native('/', Dashboard::class)->name('mobile.dashboard');
        Route::native('/products', Products::class)->name('mobile.products');
        Route::native('/orders', Orders::class)->name('mobile.orders');
        Route::native('/more', More::class)->name('mobile.more');
    });

    Route::nativeGroup(StockflowStackLayout::class, function (): void {
        // Products
        Route::native('/products/create', ProductForm::class)->name('mobile.products.create');
        Route::native('/products/{product}', ProductDetail::class)->name('mobile.products.show');
        Route::native('/products/{product}/edit', ProductForm::class)->name('mobile.products.edit');
        Route::native('/products/{product}/stock-in', StockIn::class)->name('mobile.products.stock-in');
        Route::native('/stock-movements', StockMovements::class)->name('mobile.stock-movements');

        // Orders
        Route::native('/orders/create', OrderForm::class)->name('mobile.orders.create');
        Route::native('/orders/{order}', OrderDetail::class)->name('mobile.orders.show');
        Route::native('/orders/{order}/edit', OrderForm::class)->name('mobile.orders.edit');

        // Reports
        Route::native('/reports', Reports::class)->name('mobile.reports');
        Route::native('/reports/{exportLog}/download', ReportDownload::class)->name('mobile.reports.download');

        // Notifications
        Route::native('/notifications', Notifications::class)->name('mobile.notifications');

        // Admin
        Route::native('/admin/users', AdminUsers::class)->name('mobile.admin.users');
        Route::native('/admin/users/create', AdminUserForm::class)->name('mobile.admin.users.create');
        Route::native('/admin/users/{user}/edit', AdminUserForm::class)->name('mobile.admin.users.edit');
        Route::native('/admin/roles', AdminRoles::class)->name('mobile.admin.roles');
        Route::native('/admin/permission-access', AdminPermissionAccess::class)->name('mobile.admin.permission-access');
        Route::native('/admin/permission-fails', AdminPermissionFails::class)->name('mobile.admin.permission-fails');
    });
});
