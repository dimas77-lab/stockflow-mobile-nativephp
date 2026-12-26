<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>StockFlow Mobile</title>
    <style>
        :root { --bg:#FAFAFA; --surface:#FFFFFF; --ink:#18181B; --muted:#71717A; --line:#E4E4E7; --soft:#F4F4F5; }
        * { box-sizing:border-box; -webkit-tap-highlight-color:transparent; }
        html,body { margin:0; height:100%; font-family:'Instrument Sans',ui-sans-serif,system-ui,-apple-system,'Segoe UI',sans-serif; background:#E4E4E7; color:var(--ink); }
        .stage { display:flex; justify-content:center; align-items:stretch; min-height:100dvh; }
        .phone { width:100%; max-width:430px; background:var(--bg); display:flex; flex-direction:column; min-height:100dvh; position:relative; box-shadow:0 0 40px rgba(0,0,0,.08); }
        .topbar { position:sticky; top:0; z-index:10; height:56px; background:var(--ink); color:#FAFAFA; display:flex; align-items:center; justify-content:space-between; padding:0 16px; flex:0 0 auto; }
        .topbar h1 { font-size:17px; font-weight:700; margin:0; letter-spacing:-.01em; }
        .icon-btn { border:0; background:transparent; color:inherit; padding:8px; display:grid; place-items:center; cursor:pointer; }
        .content { flex:1 1 auto; overflow-y:auto; padding:16px; padding-bottom:24px; }
        .page { display:none; flex-direction:column; gap:16px; }
        .page.active { display:flex; }
        .heading { font-size:24px; font-weight:700; letter-spacing:-.02em; margin:0; }
        .sub { font-size:12px; color:var(--muted); margin:4px 0 0; }
        .card { background:var(--surface); border:1px solid var(--line); border-radius:10px; padding:14px; }
        .card-label { font-size:12px; font-weight:600; color:var(--muted); display:flex; justify-content:space-between; align-items:center; }
        .card-value { font-size:24px; font-weight:700; margin-top:6px; letter-spacing:-.02em; }
        .card-caption { font-size:11px; color:var(--muted); margin-top:2px; }
        .grid { display:grid; grid-template-columns:1fr 1fr; gap:10px; }
        .section-title { font-size:14px; font-weight:700; margin:0; }
        .row { display:flex; align-items:center; justify-content:space-between; gap:10px; }
        .row + .row { border-top:1px solid var(--line); margin-top:10px; padding-top:10px; }
        .name { font-size:13px; font-weight:600; }
        .meta { font-size:11px; color:var(--muted); margin-top:2px; }
        .badge { font-size:10px; font-weight:600; padding:3px 8px; border-radius:9999px; border:1px solid var(--line); background:var(--soft); color:var(--ink); white-space:nowrap; }
        .badge.success { background:#F0FDF4; border-color:#BBF7D0; color:#15803D; }
        .badge.danger { background:#FEF2F2; border-color:#FECACA; color:#DC2626; }
        .badge.accent { background:#F4F4F5; border-color:#D4D4D8; color:#3F3F46; }
        .search { width:100%; height:40px; border:1px solid var(--line); border-radius:10px; background:var(--surface); padding:0 12px; font-size:13px; outline:none; }
        .btn { border:1px solid var(--line); background:var(--surface); color:var(--ink); border-radius:8px; padding:7px 12px; font-size:12px; font-weight:600; cursor:pointer; }
        .btn.primary { background:var(--ink); color:#FAFAFA; border-color:var(--ink); }
        .tabbar { position:sticky; bottom:0; z-index:10; flex:0 0 auto; display:grid; grid-template-columns:repeat(4,1fr); background:var(--surface); border-top:1px solid var(--line); padding:6px 4px calc(6px + env(safe-area-inset-bottom)); }
        .tab { border:0; background:transparent; color:var(--muted); display:flex; flex-direction:column; align-items:center; gap:3px; font-size:10px; font-weight:600; padding:6px 0; cursor:pointer; }
        .tab.active { color:var(--ink); }
        .tab svg { width:21px; height:21px; stroke-width:1.8; }
        .alert { border:1px solid #FECACA; background:#FEF2F2; color:#B91C1C; border-radius:10px; padding:10px 12px; font-size:12px; }
        fieldset { border:0; padding:0; margin:0; display:flex; flex-direction:column; gap:14px; }
        label { display:flex; flex-direction:column; gap:6px; font-size:12px; font-weight:600; }
        input[type=email],input[type=password] { width:100%; height:44px; border:1px solid var(--line); border-radius:10px; background:var(--surface); padding:0 12px; font-size:14px; outline:none; color:var(--ink); }
        input:focus { border-color:var(--ink); }
        .submit { width:100%; height:44px; font-size:14px; font-weight:700; }
        .login-wrap { flex:1 1 auto; display:flex; flex-direction:column; justify-content:center; gap:20px; padding:24px; }
        .brand { display:flex; align-items:center; gap:10px; }
        .brand-mark { width:36px; height:36px; border-radius:10px; background:var(--ink); color:#FAFAFA; display:grid; place-items:center; }
    </style>
</head>
<body>
<div class="stage">
    <main class="phone">
        @unless ($authenticated)
            <div class="login-wrap">
                <div style="display:flex;flex-direction:column;gap:12px">
                    <div class="brand">
                        <span class="brand-mark">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5M12 22V12"/></svg>
                        </span>
                        <span class="heading">StockFlow</span>
                    </div>
                    <div>
                        <h2 class="heading">Masuk</h2>
                        <p class="sub">Gunakan akun backend StockFlow ({{ $data['api_host'] }})</p>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="alert">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('preview.login.submit') }}">
                    @csrf
                    <fieldset>
                        <label>Email
                            <input type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="nama@stockflow.test">
                        </label>
                        <label>Password
                            <input type="password" name="password" required autocomplete="current-password" placeholder="••••••••">
                        </label>
                        <button class="btn primary submit" type="submit">Masuk</button>
                    </fieldset>
                </form>
            </div>
        @else
            <header class="topbar">
                <h1 id="top-title">Dashboard</h1>
                <button class="icon-btn" type="button" aria-label="Lainnya" onclick="go('more')">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                </button>
            </header>

            <div class="content">
                @if ($data['apiErrors'])
                    <div class="alert" style="margin-bottom:16px">{{ implode(' · ', $data['apiErrors']) }}</div>
                @endif

                <section class="page active" data-page="dashboard">
                    <div>
                        <h2 class="heading">Dashboard</h2>
                        <p class="sub">Ringkasan penjualan, stok, dan order hari ini</p>
                    </div>
                    <div class="card">
                        <div class="card-label"><span>Penjualan Hari Ini</span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div>
                        <div class="card-value">{{ $data['today_sales_label'] }}</div>
                        <div class="card-caption">Total omzet order selesai hari ini</div>
                    </div>
                    <div class="grid">
                        <div class="card">
                            <div class="card-label"><span>Total Order</span></div>
                            <div class="card-value">{{ $data['total_orders'] }}</div>
                            <div class="card-caption">Semua order tercatat</div>
                        </div>
                        <div class="card">
                            <div class="card-label"><span>Stok Menipis</span></div>
                            <div class="card-value">{{ $data['low_stock'] }}</div>
                            <div class="card-caption">Di bawah minimum stok</div>
                        </div>
                    </div>
                    @if ($data['low_stock_items'])
                    <div>
                        <h3 class="section-title" style="margin-bottom:8px">Stok Menipis</h3>
                        <div class="card">
                            @foreach ($data['low_stock_items'] as $item)
                                <div class="row">
                                    <div><div class="name">{{ $item['name'] }}</div><div class="meta">{{ $item['sku'] }} · Tersedia {{ $item['available_stock'] }} / Min. {{ $item['minimum_stock'] }}</div></div>
                                    <span class="badge danger">Menipis</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    @if ($data['orders_by_status'])
                    <div>
                        <h3 class="section-title" style="margin-bottom:8px">Order berdasarkan Status</h3>
                        <div class="card">
                            @foreach ($data['orders_by_status'] as $status => $count)
                                <div class="row">
                                    <span class="name">{{ $data['status_labels'][$status] ?? ucfirst($status) }}</span>
                                    <span class="badge {{ $status === 'fulfilled' ? 'success' : ($status === 'cancelled' ? 'danger' : 'accent') }}">{{ $count }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </section>

                <section class="page" data-page="products">
                    <div class="row"><h2 class="heading">Produk</h2><button class="btn primary" type="button">+ Tambah</button></div>
                    <input class="search" type="search" placeholder="Cari nama atau SKU...">
                    <div class="card">
                        @forelse ($data['products'] as $product)
                            <div class="row">
                                <div><div class="name">{{ $product['name'] }}</div><div class="meta">{{ $product['sku'] }} · {{ $product['category'] ?: 'Tanpa kategori' }} · Stok {{ $product['available_stock'] }}</div></div>
                                <span class="badge {{ $product['is_low_stock'] ? 'danger' : 'success' }}">{{ $product['is_low_stock'] ? 'Menipis' : 'Aktif' }}</span>
                            </div>
                        @empty
                            <p class="meta">Belum ada produk.</p>
                        @endforelse
                    </div>
                </section>

                <section class="page" data-page="orders">
                    <div class="row"><h2 class="heading">Order</h2><button class="btn primary" type="button">+ Buat Order</button></div>
                    <input class="search" type="search" placeholder="Cari nomor atau customer...">
                    <div class="card">
                        @forelse ($data['orders'] as $order)
                            <div class="row">
                                <div><div class="name">{{ $order['order_number'] ?? ('#'.$order['id']) }}</div><div class="meta">{{ $order['customer_name'] ?? 'Pelanggan' }} · {{ $data['money']($order['grand_total'] ?? 0) }}</div></div>
                                <span class="badge {{ ($order['status'] ?? '') === 'fulfilled' ? 'success' : (($order['status'] ?? '') === 'cancelled' ? 'danger' : 'accent') }}">{{ $data['status_labels'][$order['status'] ?? ''] ?? ucfirst($order['status'] ?? '-') }}</span>
                            </div>
                        @empty
                            <p class="meta">Belum ada order.</p>
                        @endforelse
                    </div>
                </section>

                <section class="page" data-page="more">
                    <div><h2 class="heading">Lainnya</h2><p class="sub">Menu tambahan & pengaturan</p></div>
                    <div class="card">
                        @foreach (['Notifikasi', 'Pergerakan Stok', 'Laporan Export', 'User & Role', 'Permission Access', 'Permission Fails'] as $label)
                            <div class="row"><span class="name">{{ $label }}</span><span class="meta">›</span></div>
                        @endforeach
                    </div>
                    <div class="card">
                        <div class="row"><span class="name">{{ $data['user_name'] }}</span><span class="badge">Masuk</span></div>
                        <div class="meta" style="margin-top:6px">API: {{ $data['api_host'] }}</div>
                        <form method="POST" action="{{ route('preview.logout') }}" style="margin-top:12px">
                            @csrf
                            <button class="btn" type="submit" style="width:100%">Keluar</button>
                        </form>
                    </div>
                </section>
            </div>

            <nav class="tabbar" aria-label="Navigasi bawah">
                <button class="tab active" type="button" data-tab="dashboard" onclick="go('dashboard')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
                    Beranda
                </button>
                <button class="tab" type="button" data-tab="products" onclick="go('products')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5M12 22V12"/></svg>
                    Produk
                </button>
                <button class="tab" type="button" data-tab="orders" onclick="go('orders')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/></svg>
                    Order
                </button>
                <button class="tab" type="button" data-tab="more" onclick="go('more')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="5" cy="12" r="1"/><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/></svg>
                    Lainnya
                </button>
            </nav>
        @endunless
    </main>
</div>
@if ($authenticated)
<script>
    const titles = { dashboard:'Dashboard', products:'Produk', orders:'Order', more:'Lainnya' };
    function go(tab) {
        document.querySelectorAll('.page').forEach(el => el.classList.toggle('active', el.dataset.page === tab));
        document.querySelectorAll('.tab').forEach(el => el.classList.toggle('active', el.dataset.tab === tab));
        document.getElementById('top-title').textContent = titles[tab] || 'StockFlow';
        document.querySelector('.content').scrollTop = 0;
    }
</script>
@endif
</body>
</html>
