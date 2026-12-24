<?php

use App\Services\Stockflow\ApiClient;
use App\Services\Stockflow\ApiResult;
use Illuminate\Support\Facades\Http;
use Native\Mobile\AsyncTask;
use Native\Mobile\Testing\Native;

beforeEach(function () {
    $this->asyncTasks = AsyncTask::fake();
    config()->set('stockflow.api_domain', 'stockflow.test');
    config()->set('stockflow.api_scheme', 'http');
    config()->set('stockflow.api_url', null);
    session()->put(config('stockflow.token_key'), 'test-token');
    session()->put(config('stockflow.user_key'), [
        'id' => '1',
        'name' => 'Admin StockFlow',
        'email' => 'admin@stockflow.test',
        'role' => ['name' => 'super_admin'],
    ]);
});

function fakeStockflowApi(): void
{
    Http::fake([
        'http://stockflow.test/api/login' => Http::response([
            'message' => 'Login successful.',
            'token' => 'fresh-token',
            'token_type' => 'Bearer',
            'user' => ['id' => '1', 'name' => 'Admin', 'email' => 'admin@stockflow.test'],
        ], 200),
        'http://stockflow.test/api/dashboard' => Http::response([
            'today_sales' => 1250000,
            'orders_by_status' => ['draft' => 2, 'confirmed' => 1, 'fulfilled' => 4],
            'low_stock_products' => [['id' => '3', 'name' => 'Sabun', 'available_stock' => 2, 'minimum_stock' => 5]],
            'top_products_month' => [['name' => 'Sabun', 'total_sold' => 12]],
            'recent_exports' => [['id' => '7', 'format' => 'xlsx', 'status' => 'completed']],
        ], 200),
        'http://stockflow.test/api/products?*' => Http::response([
            'data' => [
                ['id' => '3', 'sku' => 'SB-001', 'name' => 'Sabun Mandi', 'category' => 'Kebersihan', 'price' => '15000', 'available_stock' => 10, 'minimum_stock' => 5, 'is_active' => true],
            ],
            'meta' => ['last_page' => 1],
        ], 200),
        'http://stockflow.test/api/products' => Http::response([
            'data' => [
                ['id' => '3', 'sku' => 'SB-001', 'name' => 'Sabun Mandi', 'category' => 'Kebersihan', 'price' => '15000', 'available_stock' => 10, 'minimum_stock' => 5, 'is_active' => true],
            ],
            'meta' => ['last_page' => 1],
        ], 200),
        'http://stockflow.test/api/products/*' => Http::response([
            'data' => [
                'id' => '3',
                'sku' => 'SB-001',
                'name' => 'Sabun Mandi',
                'category' => 'Kebersihan',
                'price' => '15000',
                'stock' => 12,
                'reserved_stock' => 2,
                'available_stock' => 10,
                'minimum_stock' => 5,
                'is_low_stock' => false,
                'is_active' => true,
            ],
        ], 200),
        'http://stockflow.test/api/stock-movements?*' => Http::response([
            'data' => [['id' => '9', 'type' => 'in', 'quantity' => 10, 'reference' => 'PO-1', 'product' => ['name' => 'Sabun Mandi'], 'created_at' => '2026-12-01T10:00:00Z']],
            'meta' => ['last_page' => 1],
        ], 200),
        'http://stockflow.test/api/orders?*' => Http::response([
            'data' => [['id' => '5', 'order_number' => 'ORD-0005', 'customer_name' => 'Toko Sejahtera', 'status' => 'draft', 'grand_total' => '30000']],
            'meta' => ['last_page' => 1],
        ], 200),
        'http://stockflow.test/api/orders' => Http::response([
            'data' => [['id' => '5', 'order_number' => 'ORD-0005', 'customer_name' => 'Toko Sejahtera', 'status' => 'draft', 'grand_total' => '30000']],
            'meta' => ['last_page' => 1],
        ], 200),
        'http://stockflow.test/api/orders/*' => Http::response([
            'data' => [
                'id' => '5',
                'order_number' => 'ORD-0005',
                'customer_name' => 'Toko Sejahtera',
                'status' => 'draft',
                'subtotal' => '30000',
                'grand_total' => '30000',
                'items' => [['id' => '1', 'product_id' => '3', 'product_name_snapshot' => 'Sabun Mandi', 'quantity' => 2, 'unit_price' => '15000', 'subtotal' => '30000']],
            ],
        ], 200),
        'http://stockflow.test/api/reports/orders/exports?*' => Http::response([
            'data' => [['id' => '7', 'format' => 'xlsx', 'status' => 'completed', 'file_path' => 'exports/orders.xlsx']],
            'meta' => ['last_page' => 1],
        ], 200),
        'http://stockflow.test/api/reports/orders/exports' => Http::response([
            'data' => [['id' => '7', 'format' => 'xlsx', 'status' => 'completed', 'file_path' => 'exports/orders.xlsx']],
            'meta' => ['last_page' => 1],
        ], 200),
        'http://stockflow.test/api/reports/orders/export/7/download' => Http::response('csv,data', 200),
        'http://stockflow.test/api/notifications' => Http::response([
            'data' => ['data' => [['id' => 'n1', 'type' => 'order', 'data' => ['title' => 'Order baru'], 'read_at' => null]]],
            'unread_count' => 1,
        ], 200),
        'http://stockflow.test/api/admin/users?*' => Http::response([
            'data' => [['id' => '1', 'name' => 'Admin StockFlow', 'email' => 'admin@stockflow.test', 'roles_id' => '1', 'role' => ['name' => 'Super Admin'], 'is_active' => true]],
            'meta' => ['last_page' => 1],
        ], 200),
        'http://stockflow.test/api/admin/roles?*' => Http::response([
            'data' => [['id' => '1', 'name' => 'Super Admin', 'slug' => 'super_admin', 'is_super_admin' => true]],
            'meta' => ['last_page' => 1],
        ], 200),
        'http://stockflow.test/api/admin/permission-access?*' => Http::response([
            'data' => [['id' => '1', 'permission_access_name' => 'products', 'permission_access_full_route_name' => 'api.products.index']],
            'meta' => ['last_page' => 1],
        ], 200),
        'http://stockflow.test/api/admin/permission-fails?*' => Http::response([
            'data' => [['id' => '4', 'permission_fail_current_route' => 'api.orders.index', 'permission_fail_status' => 'denied', 'hits' => 2, 'users_id' => '1']],
            'meta' => ['last_page' => 1],
        ], 200),
        'http://stockflow.test/api/*' => Http::response(['message' => 'OK'], 200),
    ]);
}

