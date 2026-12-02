<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Tests\Support\Fixture;

final class AkademikaTest extends TestCase
{
    private Fixture $fixture;

    protected function setUp(): void
    {
        if (! extension_loaded('sqlite3') || ! extension_loaded('curl') || ! function_exists('proc_open')) {
            self::markTestSkipped('SQLite3, cURL, and proc_open are required.');
        }
        $this->fixture = new Fixture();
    }

    protected function tearDown(): void
    {
        if (isset($this->fixture)) {
            $this->fixture->close();
        }
    }

    public function testPublicPortalAndContactForm(): void
    {
        $guest = $this->client();
        $home = $this->request($guest, '/');
        self::assertSame(200, $home['status']);
        self::assertStringContainsString('Institut Teknologi Nusantara', $home['body']);
        self::assertStringContainsString('Tentang Kampus', $home['body']);
        self::assertStringContainsString('Jurusan Teknik Elektro dan Informatika', $home['body']);
        self::assertStringContainsString('Informasi Kampus', $home['body']);

        $sent = $this->submit($guest, '/contact', $home, [
            'sender_name'  => 'Budi Pengunjung',
            'sender_email' => 'budi@example.test',
            'subject'      => 'Pertanyaan Pendaftaran',
            'message'      => 'Mohon info jadwal pendaftaran mahasiswa baru.',
        ]);
        self::assertSame(303, $sent['status']);
        $count = $this->fixture->database->table('contact_messages')->where('sender_email', 'budi@example.test')->countAllResults();
        self::assertSame(1, $count);
    }

    public function testRoleIsolationAndAuthLifecycle(): void
    {
        $guest = $this->client();
        self::assertSame(302, $this->request($guest, '/admin/dashboard')['status']);

        $mhs = $this->login('mahasiswa');
        self::assertSame(200, $this->request($mhs, '/mahasiswa/dashboard')['status']);
        self::assertSame(403, $this->request($mhs, '/admin/dashboard')['status']);
        self::assertSame(403, $this->request($mhs, '/dosen/dashboard')['status']);

        $dosen = $this->login('dosen');
        self::assertSame(200, $this->request($dosen, '/dosen/dashboard')['status']);
        self::assertSame(403, $this->request($dosen, '/admin/users')['status']);
        self::assertSame(403, $this->request($dosen, '/mahasiswa/krs')['status']);

        $admin = $this->login('admin');
        $dash = $this->request($admin, '/admin/dashboard');
        self::assertSame(200, $dash['status']);
        self::assertStringContainsString('Jurusan', $dash['body']);
        $logout = $this->submit($admin, '/logout', $dash);
        self::assertSame(303, $logout['status']);
        self::assertSame(302, $this->request($admin, '/admin/dashboard')['status']);
    }

    public function testAdminMasterDataDepartmentsUsersAndCampusInfo(): void
    {
        $admin = $this->login('admin');

        $deptForm = $this->request($admin, '/admin/departments/new');
        self::assertSame(200, $deptForm['status']);
        $createdDept = $this->submit($admin, '/admin/departments', $deptForm, [
            'code'   => 'JTI',
            'name'   => 'Jurusan Teknologi Industri',
            'status' => 'active',
        ]);
        self::assertSame(303, $createdDept['status']);
        self::assertStringContainsString('Jurusan Teknologi Industri', $this->request($admin, '/admin/departments')['body']);

        $userForm = $this->request($admin, '/admin/users/new');
        self::assertSame(200, $userForm['status']);
        $createdUser = $this->submit($admin, '/admin/users', $userForm, [
            'role_id'  => '1',
            'username' => 'operator2',
            'email'    => 'operator2@akademika.test',
            'password' => 'OperatorSandi123!',
            'status'   => 'active',
        ]);
        self::assertSame(303, $createdUser['status']);
        self::assertStringContainsString('operator2@akademika.test', $this->request($admin, '/admin/users')['body']);

        $messages = $this->request($admin, '/admin/contact-messages');
        self::assertSame(200, $messages['status']);
        self::assertStringContainsString('Calon Mahasiswa Baru', $messages['body']);
    }

