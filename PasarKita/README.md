# PasarKita — Toko Online (Latihan 2 PBKK)

## Gambaran Proyek

**PasarKita** adalah aplikasi toko daring (*e-commerce*) berbasis **CodeIgniter 4.7.6** dan **Bootstrap 5.3.9** yang mengimplementasikan seluruh materi playlist tutorial *Membuat Website Toko Online dengan CodeIgniter* (`#20` s/d `#35` dari Framework Indonesia) lengkap dengan keamanan transaksi atomik, pengelolaan inventaris stok, simulasi pembayaran (Transfer Bank & COD), invoice penjualan, serta analitik penjualan.

### Verifikasi Kesesuaian dengan Playlist Tutorial YouTube (16 Video, `#20`–`#35`)

| Modul Tutorial YouTube | Implementasi di `PasarKita` |
| --- | --- |
| `#20` Persiapan dan Perancangan | CodeIgniter 4.7.6, `db_pasarkita`, 10 migrasi relasional, `DatabaseSeeder`, dan aset lokal Bootstrap 5.3.9 |
| `#21` Menampilkan Produk | Beranda (`Home::index`) dan Katalog (`Home::catalog`) dengan pencarian, filter kategori, pengurutan harga/nama, dan pagination |
| `#22` Membuat Halaman Admin | `DashboardController::admin` dengan ringkasan produk, kategori, pelanggan, pesanan pending, dan stok rendah |
| `#23`–`#24` Input, Update, dan Delete Produk | `Admin\ProductController` dengan unggah gambar (JPG/PNG/WebP ≤ 2 MB, GD validation, penyimpanan aman di `writable/uploads/products/`) serta penonaktifan aman untuk produk berriwayat |
| `#25`–`#27` Keranjang Belanja, Detail, Hapus, dan Pembayaran | `ShoppingController` + `ShoppingService`: tambah ke keranjang, ubah jumlah, hapus item, kosongkan keranjang, serta checkout pengiriman atomik |
| `#28`–`#29` Invoice Penjualan & Detail Invoice | `OrdersController` (pelanggan) dan `Admin\OrdersController` (admin) dengan cetak invoice, verifikasi transfer, pengiriman, penyelesaian COD, dan pembatalan |
| `#30` Detail Produk | `Home::product` menampilkan harga Rupiah presisi, kategori, deskripsi, stok tersedia, dan form tambah ke keranjang |
| `#31` Kategori Produk | `Admin\CategoryController` CRUD kategori dan filter kategori di katalog publik |
| `#32` Mengelola Stok Barang | `Admin\InventoryController` + `InventoryAdjustments` + `StockMovementModel` (filter stok habis/rendah/cukup, penyesuaian atomik, riwayat keluar/masuk) |
| `#33`–`#35` Login User, Registrasi Akun, Logout | `AuthController` (`login`, `register`, `logout`) dengan hash kata sandi, regenerasi sesi, pembatasan percobaan masuk (throttler), dan filter peran `AccountAccess` |
| Fitur Tambahan | `Admin\AnalyticsController` untuk ringkasan pendapatan simulasi, unit terjual, status pesanan, dan produk terlaris |

## Arsitektur dan Rute

```mermaid
flowchart LR
    B["Browser"] --> R["Routes, CSRF dan AccountAccess"]
    R --> C["Controller Storefront, Pelanggan & Admin"]
    C --> S["AccountAuth, ShoppingService, OrderLifecycle, InventoryAdjustments, SalesAnalytics"]
    S --> M["Model & StoreTransaction"]
    M --> DB[("db_pasarkita")]
```

| Area | Rute Utama |
| --- | --- |
| Publik | `/`, `/products`, `/products/{slug}`, `/products/{slug}/image`, `/login`, `/register` |
| Pelanggan | `/customer/dashboard`, `/cart`, `/cart/clear`, `/checkout`, `/orders`, `/orders/{nomor}` |
| Admin | `/admin/dashboard`, `/admin/products`, `/admin/categories`, `/admin/orders`, `/admin/orders/{nomor}`, `/admin/inventory`, `/admin/inventory/history`, `/admin/analytics` |

## Fitur dan Tampilan

### Beranda, Katalog, dan Detail Produk

![Beranda PasarKita dengan pencarian, kategori populer, dan produk terbaru](docs/screenshots/beranda.png)

![Katalog PasarKita dengan filter kategori, pengurutan, dan kartu produk](docs/screenshots/katalog.png)

![Detail produk PasarKita dengan harga, stok, dan form tambah ke keranjang](docs/screenshots/detail-produk.png)

### Autentikasi & Akun Pelanggan

![Halaman login PasarKita](docs/screenshots/login.png)

![Dashboard Akun Saya pelanggan dengan ringkasan keranjang dan pesanan](docs/screenshots/akun-pelanggan.png)

### Keranjang Belanja, Checkout, dan Invoice Pelanggan

![Keranjang belanja PasarKita dengan kontrol jumlah, hapus, kosongkan keranjang, dan subtotal](docs/screenshots/keranjang.png)

![Halaman checkout PasarKita dengan form data pengiriman dan ringkasan item](docs/screenshots/checkout.png)

![Detail invoice pesanan pelanggan dengan pilihan metode pembayaran simulasi dan pembatalan](docs/screenshots/detail-pesanan.png)

### Panel Administrator, Inventaris, dan Analitik

![Dashboard Admin PasarKita](docs/screenshots/dashboard-admin.png)

![Manajemen Produk Admin PasarKita](docs/screenshots/manajemen-produk.png)

![Manajemen Kategori Admin PasarKita](docs/screenshots/manajemen-kategori.png)

![Daftar Invoice Penjualan Admin PasarKita](docs/screenshots/manajemen-pesanan.png)

![Halaman Inventaris Stok PasarKita dengan indikator stok rendah dan habis](docs/screenshots/inventaris.png)

![Riwayat Pergerakan Stok PasarKita](docs/screenshots/riwayat-stok.png)

![Halaman Analitik Penjualan Simulasi PasarKita](docs/screenshots/analitik-penjualan.png)

## Instalasi dan Pengujian

```powershell
Set-Location .\PasarKita
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
# Buat database db_pasarkita di MariaDB/MySQL, sesuaikan .env, lalu:
php spark migrate
php spark db:seed DatabaseSeeder
$env:PASARKITA_ADMIN_PASSWORD = 'AdminPassword123!'
php spark pasarkita:create-admin 'Admin PasarKita' 'admin@pasarkita.test'
Remove-Item Env:PASARKITA_ADMIN_PASSWORD
php spark serve --host 127.0.0.1 --port 8081
```

Menjalankan pengujian otomatis (PHPUnit + Chrome):

```powershell
php spark routes
php -d extension=gd vendor/bin/phpunit --testdox

$env:PASARKITA_CHROME = 'C:\Program Files\Google\Chrome\Application\chrome.exe'
$env:PASARKITA_LOCAL_BROWSER = '1'
php -d extension=gd tests/browser/run.php
```
