# CineLog — Latihan 1 PBKK

## Pendahuluan

CineLog adalah aplikasi web pengelolaan katalog dan arsip film pendek serta dokumenter independen untuk **Latihan 1 Pemrograman Berbasis Kerangka Kerja (PBKK)**. Pengunjung dan penonton dapat menjelajahi katalog, mencari judul atau sutradara, menyaring genre, serta membuka detail film. Admin mengelola rekaman film beserta poster melalui dasbor SB Admin. Seluruh judul dan sutradara contoh bersifat fiktif.

## Tujuan

- Menjalankan CodeIgniter 4 dengan konfigurasi lingkungan, migrasi, dan seeder yang dapat diulang.
- Menghubungkan URL, metode HTTP, controller, model, dan view dalam alur MVC.
- Membuat halaman responsif dengan Bootstrap dan mengintegrasikan SB Admin pada area pengelolaan.
- Memvalidasi data, menyimpan perubahan dan poster film dengan aman, serta membatasi akses berdasarkan peran.

## Teknologi

| Komponen | Versi dan penggunaan |
| --- | --- |
| CodeIgniter | 4.7.6, dikunci melalui `composer.lock` |
| PHP dan Composer | Pengujian memakai PHP 8.4.12 dan Composer 2.8.12. Persyaratan PHP proyek `^8.2`. |
| Database | MySQLi (`db_cinelog`) untuk produksi/lokal; SQLite3 terisolasi untuk rangkaian uji otomatis |
| Bootstrap dan SB Admin | Bootstrap 5.2.3 dalam CSS resmi Start Bootstrap SB Admin 7.0.7, disajikan sebagai aset lokal |
| Tampilan | Template PHP, HTML, CSS (`cinelog.css`), dan JavaScript (`cinelog.js`) |
| Pengujian | PHPUnit 10.5.67, SQLite3 sementara, Chrome headless, dan Node.js 25.1.0 |

## Implementasi 7 Materi CodeIgniter 4

### 1. Instalasi dan Konfigurasi CI

Composer memasang framework di `vendor/`. Entry point `public/index.php` memuat konfigurasi di `app/Config`, kemudian CodeIgniter menangani request. Salin `.env.example` ke `.env` lokal untuk mengatur URL aplikasi dan database `db_cinelog`. Jalankan dua migrasi (`CreateUsers` dan `CreateFilms`) serta `FilmSeeder` untuk menyiapkan delapan film pendek dan dokumenter contoh. Perintah `php spark serve` menjalankan server pengembangan.

Rute `GET /` memanggil `Catalog::home()`. Method ini mengambil tiga film dari `FilmModel` dan meneruskannya ke `app/Views/home.php`.

![Beranda CineLog dengan tombol katalog dan tiga film dari database](docs/screenshots/beranda.png)

Beranda memperlihatkan aplikasi yang sudah berjalan dan menampilkan kurasi awal hasil seeding.

### 2. Fungsi Router dan Controller

`app/Config/Routes.php` mendaftarkan metode HTTP dan controller secara eksplisit. GET mengambil halaman atau gambar poster. POST memproses masuk, keluar, dan perubahan data. Rute detail menggunakan `(:num)` untuk menerima ID numerik. Auto Routing dinonaktifkan (`$routes->setAutoRoute(false)`), sehingga URL harus cocok dengan rute yang didaftarkan.

| Rute | Controller | Akses |
| --- | --- | --- |
| `GET /`, `GET /films` | `Catalog::home`, `Catalog::index` | Publik |
| `GET /films/{id}`, `GET /films/{id}/poster` | `Catalog::detail`, `Catalog::poster` | Publik |
| `GET /login`, `POST /login` | `Auth::form`, `Auth::login` | Guest |
| `POST /logout` | `Auth::logout` | Admin dan User |
| `GET /account` | `Auth::account` | User |
| `GET /admin/dashboard`, `GET /admin/films` | `AdminFilms::dashboard`, `AdminFilms::index` | Admin |
| `GET /admin/films/create`, `POST /admin/films` | `AdminFilms::create`, `AdminFilms::store` | Admin |
| `GET /admin/films/{id}/edit`, `POST /admin/films/{id}/update`, `POST /admin/films/{id}/delete` | `AdminFilms::edit`, `AdminFilms::update`, `AdminFilms::delete` | Admin |

