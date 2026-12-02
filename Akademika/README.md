# Akademika — Sistem Informasi Akademik (Latihan 2 PBKK)

## Gambaran Proyek

**Akademika** adalah Sistem Informasi Akademik (SIAKAD) berbasis **CodeIgniter 4.7.6** yang mengimplementasikan seluruh materi playlist tutorial *Sistem Informasi Akademik dengan CodeIgniter* (`#01` s/d `#32` dari Framework Indonesia) sekaligus memperkuatnya dengan pemisahan peran **Admin**, **Dosen**, dan **Mahasiswa**, perwalian **KRS** berbasis *Dosen Wali*, validasi transaksi database, pengujian HTTP otomatis (PHPUnit), serta verifikasi browser Chrome.

### Verifikasi Kesesuaian dengan Playlist Tutorial YouTube (32 Video)

| Modul Tutorial YouTube (`#01`–`#32`) | Status di `EduCore` (Referensi) | Implementasi di `Akademika` |
| --- | --- | --- |
| `#01` Persiapan & Instalasi | Ada (CI4) | **Lengkap** (`composer.json`, `.env.example`, migrasi, seeder, `php spark akademika:create-admin`) |
| `#02` Login & Logout | Ada | **Lengkap** (`AuthController`, hash `password_verify()`, regenerasi sesi, throttler, `/settings`) |
| `#03` Halaman Administrator | Ada | **Lengkap** (`/admin/dashboard` dengan ringkasan 10 metrik & periode aktif) |
| `#04`–`#05` Halaman Jurusan | Belum ada | **Ditambahkan** (`departments` + `/admin/departments` CRUD, terhubung ke Program Studi) |
| `#06`–`#07` Halaman Program Studi | Ada | **Lengkap** (`/admin/study-programs`, relasi FK ke `departments`) |
| `#08`–`#09` Halaman Mata Kuliah | Ada | **Lengkap** (`/admin/courses`, SKS, semester, prodi) |
| `#10`–`#12` Halaman Mahasiswa | Ada | **Lengkap** (`/admin/students` daftar, cari/filter prodi, detail, tambah, edit, status) |
| `#13`–`#14` Tahun Akademik | Ada | **Lengkap** (`/admin/academic-periods`, pengaktifan periode tunggal) |
| `#15`–`#18` Halaman KRS | Ada | **Lengkap** (Mahasiswa susun/ajukan KRS, Dosen Wali setujui/tolak, Admin monitoring) |
| `#19` Halaman KHS | Parsial (tanpa IPS/bobot) | **Lengkap** (`/mahasiswa/khs` & `/admin/khs`: konversi Bobot `A`–`E`, Skor `SKS × Bobot`, Total SKS, **IPS**, & cetak) |
| `#20`–`#22` Input Nilai | Ada | **Lengkap** (Dosen input draft/submitted, Admin finalisasi transaksional) |
| `#23`–`#24` Halaman Transkrip Nilai | Belum ada | **Ditambahkan** (`/mahasiswa/transcript` & `/admin/transcripts`: rekap lintas semester, Total SKS, Total Mutu, **IPK**, Predikat, & cetak) |
| `#25` Halaman Dosen | Ada | **Lengkap** (`/admin/lecturers`, kelas, dosen pengampu, dosen wali) |
| `#26`–`#27` Halaman Users | Belum ada | **Ditambahkan** (`/admin/users` CRUD akun pengguna, peran, status, reset kata sandi) |
| `#28`–`#32` Portal Kampus (`Identitas`, `Tentang Kampus`, `Informasi Kampus`, `Hubungi Kami`) | Belum ada | **Ditambahkan** (Portal publik di `/` + `/contact`, serta Admin CRUD di `/admin/campus-identity`, `/admin/campus-about`, `/admin/campus-info`, `/admin/contact-messages`) |

## Arsitektur dan Alur Akses

```mermaid
flowchart LR
    B["Browser"] --> R["Routes dan CSRF"]
    R --> P["Portal Publik (Home / Hubungi Kami)"]
    R --> F["AuthFilter & RoleFilter"]
    F --> C["Controller Admin, Dosen, Mahasiswa"]
    C --> L["AcademicAdvisorResolver, GradeScale, DbLock"]
    L --> DB[("db_akademika")]
```

| Peran / Area | Rute Utama |
| --- | --- |
| Publik | `/`, `POST /contact`, `/login`, `POST /logout`, `/settings` |
| Admin | `/admin/dashboard`, `/admin/departments`, `/admin/study-programs`, `/admin/academic-periods`, `/admin/courses`, `/admin/students`, `/admin/lecturers`, `/admin/classes`, `/admin/class-lecturers`, `/admin/advisors`, `/admin/krs`, `/admin/grades`, `/admin/khs`, `/admin/transcripts`, `/admin/users`, `/admin/campus-identity`, `/admin/campus-about`, `/admin/campus-info`, `/admin/contact-messages` |
| Dosen | `/dosen/dashboard`, `/dosen/advisees`, `/dosen/krs`, `/dosen/classes`, `/dosen/grades` |
| Mahasiswa | `/mahasiswa/dashboard`, `/mahasiswa/krs`, `/mahasiswa/khs`, `/mahasiswa/transcript` |