afterEach(function () {
    AsyncTask::clearFake();
});

it('builds the api base url from config and supports env overrides', function () {
    $api = app(ApiClient::class);

    expect($api->baseUrl())->toBe('http://stockflow.test/api')
        ->and($api->host())->toBe('stockflow.test');

    config()->set('stockflow.api_domain', 'backend.com');
    config()->set('stockflow.api_scheme', 'https');

    expect($api->baseUrl())->toBe('https://backend.com/api');

    config()->set('stockflow.api_url', 'https://custom.example.org/v2');

    expect($api->baseUrl())->toBe('https://custom.example.org/v2');
});

it('unwraps nested paginated api results', function () {
    $result = ApiResult::success([
        'data' => ['data' => [['id' => 1], ['id' => 2]], 'meta' => ['last_page' => 3]],
        'unread_count' => 5,
    ]);

    expect($result->items())->toHaveCount(2)
        ->and($result->meta()['last_page'])->toBe(3)
        ->and($result->value('unread_count'))->toBe(5);
});

it('logs in against the configured backend and stores the token', function () {
    fakeStockflowApi();
    session()->forget([config('stockflow.token_key'), config('stockflow.user_key')]);

    Native::visit('/login')
        ->assertSee('StockFlow')
        ->assertSee('http://stockflow.test/api')
        ->set('email', 'admin@stockflow.test')
        ->set('password', 'secret123')
        ->call('login');

    expect(session()->get(config('stockflow.token_key')))->toBe('fresh-token');
    Http::assertSent(fn ($request) => $request->url() === 'http://stockflow.test/api/login');
});