Pada `GET /films/3`, `Catalog::detail()` mengambil film bernomor 3 lewat `FilmModel` dan mengirimkannya ke view `film.php`. ID yang tidak ditemukan menghasilkan HTTP 404. Filter `account` memeriksa akses sebelum controller terlindungi dijalankan.

![Detail film Benang Tenun Lembah dari rute GET films 3](docs/screenshots/detail-film.png)

Halaman detail menampilkan genre, judul, sutradara, tahun rilis, durasi menit, dan sinopsis dari satu rekaman.

### 3. Menggunakan Bootstrap untuk View Aplikasi pada CI

View mengubah data dari controller menjadi HTML. `app/Views/layouts/public.php` memuat CSS Bootstrap 5.2.3, navigasi, dan footer. Beranda, katalog, detail, login, akun, dan halaman 403 mengisi bagian konten dari layout tersebut. Katalog menggunakan kartu dan grid responsif, pencarian dan filter genre memakai `input-group`, login memakai `form-control`, dan pesan validasi menggunakan `alert`. Tabel admin dibungkus `table-responsive`.

`Catalog::index()` membaca parameter `q` dan `genre` pada `GET /films`, menyaring judul, sutradara, atau genre melalui query builder, kemudian mengirim hasil beserta pagination ke `catalog.php`.

![Katalog desktop dengan kolom pencarian, filter genre, dan susunan tiga kartu per baris](docs/screenshots/katalog-film.png)

Pada desktop, grid menempatkan tiga kartu per baris. Form pencarian dan filter genre berada di bagian atas katalog.

![Katalog pada lebar 390 piksel dengan satu kartu per baris](docs/screenshots/katalog-mobile.png)

Pada layar kecil, pencarian dan kartu bertumpuk sehingga pengguna dapat membaca tanpa menggulir halaman secara horizontal.

### 4. Menggunakan Template Bootstrap SBAdmin

`app/Views/layouts/admin.php` menggunakan struktur resmi SB Admin 7.0.7, termasuk `.sb-topnav`, `#layoutSidenav`, dan `.sb-sidenav`. Berkas `styles.css` dan `scripts.js` disimpan di `public/assets/sb-admin/`. `cinelog.css` mengatur palet indigo/amber, tipografi, dan spasi CineLog. `cinelog.js` menyelaraskan status aksesibilitas tombol sidebar (`aria-expanded` dan `inert`).

`GET /admin/dashboard` memakai `AdminFilms::dashboard()` dan `FilmModel` untuk menampilkan total film dan empat film terbaru. Sidebar mengarah ke daftar film. Tombol **Keluar** di navbar mengirim POST dengan token CSRF.

![Dasbor SB Admin CineLog dengan sidebar, jumlah delapan film, dan daftar film terbaru](docs/screenshots/dashboard-admin.png)

Dasbor memperlihatkan hasil `countAllResults()`, daftar film terbaru, dan jalan pintas ke pengelolaan katalog. Templat SB Admin dan Bootstrap berlisensi MIT. [Lisensi SB Admin](public/assets/sb-admin/LICENSE) · [Lisensi Bootstrap](public/assets/sb-admin/LICENSE-Bootstrap).

### 5. Mengenal Model dan CRUD

`FilmModel` menentukan tabel, primary key, kolom yang boleh ditulis, dan timestamp. `AdminFilms` menangani permintaan Create, Read, Update, dan Delete. `FilmWrites` menyimpan perubahan melalui transaksi database. CodeIgniter Model dan query builder membentuk kueri, sedangkan `esc()` mengodekan data film sebelum tampil di HTML.

- **Create** membuka `GET /admin/films/create`, lalu menyimpan lewat `POST /admin/films`.
- **Read** menampilkan `GET /admin/films` untuk admin dan `GET /films/{id}` untuk publik.
- **Update** membuka `GET /admin/films/{id}/edit`, lalu menyimpan lewat `POST /admin/films/{id}/update`.
- **Delete** membuka konfirmasi pada baris film. Tombol **Ya, hapus film** mengirim `POST /admin/films/{id}/delete`.