## Fitur dan Tampilan

### Portal Publik Kampus (`Identitas`, `Tentang Kampus`, `Informasi Kampus`, `Hubungi Kami`)

Pengunjung dapat melihat identitas kampus, sejarah, visi & misi, daftar jurusan dan program studi aktif, pengumuman akademik terbaru, serta mengirim pesan melalui formulir **Hubungi Kami**.

![Portal publik Akademika menampilkan identitas, tentang kampus, jurusan, informasi, dan formulir hubungi kami](docs/screenshots/portal-publik.png)

### Autentikasi & Hak Akses

Admin, Dosen, dan Mahasiswa masuk melalui satu form login terpadu dengan validasi email/kata sandi, pembatasan percobaan masuk (throttler), dan regenerasi ID sesi.

![Halaman login Akademika untuk Admin, Dosen, dan Mahasiswa](docs/screenshots/login.png)

### Area Administrator

![Dashboard Admin Akademika dengan 10 metrik ringkasan dan periode aktif](docs/screenshots/dashboard-admin.png)

Admin mengelola data **Jurusan** (terhubung ke Program Studi), **Manajemen Users**, hingga **Finalisasi Nilai** yang diajukan dosen pengampu.

![Halaman Master Jurusan pada panel Admin Akademika](docs/screenshots/jurusan-admin.png)

![Halaman Manajemen Users pada panel Admin Akademika](docs/screenshots/users-admin.png)

![Halaman Finalisasi Nilai Admin dengan status draft, submitted, dan finalized](docs/screenshots/finalisasi-nilai.png)

### Area Dosen (Perwalian KRS & Penilaian Kelas)

![Dashboard Dosen Akademika dengan statistik bimbingan dan kelas diampu](docs/screenshots/dashboard-dosen.png)

![Halaman antrean review KRS oleh Dosen Wali](docs/screenshots/review-krs.png)

![Halaman input nilai kelas oleh Dosen pengampu](docs/screenshots/penilaian-dosen.png)

### Area Mahasiswa (KRS, KHS dengan IPS, & Transkrip Nilai dengan IPK)

![Dashboard Mahasiswa Akademika dengan ringkasan KRS, SKS lulus, dan IPK kumulatif](docs/screenshots/dashboard-mahasiswa.png)

![Detail KRS mahasiswa menampilkan daftar kelas dan total SKS](docs/screenshots/krs-mahasiswa.png)

**Kartu Hasil Studi (KHS)** menghitung otomatis Bobot (`A` = 4.00, `A-` = 3.75, `B+` = 3.50, `B` = 3.00, dst.), Skor (`SKS × Bobot`), Total SKS, dan **IPS (Indeks Prestasi Semester)** serta mendukung cetak.

![Kartu Hasil Studi KHS mahasiswa dengan tabel bobot, skor, total SKS, dan IPS](docs/screenshots/khs-ips.png)

**Transkrip Nilai Kumulatif** merangkum seluruh nilai final lintas semester beserta Total SKS Lulus, Total Mutu, **IPK Kumulatif**, dan Predikat kelulusan.

![Transkrip Nilai Kumulatif mahasiswa dengan IPK dan predikat kelulusan](docs/screenshots/transkrip-ipk.png)

## Desain Database (`db_akademika`)

- `roles`, `users`: Akun multi-peran (`admin`, `dosen`, `mahasiswa`).
- `departments`, `study_programs`: Struktur Jurusan dan Program Studi.
- `academic_periods`, `courses`, `classes`: Tahun akademik, mata kuliah (SKS & semester), serta kelas perkuliahan.
- `students`, `lecturers`, `academic_advisors`, `class_lecturers`: Profil mahasiswa/dosen serta penugasan wali dan pengampu.
- `krs`, `krs_items`, `grades`: Pengajuan & persetujuan KRS hingga pencatatan nilai (`draft`, `submitted`, `finalized`).
- `campus_profiles`, `campus_posts`, `contact_messages`: Data portal publik kampus (`Identitas`, `Tentang`, `Informasi`, dan inbox `Hubungi Kami`).

## Instalasi dan Pengujian

```powershell
Set-Location .\Akademika
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
# Buat database db_akademika di MariaDB/MySQL, sesuaikan .env, lalu:
php spark migrate
php spark db:seed DatabaseSeeder
# Opsional data demo lengkap:
$env:AKADEMIKA_DEMO_PASSWORD = 'DemoPassword123!'
php spark db:seed AkademikaDemoSeeder
Remove-Item Env:AKADEMIKA_DEMO_PASSWORD
php spark serve --host 127.0.0.1 --port 8080
```

Menjalankan pengujian otomatis (PHPUnit + Chrome):

```powershell
php spark routes
php vendor/bin/phpunit --testdox

$env:AKADEMIKA_CHROME = 'C:\Program Files\Google\Chrome\Application\chrome.exe'
$env:AKADEMIKA_LOCAL_BROWSER = '1'
php tests/browser/run.php
```