it('renders the dashboard from the backend summary', function () {
    fakeStockflowApi();

    Native::visit('/')
        ->assertSee('Ringkasan')
        ->assertSee('Rp 1.250.000')
        ->assertSee('Stok Menipis');
});

it('renders products and product detail from the backend', function () {
    fakeStockflowApi();

    Native::visit('/products')->assertSee('Sabun Mandi')->assertSee('SB-001');
    Native::visit('/products/3')->assertSee('Stok Tersedia')->assertSee('Stok Masuk');
    Native::visit('/products/create')->assertSee('Simpan Produk');
    Native::visit('/products/3/edit')->assertSee('Ubah Produk');
    Native::visit('/products/3/stock-in')->assertSee('Simpan Stok Masuk');
});

it('renders stock movements and orders', function () {
    fakeStockflowApi();

    Native::visit('/stock-movements')->assertSee('Pergerakan Stok')->assertSee('PO-1');
    Native::visit('/orders')->assertSee('ORD-0005')->assertSee('Toko Sejahtera');
    Native::visit('/orders/5')->assertSee('Konfirmasi Order');
    Native::visit('/orders/create')->assertSee('Nama Pelanggan');
    Native::visit('/orders/5/edit')->assertSee('Ubah Draft Order');
});

it('renders reports, notifications and more hub', function () {
    fakeStockflowApi();

    Native::visit('/reports')->assertSee('Antrikan Export')->assertSee('Export XLSX #7');
    Native::visit('/reports/7/download')->assertSee('order-export-7.xlsx');
    $this->asyncTasks->assertDispatched();
    Native::visit('/notifications')->assertSee('Order baru')->assertSee('Tandai Dibaca');
    Native::visit('/more')->assertSee('Keluar')->assertSee('Permission Fails');
});

it('renders all admin screens', function () {
    fakeStockflowApi();

    Native::visit('/admin/users')->assertSee('Admin StockFlow');
    Native::visit('/admin/users/create')->assertSee('Simpan User');
    Native::visit('/admin/users/1/edit')->assertSee('Ubah User');
    Native::visit('/admin/roles')->assertSee('Super Admin');
    Native::visit('/admin/permission-access')->assertSee('Toggle Role')->assertSee('Toggle User');
    Native::visit('/admin/permission-fails')->assertSee('api.orders.index');
});

it('redirects unauthenticated web visitors to login', function () {
    session()->forget(config('stockflow.token_key'));

    $this->get('/products')->assertRedirect('/login');
});

it('sends the backend product payload when creating and updating products', function () {
    fakeStockflowApi();

    Native::visit('/products/create')
        ->set('name', 'Sabun Baru')
        ->set('sku', 'SB-100')
        ->set('category', 'Kebersihan')
        ->set('price', '20000')
        ->set('stock', '25')
        ->set('minimumStock', '5')
        ->call('save');

    Http::assertSent(fn ($request) => $request->method() === 'POST'
        && $request->url() === 'http://stockflow.test/api/products'
        && $request['name'] === 'Sabun Baru'
        && $request['sku'] === 'SB-100'
        && $request['category'] === 'Kebersihan'
        && $request['stock'] === 25
        && $request['minimum_stock'] === 5);

    Native::visit('/products/3/edit')
        ->set('name', 'Sabun Update')
        ->call('save');

    Http::assertSent(fn ($request) => $request->method() === 'PUT'
        && $request->url() === 'http://stockflow.test/api/products/3'
        && $request['name'] === 'Sabun Update'
        && ! array_key_exists('stock', $request->data()));
});