Controller memeriksa judul, sutradara, genre, tahun rilis (`1900` sampai tahun berjalan), durasi (`1`–`600` menit), dan sinopsis. Input yang ditolak ditampilkan kembali bersama pesan validasi (HTTP 422). Perubahan yang berhasil menampilkan pemberitahuan setelah pengalihan (HTTP 303). Semua POST memakai CSRF dan server memeriksa peran Admin untuk setiap rute pengelolaan.

![Tabel daftar film admin dengan tindakan Tambah film, Edit, dan Hapus](docs/screenshots/daftar-film-admin.png)

Tabel ini memberi akses ke detail publik dan tindakan pengelolaan untuk setiap film.

![Form Tambah film dengan kolom informasi dan pemilih poster opsional](docs/screenshots/tambah-film.png)

Admin mengisi seluruh kolom informasi film. Pemilih poster dapat dibiarkan kosong.

![Form Edit film berisi data Lampu Dermaga Senja dan poster bawaan](docs/screenshots/edit-film.png)

Form edit mengambil data film yang sudah tersimpan dan menggunakan aksi POST berbeda dari form tambah.

### 6. Penanganan File Upload

Form film memakai `multipart/form-data`. Saat menambah atau mengedit film, `AdminFilms` menyerahkan file opsional kepada `FilmWrites` dan `Posters`. `Posters` mencocokkan ekstensi JPG, PNG, atau WebP dengan MIME (`getMimeType()`) dan tipe gambar (`getimagesize()`), membatasi file sampai 2 MB dan dimensi maksimum 4096×4096 piksel, lalu mendekode dan mengodekan ulang gambar menggunakan GD. Nama file berupa 32 karakter heksadesimal acak dengan ekstensi terverifikasi.

Gambar disimpan di `writable/uploads/posters/`, di luar document root `public/`. Database menyimpan nama file relatif. `GET /films/{id}/poster` menentukan file berdasarkan rekaman film, memeriksa nama dan lokasi file, dan mengirim MIME gambar dengan header `X-Content-Type-Options: nosniff`. Jika belum ada file poster atau file tidak ditemukan, rute tersebut menampilkan poster bawaan (`assets/img/poster-placeholder.png`). Edit tanpa unggahan menyimpan poster lama. Penggantian dan penghapusan membersihkan poster lama setelah transaksi berhasil.

![Pratinjau poster Lampu Dermaga Senja yang tersimpan setelah unggahan PNG](docs/screenshots/upload-poster.png)

Form edit dibuka kembali setelah browser mengirim PNG dan database menyimpan nama file. Pratinjau berasal dari endpoint poster aplikasi.

### 7. Mengatur Akses User

`UserModel` menyimpan akun dengan hash `password_hash()`. `Auth::login()` memeriksa hash melalui `password_verify()`, menerapkan pembatasan percobaan masuk (throttler), memberikan pesan umum saat gagal, dan meregenerasi ID sesi saat berhasil. `Auth::logout()` menghapus sesi dan cookie. CSRF berbasis sesi melindungi seluruh form POST. `AccountAccess` membaca akun dari sesi, memeriksa perannya di server, mengarahkan guest ke halaman login, dan mengembalikan HTTP 403 saat peran akun tidak diizinkan.

| Peran | Dapat membuka | Dapat mengubah katalog |
| --- | --- | --- |
| Guest | Beranda, katalog, detail film, dan login | Tidak |
| User | Katalog dan detail, halaman akun penonton (`/account`), serta logout | Tidak |
| Admin | Katalog dan detail, dasbor, pengelolaan film, serta logout | Ya |

Akun dibuat secara lokal dengan `php spark cinelog:create-user`. Perintah mengambil kata sandi dari variabel lingkungan `CINELOG_ACCOUNT_PASSWORD` dan menyimpan hash.

![Halaman login CineLog dengan kolom email dan kata sandi kosong](docs/screenshots/login.png)

Form ini mengirim email, kata sandi, dan token CSRF ke `POST /login`.

