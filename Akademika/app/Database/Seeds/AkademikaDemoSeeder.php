<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use RuntimeException;

class AkademikaDemoSeeder extends Seeder
{
    public function run()
    {
        $password = getenv('AKADEMIKA_DEMO_PASSWORD') ?: 'DemoAkademika!2026';
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $now = date('Y-m-d H:i:s');

        (new DatabaseSeeder($this->config, $this->db))->run();

        $roles = array_column($this->db->table('roles')->get()->getResultArray(), 'id', 'name');
        $programs = array_column($this->db->table('study_programs')->get()->getResultArray(), 'id', 'code');
        $periods = array_column($this->db->table('academic_periods')->get()->getResultArray(), 'id', 'code');

        if ($this->db->table('users')->where('email', 'admin@akademika.test')->countAllResults() === 0) {
            $this->db->table('users')->insert([
                'role_id'       => (int) $roles['admin'],
                'username'      => 'admin.akademik',
                'email'         => 'admin@akademika.test',
                'password_hash' => $hash,
                'status'        => 'active',
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);
        }
        $adminId = (int) $this->db->table('users')->where('email', 'admin@akademika.test')->get()->getRowArray()['id'];

        $lecturerSpecs = [
            ['email' => 'dosen.if@akademika.test', 'user' => 'aditya.if', 'nip' => 'DSN-IF-001', 'name' => 'Dr. Aditya Pranata', 'exp' => 'Rekayasa Perangkat Lunak'],
            ['email' => 'dosen.te@akademika.test', 'user' => 'laras.te',  'nip' => 'DSN-TE-001', 'name' => 'Ir. Laras Maheswari', 'exp' => 'Sistem Kendali'],
        ];
        $lecturerIds = [];
        $lecturerUserIds = [];
        foreach ($lecturerSpecs as $spec) {
            $existing = $this->db->table('users')->where('email', $spec['email'])->get()->getRowArray();
            if ($existing === null) {
                $this->db->table('users')->insert([
                    'role_id'       => (int) $roles['dosen'],
                    'username'      => $spec['user'],
                    'email'         => $spec['email'],
                    'password_hash' => $hash,
                    'status'        => 'active',
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ]);
                $uid = (int) $this->db->insertID();
            } else {
                $uid = (int) $existing['id'];
            }
            $lecturerUserIds[$spec['nip']] = $uid;
            $prof = $this->db->table('lecturers')->where('user_id', $uid)->get()->getRowArray();
            if ($prof === null) {
                $this->db->table('lecturers')->insert([
                    'user_id'         => $uid,
                    'lecturer_number' => $spec['nip'],
                    'full_name'       => $spec['name'],
                    'phone'           => '08123456000',
                    'expertise'       => $spec['exp'],
                    'status'          => 'active',
                    'created_at'      => $now,
                    'updated_at'      => $now,
                ]);
                $lecturerIds[$spec['nip']] = (int) $this->db->insertID();
            } else {
                $lecturerIds[$spec['nip']] = (int) $prof['id'];
            }
        }

        $studentSpecs = [
            ['email' => 'mhs.alya@akademika.test',  'user' => 'alya.if',  'nim' => '202401001', 'name' => 'Alya Prameswari', 'prodi' => 'IF'],
            ['email' => 'mhs.rizky@akademika.test', 'user' => 'rizky.if', 'nim' => '202401002', 'name' => 'Rizky Adinata',   'prodi' => 'IF'],
            ['email' => 'mhs.tegar@akademika.test', 'user' => 'tegar.te', 'nim' => '202402001', 'name' => 'Tegar Kurniawan', 'prodi' => 'TE'],
        ];
        $studentIds = [];
        foreach ($studentSpecs as $spec) {
            $existing = $this->db->table('users')->where('email', $spec['email'])->get()->getRowArray();
            if ($existing === null) {
                $this->db->table('users')->insert([
                    'role_id'       => (int) $roles['mahasiswa'],
                    'username'      => $spec['user'],
                    'email'         => $spec['email'],
                    'password_hash' => $hash,
                    'status'        => 'active',
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ]);
                $uid = (int) $this->db->insertID();
            } else {
                $uid = (int) $existing['id'];
            }
            $prof = $this->db->table('students')->where('user_id', $uid)->get()->getRowArray();
            if ($prof === null) {
                $this->db->table('students')->insert([
                    'user_id'          => $uid,
                    'study_program_id' => (int) $programs[$spec['prodi']],
                    'student_number'   => $spec['nim'],
                    'full_name'        => $spec['name'],
                    'phone'            => '08129876000',
                    'address'          => 'Surabaya',
                    'status'           => 'active',
                    'created_at'       => $now,
                    'updated_at'       => $now,
                ]);
                $studentIds[$spec['nim']] = (int) $this->db->insertID();
            } else {
                $studentIds[$spec['nim']] = (int) $prof['id'];
            }
        }

        $courseSpecs = [
            ['IF101', 'Algoritma & Pemrograman', 4, 1, 'IF'],
            ['IF102', 'Basis Data Terapan',      3, 2, 'IF'],
            ['IF201', 'Pemrograman Web Lanjut',  3, 3, 'IF'],
            ['TE101', 'Rangkaian Listrik',       3, 1, 'TE'],
        ];
        $courseIds = [];
        foreach ($courseSpecs as [$code, $name, $sks, $sem, $prodi]) {
            $row = $this->db->table('courses')->where('course_code', $code)->get()->getRowArray();
            if ($row === null) {
                $this->db->table('courses')->insert([
                    'study_program_id' => (int) $programs[$prodi],
                    'course_code'      => $code,
                    'name'             => $name,
                    'credit'           => $sks,
                    'semester'         => $sem,
                    'status'           => 'active',
                    'created_at'       => $now,
                    'updated_at'       => $now,
                ]);
                $courseIds[$code] = (int) $this->db->insertID();
            } else {
                $courseIds[$code] = (int) $row['id'];
            }
        }

        // Classes for previous period (2025-2) and active period (2026-1)
        $classSpecs = [
            ['prev-if101', $courseIds['IF101'], $periods['2025-2'], 'A', 'DSN-IF-001', '2026-02-02', '2026-06-30'],
            ['curr-if102', $courseIds['IF102'], $periods['2026-1'], 'A', 'DSN-IF-001', '2026-08-03', '2027-01-31'],
            ['curr-if201', $courseIds['IF201'], $periods['2026-1'], 'A', 'DSN-IF-001', '2026-08-03', '2027-01-31'],
            ['curr-te101', $courseIds['TE101'], $periods['2026-1'], 'A', 'DSN-TE-001', '2026-08-03', '2027-01-31'],
        ];
        $classIds = [];
        foreach ($classSpecs as [$key, $cid, $pid, $ccode, $lnip, $from, $to]) {
            $row = $this->db->table('classes')
                ->where(['course_id' => $cid, 'academic_period_id' => $pid, 'class_code' => $ccode])
                ->get()->getRowArray();
            if ($row === null) {
                $this->db->table('classes')->insert([
                    'course_id'          => $cid,
                    'academic_period_id' => $pid,
                    'class_code'         => $ccode,
                    'capacity'           => 35,
                    'status'             => 'active',
                    'created_at'         => $now,
                    'updated_at'         => $now,
                ]);
                $classId = (int) $this->db->insertID();
            } else {
                $classId = (int) $row['id'];
            }
            $classIds[$key] = $classId;

            if ($this->db->table('class_lecturers')->where(['class_id' => $classId, 'lecturer_id' => $lecturerIds[$lnip]])->countAllResults() === 0) {
                $this->db->table('class_lecturers')->insert([
                    'class_id'       => $classId,
                    'lecturer_id'    => $lecturerIds[$lnip],
                    'effective_from' => $from,
                    'effective_to'   => $to,
                    'status'         => 'active',
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ]);
            }
        }

        // Academic advisors
        foreach ([['202401001', 'DSN-IF-001'], ['202401002', 'DSN-IF-001'], ['202402001', 'DSN-TE-001']] as [$nim, $nip]) {
            if ($this->db->table('academic_advisors')->where(['student_id' => $studentIds[$nim], 'lecturer_id' => $lecturerIds[$nip]])->countAllResults() === 0) {
                $this->db->table('academic_advisors')->insert([
                    'student_id'         => $studentIds[$nim],
                    'lecturer_id'        => $lecturerIds[$nip],
                    'academic_period_id' => null,
                    'effective_from'     => '2026-01-01',
                    'effective_to'       => null,
                    'status'             => 'active',
                    'created_at'         => $now,
                    'updated_at'         => $now,
                ]);
            }
        }

        // Seed approved KRS + finalized grades for Alya across 2 periods (for KHS + Transkrip IPK!)
        // and submitted KRS for Rizky (waiting Dosen Wali review!)
        $this->seedKrsWithItems(
            $studentIds['202401001'],
            $periods['2025-2'],
            'approved',
            $lecturerIds['DSN-IF-001'],
            $lecturerUserIds['DSN-IF-001'],
            [$classIds['prev-if101']],
            [
                $classIds['prev-if101'] => [
                    'entered_by'    => $lecturerUserIds['DSN-IF-001'],
                    'finalized_by'  => $adminId,
                    'final_grade'   => 'A',
                    'numeric_score' => '90.00',
                    'status'        => 'finalized',
                    'submitted_at'  => '2026-06-20 10:00:00',
                    'finalized_at'  => '2026-06-22 10:00:00',
                ],
            ],
        );

        $this->seedKrsWithItems(
            $studentIds['202401001'],
            $periods['2026-1'],
            'approved',
            $lecturerIds['DSN-IF-001'],
            $lecturerUserIds['DSN-IF-001'],
            [$classIds['curr-if102'], $classIds['curr-if201']],
            [
                $classIds['curr-if102'] => [
                    'entered_by'    => $lecturerUserIds['DSN-IF-001'],
                    'finalized_by'  => $adminId,
                    'final_grade'   => 'B+',
                    'numeric_score' => '79.00',
                    'status'        => 'finalized',
                    'submitted_at'  => '2026-11-10 10:00:00',
                    'finalized_at'  => '2026-11-12 10:00:00',
                ],
                $classIds['curr-if201'] => [
                    'entered_by'    => $lecturerUserIds['DSN-IF-001'],
                    'finalized_by'  => null,
                    'final_grade'   => 'A-',
                    'numeric_score' => '84.00',
                    'status'        => 'submitted',
                    'submitted_at'  => '2026-11-11 10:00:00',
                    'finalized_at'  => null,
                ],
            ],
        );

        $this->seedKrsWithItems(
            $studentIds['202401002'],
            $periods['2026-1'],
            'submitted',
            $lecturerIds['DSN-IF-001'],
            null,
            [$classIds['curr-if102']],
            [],
        );

        if ($this->db->table('contact_messages')->countAllResults() === 0) {
            $this->db->table('contact_messages')->insert([
                'sender_name'  => 'Calon Mahasiswa Baru',
                'sender_email' => 'calon@example.test',
                'subject'      => 'Informasi Jadwal Perwalian Semester Baru',
                'message'      => 'Selamat pagi, kapan jadwal pembukaan pengisian KRS untuk mahasiswa baru dibuka?',
                'status'       => 'unread',
                'created_at'   => $now,
                'updated_at'   => $now,
            ]);
        }
    }

    private function seedKrsWithItems(
        int $studentId,
        int $periodId,
        string $status,
        ?int $advisorId,
        ?int $reviewedBy,
        array $classIds,
        array $gradesByClass,
    ): void {
        $now = date('Y-m-d H:i:s');
        $krs = $this->db->table('krs')->where(['student_id' => $studentId, 'academic_period_id' => $periodId])->get()->getRowArray();
        if ($krs === null) {
            $this->db->table('krs')->insert([
                'student_id'         => $studentId,
                'academic_period_id' => $periodId,
                'status'             => $status,
                'submitted_at'       => $status === 'draft' ? null : $now,
                'advisor_id'         => $advisorId,
                'reviewed_at'        => in_array($status, ['approved', 'rejected'], true) ? $now : null,
                'reviewed_by'        => $reviewedBy,
                'rejection_reason'   => null,
                'created_at'         => $now,
                'updated_at'         => $now,
            ]);
            $krsId = (int) $this->db->insertID();
        } else {
            $krsId = (int) $krs['id'];
        }

        foreach ($classIds as $classId) {
            $item = $this->db->table('krs_items')->where(['krs_id' => $krsId, 'class_id' => $classId])->get()->getRowArray();
            if ($item === null) {
                $this->db->table('krs_items')->insert([
                    'krs_id'     => $krsId,
                    'class_id'   => $classId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                $itemId = (int) $this->db->insertID();
            } else {
                $itemId = (int) $item['id'];
            }

            if (isset($gradesByClass[$classId]) && $this->db->table('grades')->where('krs_item_id', $itemId)->countAllResults() === 0) {
                $this->db->table('grades')->insert($gradesByClass[$classId] + [
                    'krs_item_id' => $itemId,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ]);
            }
        }
    }
}