it('sends stock-in fields matching StockInRequest', function () {
    fakeStockflowApi();

    Native::visit('/products/3/stock-in')
        ->set('quantity', '12')
        ->set('reference', 'PO-99')
        ->set('note', 'Restock bulanan')
        ->call('submit');

    Http::assertSent(fn ($request) => $request->method() === 'POST'
        && $request->url() === 'http://stockflow.test/api/products/3/stock-in'
        && $request['quantity'] === 12
        && $request['reference'] === 'PO-99'
        && $request['notes'] === 'Restock bulanan');
});

it('sends order drafts and order lifecycle actions to the backend', function () {
    fakeStockflowApi();

    Native::visit('/orders/create')
        ->set('customerName', 'Toko Makmur')
        ->set('productId1', '3')
        ->set('quantity1', '4')
        ->call('save');

    Http::assertSent(fn ($request) => $request->method() === 'POST'
        && $request->url() === 'http://stockflow.test/api/orders'
        && $request['customer_name'] === 'Toko Makmur'
        && $request['items'] === [['product_id' => '3', 'quantity' => 4]]
        && ! array_key_exists('user_id', $request->data()));

    Native::visit('/orders/5')->call('confirm');
    Http::assertSent(fn ($request) => $request->method() === 'POST'
        && $request->url() === 'http://stockflow.test/api/orders/5/confirm');

    Native::visit('/orders/5')->call('fulfil');
    Http::assertSent(fn ($request) => $request->method() === 'POST'
        && $request->url() === 'http://stockflow.test/api/orders/5/fulfil');

    Native::visit('/orders/5')->call('cancel');
    Http::assertSent(fn ($request) => $request->method() === 'POST'
        && $request->url() === 'http://stockflow.test/api/orders/5/cancel');
});

it('queues exports with the required format and marks notifications read', function () {
    fakeStockflowApi();

    Native::visit('/reports')
        ->call('setFormat', 'csv')
        ->set('dateFrom', '2026-12-01')
        ->call('queueExport');

    Http::assertSent(fn ($request) => $request->method() === 'POST'
        && $request->url() === 'http://stockflow.test/api/reports/orders/export'
        && $request['format'] === 'csv'
        && $request['date_from'] === '2026-12-01');

    Native::visit('/notifications')->call('markRead', 'n1');

    Http::assertSent(fn ($request) => $request->method() === 'POST'
        && $request->url() === 'http://stockflow.test/api/notifications/n1/read');

    Native::visit('/notifications')->call('markAllRead');

    Http::assertSent(fn ($request) => $request->url() === 'http://stockflow.test/api/notifications/mark-all-read');
});

it('wires filter and format buttons to component state', function () {
    fakeStockflowApi();

    Native::visit('/products')
        ->tap('Stok Menipis')
        ->assertSet('lowStockOnly', true);

    Native::visit('/stock-movements')
        ->tap('Masuk')
        ->assertSet('type', 'in');

    Native::visit('/orders')
        ->tap('Selesai')
        ->assertSet('status', 'fulfilled');

    Native::visit('/reports')
        ->tap('CSV')
        ->assertSet('format', 'csv');
});

it('submits admin role and permission toggle payloads', function () {
    fakeStockflowApi();

    Native::visit('/admin/roles')
        ->set('roleName', 'Sales')
        ->call('save');

    Http::assertSent(fn ($request) => $request->method() === 'POST'
        && $request->url() === 'http://stockflow.test/api/admin/roles'
        && $request['name'] === 'Sales');

    Native::visit('/admin/permission-access')
        ->set('selectedRole', 'Super Admin')
        ->call('toggleRole', 1);

    Http::assertSent(fn ($request) => $request->url() === 'http://stockflow.test/api/admin/permission-access/1/toggle-role'
        && $request['role_id'] === '1');

    Native::visit('/admin/permission-access')
        ->set('selectedUser', 'Admin StockFlow (admin@stockflow.test)')
        ->call('toggleUser', 1);

    Http::assertSent(fn ($request) => $request->url() === 'http://stockflow.test/api/admin/permission-access/1/toggle-user'
        && $request['user_id'] === '1');
});