![HTTP 403 saat penonton yang sudah login membuka dasbor admin](docs/screenshots/akses-user.png)

Akun User tetap dapat membuka katalog dan keluar. Permintaan ke dasbor admin ditolak server dengan HTTP 403.

## Arsitektur MVC

| Bagian | Tanggung jawab |
| --- | --- |
| `app/Config/Routes.php` dan `app/Filters/AccountAccess.php` | Menghubungkan metode HTTP dan URL ke controller, lalu memeriksa sesi dan peran. |
| `app/Controllers/` | `Catalog` membaca katalog, `Auth` menangani autentikasi, `AdminFilms` memvalidasi dan mengelola film. |
| `app/Models/` | `FilmModel` dan `UserModel` membaca serta menyimpan rekaman. |
| `app/Views/` | Layout publik dan admin serta template halaman dan kartu film. |
| `app/Libraries/` | `Account` memuat akun sesi, `FilmWrites` mengelola transaksi, dan `Posters` memproses unggahan gambar. |
| `public/assets/` dan `writable/` | Aset tampilan statis dan direktori penyimpanan poster di luar webroot. |

## Database

| Tabel | Kolom |
| --- | --- |
| `users` | `id` (PK), `name`, `email` (unik), `password_hash`, `role` (`admin` atau `user`), `created_at`, `updated_at` |
| `films` | `id` (PK), `title` (terindeks), `director`, `genre`, `release_year`, `duration_minutes`, `synopsis`, `poster_image` (opsional), `created_at`, `updated_at` |

## Instalasi

Siapkan PHP 8.2 atau lebih baru, Composer, dan MariaDB/MySQL. Aktifkan ekstensi PHP `intl`, `mbstring`, `mysqli`, `fileinfo`, dan `gd` (dengan dukungan JPG, PNG, WebP).

```powershell
Set-Location .\CineLog
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
```

Buat database `db_cinelog` pada MariaDB/MySQL, sesuaikan `.env`, lalu jalankan migrasi, seeder, dan pembuatan akun:

```powershell
php spark migrate
php spark db:seed FilmSeeder

try {
    $adminPassword = Read-Host 'Kata sandi Admin' -AsSecureString
    $env:CINELOG_ACCOUNT_PASSWORD = [Net.NetworkCredential]::new('', $adminPassword).Password
    php spark cinelog:create-user admin 'Admin CineLog' 'admin@cinelog.test'
} finally {
    Remove-Item Env:CINELOG_ACCOUNT_PASSWORD -ErrorAction SilentlyContinue
}

try {
    $userPassword = Read-Host 'Kata sandi User' -AsSecureString
    $env:CINELOG_ACCOUNT_PASSWORD = [Net.NetworkCredential]::new('', $userPassword).Password
    php spark cinelog:create-user user 'Penonton Demo' 'user@cinelog.test'
} finally {
    Remove-Item Env:CINELOG_ACCOUNT_PASSWORD -ErrorAction SilentlyContinue
}

php spark serve --host 127.0.0.1 --port 8082
```

## Pengujian

Jalankan dari direktori `CineLog`:

```powershell
php spark routes
php -d extension=gd vendor/bin/phpunit --testdox

$env:CINELOG_CHROME = 'C:\Program Files\Google\Chrome\Application\chrome.exe'
$env:CINELOG_LOCAL_BROWSER = '1'
php -d extension=gd tests/browser/run.php
```

Tambahkan `--capture` pada perintah terakhir untuk memperbarui tangkapan layar PNG di `docs/screenshots/`.

- **PHPUnit**: 11 tes dan 190 assertions lulus (mencakup publik, pencarian, filter genre, poster fallback, seeder idempoten, regenerasi sesi, logout, blokir Guest & User HTTP 403, CRUD Admin + validasi + CSRF, serta unggahan JPG/PNG/WebP, tolak file palsu/MIME tidak cocok/>2 MB, penggantian & penghapusan poster).
- **Smoke test Chrome**: Lulus untuk beranda, katalog desktop & mobile (320/390/768 px tanpa overflow horizontal), detail film, login, sidebar mobile, CRUD Admin + unggah poster + konfirmasi hapus, logout, serta HTTP 403 untuk peran User.
