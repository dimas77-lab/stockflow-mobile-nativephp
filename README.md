# StockFlow Mobile (NativePHP v4)

Aplikasi mobile **StockFlow** berbasis **Laravel + NativePHP Mobile v4 (EDGE / SuperNative)**. Aplikasi ini bukan database lokal: seluruh data diambil dari backend StockFlow Laravel melalui REST API ber-autentikasi **Sanctum bearer token**. Token disimpan di **SecureStorage** (Keychain iOS / Keystore Android), dengan fallback session untuk preview web & test.

Tampilan mengikuti desain web StockFlow (palet monochrome/zinc ala shadcn, kartu ringkas, badge status) dan memiliki **menu bawah yang sticky** (Beranda, Produk, Order, Lainnya) seperti aplikasi native pada umumnya.

---

## 1. Persyaratan

| Kebutuhan | Versi / Catatan |
| --- | --- |
| PHP | 8.3+ (dengan ekstensi SQLite, curl, mbstring, openssl) |
| Composer | 2.x |
| Node.js & npm | 20+ (untuk Vite / aset) |
| Backend StockFlow | Project `stockflow` sudah berjalan dan bisa diakses dari perangkat |
| Android (build APK) | Android SDK (API 36), JDK 17+, Gradle, dan **7-Zip** di Windows (`C:\Program Files\7-Zip\7z.exe`) |
| Perangkat | Emulator Android atau HP fisik dengan USB debugging |

> **Penting:** `stockflow.test` hanya bisa di-resolve di komputer yang menjalankan Herd. Saat dipasang di HP fisik, arahkan `STOCKFLOW_API_URL` ke IP LAN komputer (mis. `http://192.168.1.10:8000/api`) atau ke domain HTTPS publik.

---

## 2. Setup Lokal

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build

# Inisialisasi project native Android (membuat nativephp/android & binary)
php artisan native:install android
```

Atur `.env`:

```env
APP_NAME="StockFlow Mobile"
APP_URL=http://stockflow-mobile-nativephp.test
NATIVEPHP_APP_ID=com.stockflow.mobile
NATIVEPHP_APP_VERSION=DEBUG
NATIVEPHP_APP_VERSION_CODE=1

# Backend StockFlow API
STOCKFLOW_API_URL=http://stockflow.test/api
# atau untuk HP fisik:
# STOCKFLOW_API_URL=http://192.168.1.10:8000/api
```

Jika ingin memakai domain + prefix terpisah:

```env
STOCKFLOW_API_SCHEME=http
STOCKFLOW_API_DOMAIN=stockflow.test
STOCKFLOW_API_PREFIX=api
```

`STOCKFLOW_API_URL` bila diisi akan menang atas gabungan `scheme://domain/prefix`.

### Cara login

Tidak ada token hardcoded di aplikasi. Buka **Masuk** dan masukkan email/password akun StockFlow (mis. `admin@example.com` dengan password yang dicetak saat `php artisan migrate --seed` di project backend). `POST /api/login` mengembalikan bearer token yang lalu dipakai semua request:

```
Authorization: Bearer <token>
Accept: application/json
```

Token otomatis dihapus saat **Keluar** (`POST /api/logout`) atau ketika backend mengembalikan `401`, lalu aplikasi kembali ke layar login.

---

## 3. API yang Digunakan

Seluruh route di `routes/api.php` backend StockFlow telah diverifikasi memakai bearer token admin yang valid. Ringkasan status:

| Grup | Endpoint | Status |
| --- | --- | --- |
| Auth | `POST /login`, `POST /logout`, `POST /register` (nonaktif default) | OK |
| Dashboard | `GET /dashboard` | OK |
| Produk | `GET/POST /products`, `GET/PUT/PATCH/DELETE /products/{product}`, `POST /products/{product}/stock-in` | OK |
| Stok | `GET /stock-movements` | OK |
| Order | `GET/POST /orders`, `GET/PUT/PATCH /orders/{order}`, `POST /orders/{order}/confirm\|fulfil\|cancel` | OK |
| Laporan | `GET /reports/orders/exports`, `POST /reports/orders/export`, `GET /reports/orders/export/{exportLog}/download` | OK (download `409` bila queue belum selesai) |
| Notifikasi | `GET /notifications`, `POST /notifications/mark-all-read`, `POST /notifications/{notification}/read` | OK |
| Admin | `GET/POST /admin/users`, `GET/PATCH/PUT/DELETE /admin/users/{user}` | OK |
| Admin | `GET/POST /admin/roles`, `GET/PATCH/PUT/DELETE /admin/roles/{role}` | OK |
| Admin | `GET/POST /admin/permission-access`, `GET/PATCH/PUT/DELETE /admin/permission-access/{permissionAccess}`, `POST .../toggle-role`, `POST .../toggle-user` | OK |
| Admin | `GET/DELETE /admin/permission-fails`, `GET /admin/permission-fails/{permissionFail}` | OK |

Respons `422` pada saat uji coba berasal dari aturan validasi FormRequest (mis. field wajib / duplikasi), **bukan** kegagalan autentikasi atau permission. Semua endpoint mengembalikan `200/201/202` saat payload valid.

### Struktur kode API

- `app/Services/Stockflow/ApiClient.php` — HTTP client (headers, bearer token, timeout, error 401)
- `app/Services/Stockflow/TokenStore.php` — SecureStorage + session fallback
- `app/Services/Stockflow/ApiResult.php` — wrapper respons, pagination `items()`, ringkasan error validasi
- `app/NativeComponents/*` — satu layar per halaman, memanggil `apiGet/apiPost/apiPut/apiDelete` dari trait `InteractsWithStockflow`
- `routes/mobile.php` — definisi `Route::native()` & layout

