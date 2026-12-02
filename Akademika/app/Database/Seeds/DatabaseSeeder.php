<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        foreach (['admin', 'dosen', 'mahasiswa'] as $role) {
            if ($this->db->table('roles')->where('name', $role)->countAllResults() === 0) {
                $this->db->table('roles')->insert([
                    'name'       => $role,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        if ($this->db->table('departments')->countAllResults() === 0) {
            $this->db->table('departments')->insertBatch([
                ['code' => 'JTEI', 'name' => 'Jurusan Teknik Elektro dan Informatika', 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
                ['code' => 'JTS',  'name' => 'Jurusan Teknik Sipil dan Lingkungan',    'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
                ['code' => 'JSA',  'name' => 'Jurusan Sains dan Aplikasi',             'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
            ]);
        }

        $deptIds = [];
        foreach ($this->db->table('departments')->get()->getResultArray() as $dept) {
            $deptIds[$dept['code']] = (int) $dept['id'];
        }

        if ($this->db->table('study_programs')->countAllResults() === 0) {
            $this->db->table('study_programs')->insertBatch([
                ['department_id' => $deptIds['JTEI'] ?? null, 'code' => 'IF', 'name' => 'Teknik Informatika', 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
                ['department_id' => $deptIds['JTEI'] ?? null, 'code' => 'TE', 'name' => 'Teknik Elektro',     'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
                ['department_id' => $deptIds['JTS'] ?? null,  'code' => 'TS', 'name' => 'Teknik Sipil',       'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
                ['department_id' => $deptIds['JSA'] ?? null,  'code' => 'FI', 'name' => 'Fisika',             'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
            ]);
        }

        if ($this->db->table('academic_periods')->countAllResults() === 0) {
            $this->db->table('academic_periods')->insertBatch([
                [
                    'code'       => '2025-2',
                    'name'       => 'Genap 2025/2026',
                    'start_date' => '2026-02-02',
                    'end_date'   => '2026-06-30',
                    'status'     => 'inactive',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'code'       => '2026-1',
                    'name'       => 'Ganjil 2026/2027',
                    'start_date' => '2026-08-03',
                    'end_date'   => '2027-01-31',
                    'status'     => 'active',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ]);
        }

        if ($this->db->table('campus_profiles')->countAllResults() === 0) {
            $this->db->table('campus_profiles')->insert([
                'campus_name' => 'Institut Teknologi Nusantara (Akademika)',
                'tagline'     => 'Unggul dalam Rekayasa, Sains Terapan, dan Tata Kelola Akademik Digital',
                'address'     => 'Jl. Kampus Raya No. 18, Sukolilo, Surabaya 60111',
                'email'       => 'sekretariat@akademika.ac.id',
                'phone'       => '(031) 594-2026',
                'website'     => 'https://akademika.ac.id',
                'history'     => 'Didirikan sebagai pusat pendidikan tinggi rekayasa dan sains, Akademika mengintegrasikan layanan administrasi jurusan, perwalian KRS, dan pelaporan hasil studi secara transparan.',
                'vision'      => 'Menjadi perguruan tinggi teknologi yang adaptif, berintegritas, dan berdampak bagi masyarakat pada tahun 2035.',
                'mission'     => "1. Menyelenggarakan pendidikan tinggi bermutu berbasis proyek.\n2. Mengembangkan riset terapan lintas jurusan.\n3. Menyediakan layanan akademik digital yang akuntabel bagi mahasiswa dan dosen.",
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
        }

        if ($this->db->table('campus_posts')->countAllResults() === 0) {
            $this->db->table('campus_posts')->insertBatch([
                [
                    'title'        => 'Pembukaan Pengisian KRS Semester Ganjil 2026/2027',
                    'category'     => 'Akademik',
                    'content'      => 'Mahasiswa aktif diharapkan menyusun rencana studi melalui portal Akademika dan berkonsultasi dengan Dosen Wali masing-masing sebelum batas akhir perwalian.',
                    'published_at' => '2026-08-03',
                    'status'       => 'published',
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ],
                [
                    'title'        => 'Jadwal Finalisasi Nilai dan Penerbitan KHS',
                    'category'     => 'Pengumuman',
                    'content'      => 'Dosen pengampu menginput dan mengajukan nilai kelas, kemudian bagian akademik memfinalisasi nilai agar KHS dan Transkrip Nilai mahasiswa diperbarui otomatis.',
                    'published_at' => '2026-11-10',
                    'status'       => 'published',
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ],
                [
                    'title'        => 'Simposium Riset Mahasiswa Lintas Jurusan 2026',
                    'category'     => 'Kegiatan',
                    'content'      => 'Jurusan Teknik Elektro dan Informatika bersama Jurusan Teknik Sipil mengundang seluruh mahasiswa mempresentasikan karya tugas akhir dan proyek terapan.',
                    'published_at' => '2026-10-15',
                    'status'       => 'published',
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ],
            ]);
        }
    }
}
