# Proyek PBKK · CineLog, Akademika & PasarKita

VERY ARDIANSYAH (5025241026) 

## Ringkasan Pengumpulan Pertemuan 9

Repositori ini berisi tiga aplikasi web **CodeIgniter 4.7.6** untuk tugas **Pemrograman Berbasis Kerangka Kerja (PBKK)**:

1. **Latihan 1 — [CineLog](CineLog/README.md)**: Aplikasi katalog dan arsip film pendek & dokumenter independen (aplikasi berbeda dari referensi katalog buku, menerapkan seluruh 7 materi dasar CodeIgniter 4: Instalasi & Konfigurasi, Router & Controller, Bootstrap 5, Template SB Admin 7.0.7, Model & CRUD transaksional, File Upload poster aman di luar webroot dengan validasi GD, serta Pengaturan Akses User Guest/User/Admin).
2. **Latihan 2 — [Akademika](Akademika/README.md)**: Sistem Informasi Akademik (SIAKAD) lengkap yang mengikuti seluruh 32 video tutorial *Sistem Informasi Akademik dengan CodeIgniter* beserta fitur peran **Admin**, **Dosen**, dan **Mahasiswa** (Jurusan, Program Studi, Mata Kuliah, Mahasiswa, Dosen, Tahun Akademik, Kelas, Penugasan Dosen/Wali, KRS, Input Nilai, Finalisasi Nilai, KHS dengan Bobot & IPS, Transkrip Nilai dengan IPK, Manajemen Users, dan Portal Publik Kampus: Identitas, Tentang Kampus, Informasi Kampus, Hubungi Kami).
3. **Latihan 2 — [PasarKita](PasarKita/README.md)**: Aplikasi toko online (*e-commerce*) lengkap yang mengikuti seluruh 16 video tutorial `#20`–`#35` *Membuat Website Toko Online dengan CodeIgniter* (Katalog Produk, Detail Produk, Kategori, Keranjang Belanja, Checkout, Pembayaran Simulasi Transfer Bank & COD, Invoice Penjualan & Detail Invoice, Pengelolaan Stok & Riwayat Pergerakan Stok, Analitik Penjualan, Registrasi, Login, dan Logout).

## Hasil Verifikasi Tutorial YouTube vs Implementasi

- **Playlist 1 (`VaA_dmqs5so` — Tutorial Sistem Informasi Akademik dengan CodeIgniter, 32 video)**:
  - Referensi `EduCore` mengimplementasikan autentikasi, dashboard admin/dosen/mahasiswa, prodi, periode, mata kuliah, mahasiswa, dosen, kelas, penugasan, KRS, input & finalisasi nilai, dan hasil studi dasar. Namun `EduCore` belum menyertakan **Jurusan**, **KHS dengan perhitungan Bobot/Skor/IPS**, **Transkrip Nilai dengan IPK**, **Manajemen Users**, serta **Portal Publik Kampus (Identitas, Tentang Kampus, Informasi Kampus, Hubungi Kami)**.
  - **Akademika** melengkapi seluruh modul yang ada pada `EduCore` **sekaligus menambahkan ke-5 kelompok fitur dari video tutorial tersebut** sehingga sesuai 100% dengan daftar materi playlist SIAKAD.
- **Playlist 2 (`3v5fOQWUiuA` — Tutorial Membuat Website Toko Online dengan CodeIgniter, 16 video `#20`–`#35`)**:
  - Referensi `KiosKita` telah mengikuti alur tutorial toko online secara lengkap (produk, kategori, detail produk, keranjang, checkout, pembayaran simulasi, invoice & detail invoice, manajemen stok, login, registrasi, logout) serta analitik.
  - **PasarKita** menerapkan seluruh alur lengkap tersebut dengan katalog, tema, struktur invoice cetak, dan aksi kosongkan keranjang tersendiri.

## Teknologi & Dokumentasi Visual

- **Framework**: CodeIgniter **4.7.6**, PHP **^8.2** (teruji pada PHP **8.4.12**), MariaDB/MySQLi (`db_cinelog`, `db_akademika`, `db_pasarkita`), serta SQLite3 terisolasi untuk rangkaian uji otomatis.
- **Antarmuka**: SB Admin 7.0.7 + Bootstrap 5.2.3 (`CineLog`), CSS kustom responsif dengan mode cetak KHS/Transkrip (`Akademika`), dan Bootstrap 5.3.9 lokal (`PasarKita`).
- **Dokumentasi Visual**:
  - `CineLog/README.md` menyertakan 11 tangkapan layar Chrome (`CineLog/docs/screenshots/`).
  - `Akademika/README.md` menyertakan 13 tangkapan layar Chrome (`Akademika/docs/screenshots/`).
  - `PasarKita/README.md` menyertakan 15 tangkapan layar Chrome (`PasarKita/docs/screenshots/`).

## Cara Menjalankan Cepat

- [Panduan Instalasi & Pengujian CineLog](CineLog/README.md#instalasi)
- [Panduan Instalasi & Pengujian Akademika](Akademika/README.md#instalasi-dan-pengujian)
- [Panduan Instalasi & Pengujian PasarKita](PasarKita/README.md#instalasi-dan-pengujian)