---

## 4. Desain & Navigasi Native

- **Tema** ada di `config/native-ui.php` (di-publish dari `nativephp/mobile-ui`), mengikuti palet monochrome StockFlow web: `primary #18181B`, `surface #FFFFFF`, `background #FAFAFA`, `outline #E4E4E7`, dengan blok `dark` eksplisit.
- **Sticky bottom menu** dibuat sekali di `app/NativeComponents/Layouts/StockflowTabBar.php` dan dipakai `StockflowTabsLayout` (4 tab: Beranda `/`, Produk `/products`, Order `/orders`, Lainnya `/more`). Opsi `->hideOnPush(false)` membuat menu bawah tetap menempel saat layar detail/form dibuka, sesuai dokumentasi NativePHP v4 (`edge-components/bottom-nav.md`, `the-basics/layouts.md`).
- Layer EDGE (`<native:...>`) hanya dirender oleh runtime NativePHP di perangkat; gunakan `native:run` / `native:jump` untuk melihat UI native sebenarnya.
- Untuk pengecekan cepat di browser (Herd), `/` memakai middleware `stockflow.auth`: belum login akan diarahkan ke `/login` (memanggil `POST /api/login`, token disimpan di session), setelah login menampilkan layout dengan sticky bottom menu dan data langsung dari API tanpa data contoh.

---

## 5. Menjalankan saat Development

```bash
# Pastikan backend StockFlow juga menyala, lalu:
php artisan native:run android

# Dengan hot reload:
php artisan native:run android --watch
# atau jika emulator/HP sudah terpasang:
php artisan native:watch
```

Saat development, biarkan `NATIVEPHP_APP_VERSION=DEBUG` agar bundle Laravel selalu di-extract ulang setiap kali aplikasi dibuka (perubahan kode langsung terlihat).

Untuk menginstal APK debug secara manual:

```bash
adb install -r nativephp/android/app/build/outputs/apk/debug/app-debug.apk
```

---

## 6. Deploy ke Android APK

### 6.1 Buat kredensial signing (sekali saja)

```bash
php artisan native:credentials android
```

Perintah ini membuat keystore di `nativephp/credentials/android/`, otomatis menambahkan `ANDROID_KEYSTORE_*` ke `.env`, dan memastikan keystore tidak ikut ter-commit.

### 6.2 Build APK release yang sudah ditandatangani

```bash
php artisan native:package android \
  --keystore=nativephp/credentials/android/stockflow.keystore \
  --keystore-password=PASSWORD_ANDA \
  --key-alias=ALIAS_ANDA \
  --key-password=PASSWORD_KEY_ANDA
```

Atau cukup simpan keempat nilai di `.env` lalu jalankan:

```bash
php artisan native:package android
```

Hasil output:

- **APK release:** `nativephp/android/app/build/outputs/apk/release/app-release.apk`
- **AAB (untuk Google Play):** `php artisan native:package android --build-type=bundle` → `nativephp/android/app/build/outputs/bundle/release/app-release.aab`

Sebelum build production, set `APP_ENV=production`, `APP_DEBUG=false`, `NATIVEPHP_APP_VERSION=1.0.0`, dan naikkan `NATIVEPHP_APP_VERSION_CODE` untuk setiap rilis baru. Build Vite untuk Android bila memakai aset khusus: `npm run build -- --mode=android`.

Pasang APK ke perangkat:

```bash
adb install -r nativephp/android/app/build/outputs/apk/release/app-release.apk
```

---

## 7. Upload ke GitHub

Sebelum `git push`, pastikan berkas berikut **tidak** ikut ter-commit (sudah ada di `.gitignore`):

- `.env` (berisi password/token & kredensial signing)
- `nativephp/credentials/`, `*.keystore`, `*.jks`
- `nativephp/android/` hasil generate, `/vendor`, `/node_modules`, `/public/build`

```bash
git status --short
git add .
git commit -m "feat: StockFlow mobile NativePHP v4"
git branch -M main
git remote add origin https://github.com/<user>/<repo>.git
git push -u origin main
```

Beri tahu orang yang akan clone repo untuk mengikuti **Bagian 2** dan mengisi `.env` mereka sendiri (terutama `STOCKFLOW_API_URL` dan kredensial Android).

---

## 8. Troubleshooting

| Masalah | Solusi |
| --- | --- |
| `Tidak dapat terhubung ke ...` di HP | Pastikan backend menyala, HP & PC satu jaringan, dan `STOCKFLOW_API_URL` memakai IP LAN / HTTPS publik (bukan `stockflow.test`) |
| `401` / langsung kembali ke login | Token dicabut di backend; login ulang, atau buat token baru via `POST /api/login` |
| `409 Export is not ready` | Queue worker backend belum memproses export; jalankan `php artisan queue:work` di project `stockflow` |
| Menu bawah tidak tampil di browser | Normal — komponen `<native:*>` hanya dirender runtime NativePHP; jalankan `php artisan native:run android` |
| Build Android gagal di Windows | Cek Android SDK, JDK, dan `NATIVEPHP_7ZIP_LOCATION` di `config/nativephp.php` |
| Perubahan kode tidak muncul di HP | Pastikan `NATIVEPHP_APP_VERSION=DEBUG`, atau naikkan `NATIVEPHP_APP_VERSION_CODE` saat memakai versi fixed |