    public function testKrsGradingKhsIpsAndTranscriptIpkEndToEnd(): void
    {
        // Alya already has:
        // Period 2025-2: IF101 (4 SKS, A -> 4.00 => 16.00)
        // Period 2026-1: IF102 (3 SKS, B+ -> 3.50 => 10.50), IF201 (3 SKS, A- submitted, not finalized yet)
        // Expected KHS 2025-2 IPS = 4.00; KHS 2026-1 IPS = 3.50; Transcript IPK = (16+10.5)/7 = 3.79
        $mhs = $this->login('mahasiswa');
        $khsPrev = $this->request($mhs, '/mahasiswa/khs?academic_period_id=1');
        self::assertStringContainsString('4.00', $khsPrev['body']);

        $transcriptBefore = $this->request($mhs, '/mahasiswa/transcript');
        self::assertStringContainsString('3.79', $transcriptBefore['body']);
        self::assertStringContainsString('Dengan Pujian (Cum Laude)', $transcriptBefore['body']);

        // Now Rizky's submitted KRS (id=3) gets approved by Dosen Wali, graded by Dosen, finalized by Admin!
        $dosen = $this->login('dosen');
        $krsReviewPage = $this->request($dosen, '/dosen/krs/3');
        self::assertSame(200, $krsReviewPage['status']);
        self::assertSame(303, $this->submit($dosen, '/dosen/krs/3/review', $krsReviewPage, ['decision' => 'approved'])['status']);

        $gradeClass = $this->request($dosen, '/dosen/grades/classes/2');
        self::assertSame(200, $gradeClass['status']);
        self::assertStringContainsString('Rizky Adinata', $gradeClass['body']);

        // Find Rizky's krs_item_id for class 2
        $rizkyItem = $this->fixture->database->table('krs_items')->where('krs_id', 3)->where('class_id', 2)->get()->getRowArray();
        self::assertNotNull($rizkyItem);

        $submittedGrade = $this->submit($dosen, '/dosen/grades/items/' . $rizkyItem['id'], $gradeClass, [
            'final_grade'   => 'A',
            'numeric_score' => '92',
            'action'        => 'submit',
        ]);
        self::assertSame(303, $submittedGrade['status']);

        $admin = $this->login('admin');
        $adminGrades = $this->request($admin, '/admin/grades');
        $rizkyGrade = $this->fixture->database->table('grades')->where('krs_item_id', $rizkyItem['id'])->get()->getRowArray();
        self::assertSame('submitted', $rizkyGrade['status']);
        self::assertSame(303, $this->submit($admin, '/admin/grades/' . $rizkyGrade['id'] . '/finalize', $adminGrades)['status']);

        $rizky = $this->login('rizky');
        $rizkyKhs = $this->request($rizky, '/mahasiswa/khs?academic_period_id=2');
        self::assertStringContainsString('Basis Data Terapan', $rizkyKhs['body']);
        self::assertStringContainsString('4.00', $rizkyKhs['body']);
    }

    private function login(string $key): CurlHandle
    {
        $client = $this->client();
        $form = $this->request($client, '/login');
        $res = $this->submit($client, '/login', $form, $this->fixture->accounts[$key]);
        self::assertSame(303, $res['status']);

        return $client;
    }

    private function client(): CurlHandle
    {
        $client = curl_init();
        curl_setopt_array($client, [CURLOPT_NOPROXY => '127.0.0.1', CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 5, CURLOPT_COOKIEFILE => '']);

        return $client;
    }

    private function submit(CurlHandle $client, string $path, array $form, array $data = []): array
    {
        self::assertSame(1, preg_match('/name="akademika_csrf" value="([^"]+)"/', $form['body'], $token));

        return $this->request($client, $path, $data + ['akademika_csrf' => $token[1]]);
    }

    private function request(CurlHandle $client, string $path, ?array $data = null): array
    {
        $headers = [];
        curl_setopt_array($client, [
            CURLOPT_URL            => $this->fixture->url . ltrim($path, '/'),
            CURLOPT_HEADERFUNCTION => static function (CurlHandle $ch, string $line) use (&$headers): int {
                if (str_contains($line, ':')) {
                    [$name, $value] = explode(':', $line, 2);
                    $headers[strtolower($name)] = trim($value);
                }

                return strlen($line);
            },
        ] + ($data === null ? [CURLOPT_HTTPGET => true] : [CURLOPT_POST => true, CURLOPT_POSTFIELDS => http_build_query($data)]));
        $body = curl_exec($client);
        self::assertIsString($body, curl_error($client));

        return ['status' => curl_getinfo($client, CURLINFO_RESPONSE_CODE), 'body' => $body, 'headers' => $headers];
    }
}
