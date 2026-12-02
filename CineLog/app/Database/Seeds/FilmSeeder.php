<?php

namespace App\Database\Seeds;

use App\Models\FilmModel;
use CodeIgniter\Database\Seeder;

class FilmSeeder extends Seeder
{
    public function run()
    {
        $films = new FilmModel($this->db);
        if ($films->countAllResults() > 0) {
            return;
        }

        $films->insertBatch([
            [
                'title' => 'Lampu Dermaga Senja',
                'director' => 'Raka Pradipta',
                'genre' => 'Dokumenter',
                'release_year' => 2023,
                'duration_minutes' => 28,
                'synopsis' => 'Potret keseharian penjaga menara suar di pesisir selatan yang menjaga jalur kapal nelayan tradisional.',
            ],
            [
                'title' => 'Stasiun Terakhir Utara',
                'director' => 'Nadia Kartika',
                'genre' => 'Drama',
                'release_year' => 2022,
                'duration_minutes' => 24,
                'synopsis' => 'Dua petugas loket malam berbagi cerita tentang penumpang yang selalu datang sebelum kereta pertama berangkat.',
            ],
            [
                'title' => 'Benang Tenun Lembah',
                'director' => 'Bagus Wirawan',
                'genre' => 'Budaya',
                'release_year' => 2024,
                'duration_minutes' => 35,
                'synopsis' => 'Dokumentasi proses pewarnaan alami kain tenun oleh komunitas perajin muda di dataran tinggi.',
            ],
            [
                'title' => 'Gema Ruang Proyektor',
                'director' => 'Sinta Maharani',
                'genre' => 'Arsip',
                'release_year' => 2021,
                'duration_minutes' => 19,
                'synopsis' => 'Kisah pemutar film keliling yang merawat gulungan seluloid 16mm agar tetap hidup bagi warga desa.',
            ],
            [
                'title' => 'Hujan di Atas Kubah',
                'director' => 'Dimas Nugraha',
                'genre' => 'Eksperimental',
                'release_year' => 2023,
                'duration_minutes' => 15,
                'synopsis' => 'Eksplorasi suara hujan dan arsitektur stasiun tua yang direkam selama satu musim penghujan.',
            ],
            [
                'title' => 'Jejak Langkah Kayuh',
                'director' => 'Tari Wulandari',
                'genre' => 'Dokumenter',
                'release_year' => 2024,
                'duration_minutes' => 31,
                'synopsis' => 'Perjalanan kurir sepeda lintas kota yang mendokumentasikan sudut kota di waktu fajar.',
            ],
            [
                'title' => 'Surat dari Kebun Teh',
                'director' => 'Fajar Santoso',
                'genre' => 'Drama',
                'release_year' => 2020,
                'duration_minutes' => 22,
                'synopsis' => 'Seorang mahasiswi arsip menemukan rekaman kaset tua milik neneknya saat membenahi rumah kayu keluarga.',
            ],
            [
                'title' => 'Panggung Bambu Pagi',
                'director' => 'Larasati Dewi',
                'genre' => 'Musik',
                'release_year' => 2022,
                'duration_minutes' => 27,
                'synopsis' => 'Persiapan kelompok gamelan dan instrumen bambu lokal menuju festival seni independen.',
            ],
        ]);
    }
}
