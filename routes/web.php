<?php

use App\Services\Stockflow\ApiClient;
use App\Services\Stockflow\TokenStore;
use Illuminate\Support\Facades\Route;

/**
 * Browser entry for the mobile app preview. The native app itself renders
 * resources/views/native/* via NativePHP EDGE + native chrome; this route
 * shows the same screens/flows in a browser using the real StockFlow API.
 */
Route::middleware('stockflow.auth')->group(function (): void {
    Route::get('/', function (ApiClient $api, TokenStore $tokens) {
        $money = fn (mixed $amount) => 'Rp '.number_format((float) ($amount ?? 0), 0, ',', '.');

        $statusLabels = [
            'draft' => 'Draft', 'confirmed' => 'Dikonfirmasi', 'fulfilled' => 'Selesai', 'cancelled' => 'Dibatalkan',
            'pending' => 'Menunggu', 'processing' => 'Diproses', 'completed' => 'Selesai', 'failed' => 'Gagal',
        ];

        $dash = $api->get('/dashboard');
        $prod = $api->get('/products', ['per_page' => 10]);
        $ord = $api->get('/orders', ['per_page' => 10]);

        $dashboard = $dash->ok && is_array($dash->value('data')) ? $dash->value('data') : ($dash->ok ? $dash->data : []);
        $products = $prod->ok ? $prod->items() : [];
        $orders = $ord->ok ? $ord->items() : [];

        $byStatus = is_array($dashboard['orders_by_status'] ?? null) ? $dashboard['orders_by_status'] : [];
        $lowStock = is_array($dashboard['low_stock_products'] ?? null) ? $dashboard['low_stock_products'] : [];

        $errors = array_filter([
            $dash->ok ? null : 'Dashboard: '.$dash->errorSummary(),
            $prod->ok ? null : 'Produk: '.$prod->errorSummary(),
            $ord->ok ? null : 'Order: '.$ord->errorSummary(),
        ]);

        return view('preview', [
            'authenticated' => true,
            'data' => [
                'money' => $money,
                'status_labels' => $statusLabels,
                'today_sales_label' => $money($dashboard['today_sales'] ?? 0),
                'total_orders' => array_sum($byStatus),
                'low_stock' => count($lowStock),
                'low_stock_items' => $lowStock,
                'orders_by_status' => $byStatus,
                'products' => $products,
                'orders' => $orders,
                'user_name' => $tokens->user()['name'] ?? 'Pengguna',
                'api_host' => $api->host(),
                'apiErrors' => $errors,
            ],
        ]);
    })->name('preview.home');
});

Route::get('/login', fn (ApiClient $api) => $api->authenticated()
    ? redirect('/')
    : view('preview', ['authenticated' => false, 'data' => ['api_host' => $api->host()]]))->name('preview.login');

Route::post('/login', function (Illuminate\Http\Request $request, ApiClient $api, TokenStore $tokens) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required', 'string'],
    ], [
        'email.required' => 'Email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'password.required' => 'Password wajib diisi.',
    ]);

    $result = $api->post('/login', [
        'email' => trim($credentials['email']),
        'password' => $credentials['password'],
    ]);

    $token = (string) ($result->value('token') ?: '');
    if (! $result->ok || $token === '') {
        return back()->withInput(['email' => $credentials['email']])
            ->withErrors(['login' => $token === '' && $result->ok
                ? 'Server tidak mengembalikan token akses.'
                : $result->errorSummary()]);
    }

    $tokens->saveToken($token);
    $user = $result->value('user');
    if (is_array($user)) {
        $tokens->saveUser($user);
    }

    return redirect('/');
})->name('preview.login.submit');

Route::post('/logout', function (ApiClient $api, TokenStore $tokens) {
    $api->post('/logout');
    $tokens->clear();

    return redirect('/login');
})->name('preview.logout');
