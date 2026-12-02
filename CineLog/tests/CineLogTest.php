<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Tests\Support\Fixture;

final class CineLogTest extends TestCase
{
    private Fixture $fixture;

    protected function setUp(): void
    {
        if (! extension_loaded('sqlite3') || ! extension_loaded('curl') || ! extension_loaded('gd') || ! function_exists('proc_open')) {
            self::markTestSkipped('SQLite3, cURL, GD, and proc_open are required.');
        }
        $this->fixture = new Fixture();
    }

    protected function tearDown(): void
    {
        if (isset($this->fixture)) {
            $this->fixture->close();
        }
    }

    public function testPublicPagesSearchGenreAndFallbackPoster(): void
    {
        $guest = $this->client();
        self::assertStringContainsString('Temukan film pilihan', $this->request($guest, '/')['body']);
        $catalog = $this->request($guest, '/films');
        self::assertSame(200, $catalog['status']);
        self::assertSame(8, substr_count($catalog['body'], 'class="card h-100 collection-card"'));
        $search = $this->request($guest, '/films?q=Raka%20Pradipta');
        self::assertStringContainsString('Lampu Dermaga Senja', $search['body']);
        self::assertStringNotContainsString('Benang Tenun Lembah', $search['body']);
        $byGenre = $this->request($guest, '/films?genre=Dokumenter');
        self::assertStringContainsString('Lampu Dermaga Senja', $byGenre['body']);
        self::assertStringNotContainsString('Stasiun Terakhir Utara', $byGenre['body']);
        self::assertStringContainsString('Tidak ada film yang cocok.', $this->request($guest, '/films?q=zzz')['body']);
        self::assertStringContainsString('Sinopsis', $this->request($guest, '/films/1')['body']);
        $poster = $this->request($guest, '/films/1/poster');
        self::assertSame(200, $poster['status']);
        self::assertSame(file_get_contents(FCPATH . 'assets/img/poster-placeholder.png'), $poster['body']);
        self::assertSame('nosniff', $poster['headers']['x-content-type-options']);
        self::assertSame(404, $this->request($guest, '/films/999999')['status']);
        self::assertSame(404, $this->request($guest, '/Catalog/detail/1')['status']);
    }

    public function testSeederPreservesEditedFilms(): void
    {
        $films = $this->fixture->database->table('films');
        $original = $films->getWhere(['id' => 1])->getRowArray()['synopsis'];
        $films->where('id', 1)->update(['synopsis' => 'Sinopsis yang diedit manual.']);
        try {
            $this->fixture->seed();
            self::assertSame(8, $films->countAllResults());
            self::assertSame('Sinopsis yang diedit manual.', $films->getWhere(['id' => 1])->getRowArray()['synopsis']);
        } finally {
            $films->where('id', 1)->update(['synopsis' => $original]);
        }
    }

    public function testLoginRegeneratesSessionAndLogoutInvalidatesIt(): void
    {
        $guest = $this->client();
        self::assertSame(302, $this->request($guest, '/admin/dashboard')['status']);
        $form = $this->request($guest, '/login');
        $guestId = $this->sessionId($guest);
        $invalid = $this->submit($guest, '/login', $form, ['email' => 'unknown@example.test', 'password' => 'invalid entry']);
        self::assertSame(422, $invalid['status']);
        self::assertStringContainsString('Email atau kata sandi tidak sesuai.', $invalid['body']);
        $wrong = $this->submit($guest, '/login', $invalid, ['email' => $this->fixture->accounts['admin']['email'], 'password' => 'invalid entry']);
        self::assertSame(422, $wrong['status']);
        self::assertStringContainsString('Email atau kata sandi tidak sesuai.', $wrong['body']);
        $success = $this->submit($guest, '/login', $wrong, $this->fixture->accounts['admin']);
        self::assertSame(303, $success['status']);
        self::assertSame($this->fixture->url . 'admin/dashboard', $success['headers']['location']);
        $adminId = $this->sessionId($guest);
        self::assertNotSame($guestId, $adminId);
        self::assertSame(302, $this->request($this->client($guestId), '/admin/dashboard')['status']);
        $dashboard = $this->request($guest, '/admin/dashboard');
        self::assertSame(200, $dashboard['status']);
        self::assertStringContainsString('Total film', $dashboard['body']);
        self::assertSame(404, $this->request($guest, '/logout')['status']);
        $logout = $this->submit($guest, '/logout', $dashboard);
        self::assertSame(303, $logout['status']);
        self::assertSame(302, $this->request($this->client($adminId), '/admin/dashboard')['status']);
    }

    public function testUserAndGuestCannotChangeFilms(): void
    {
        $guest = $this->client();
        $guestForm = $this->request($guest, '/login');
        self::assertSame(303, $this->submit($guest, '/admin/films', $guestForm, $this->filmData())['status']);
        $user = $this->login('user');
        $account = $this->request($user, '/account');
        self::assertSame(200, $account['status']);
        self::assertStringContainsString('Dengan peran User', $account['body']);
        self::assertSame(200, $this->request($user, '/films/1')['status']);
        foreach (['/admin/dashboard', '/admin/films', '/admin/films/create', '/admin/films/1/edit'] as $path) {
            self::assertSame(403, $this->request($user, $path)['status'], $path);
        }
        foreach (['/admin/films', '/admin/films/1/update', '/admin/films/1/delete'] as $path) {
            $denied = $this->submit($user, $path, $this->request($user, '/account'), $this->filmData());
            self::assertSame(403, $denied['status'], $path);
            self::assertStringContainsString('Akses ditolak', $denied['body']);
        }
        self::assertSame(8, $this->fixture->database->table('films')->countAllResults());
    }

    public function testAdminCRUDValidationAndCsrf(): void
    {
        $admin = $this->login('admin');
        $new = $this->request($admin, '/admin/films/create');
        self::assertSame(200, $new['status']);
        self::assertSame(403, $this->request($admin, '/admin/films', $this->filmData())['status']);
        $fields = $this->filmData();
        $invalid = $this->submit($admin, '/admin/films', $new, array_replace($fields, ['title' => '', 'release_year' => '9999']));
        self::assertSame(422, $invalid['status']);
        self::assertStringContainsString('Tahun rilis tidak boleh melebihi tahun berjalan.', $invalid['body']);
        self::assertSame(303, $this->submit($admin, '/admin/films', $invalid, $fields)['status']);
        $index = $this->request($admin, '/admin/films');
        self::assertStringContainsString('Film berhasil ditambahkan.', $index['body']);
        $film = $this->fixture->database->table('films')->getWhere(['title' => $fields['title']])->getRowArray();
        $id = $film['id'];
        $detail = $this->request($admin, '/films/' . $id);
        self::assertSame(200, $detail['status']);
        self::assertStringContainsString('&lt;b&gt;Contoh&lt;/b&gt;', $detail['body']);
        $edit = $this->request($admin, '/admin/films/' . $id . '/edit');
        self::assertSame(200, $edit['status']);
        self::assertSame(303, $this->submit($admin, '/admin/films/' . $id . '/update', $edit, array_replace($fields, ['title' => 'Film sudah diedit']))['status']);
        self::assertStringContainsString('Film sudah diedit', $this->request($admin, '/films/' . $id)['body']);
        self::assertSame(404, $this->request($admin, '/admin/films/' . $id . '/delete')['status']);
        $confirm = $this->request($admin, '/admin/films');
        self::assertStringContainsString('Ya, hapus film', $confirm['body']);
        self::assertSame(303, $this->submit($admin, '/admin/films/' . $id . '/delete', $confirm)['status']);
        self::assertStringContainsString('Film berhasil dihapus.', $this->request($admin, '/admin/films')['body']);
        self::assertSame(404, $this->request($admin, '/films/' . $id)['status']);
    }

    public function testPosterValidationReplacementAndCleanup(): void
    {
        $admin = $this->login('admin');
        $fields = $this->filmData();
        $image = imagecreatetruecolor(180, 240);
        imagefill($image, 0, 0, imagecolorallocate($image, 49, 46, 129));
        ob_start();
        imagepng($image);
        $png = ob_get_clean();
        ob_start();
        imagewebp($image);
        $webp = ob_get_clean();
        ob_start();
        imagejpeg($image);
        $jpg = ob_get_clean();
        $update = '/admin/films/1/update';
        $edit = $this->request($admin, '/admin/films/1/edit');
        foreach ([
            new CURLStringFile('file biasa', 'palsu.png', 'image/png'),
            new CURLStringFile($png, 'poster.jpg', 'image/jpeg'),
            new CURLStringFile($png . str_repeat('A', 2 * 1024 * 1024), 'besar.png', 'image/png'),
        ] as $rejected) {
            $edit = $this->submit($admin, $update, $edit, $fields + ['poster' => $rejected]);
            self::assertSame(422, $edit['status']);
            self::assertStringContainsString('poster-error', $edit['body']);
        }
        $oldPath = null;
        foreach ([['png', $png, 'image/png'], ['webp', $webp, 'image/webp'], ['jpg', $jpg, 'image/jpeg']] as [$ext, $imageBytes, $mime]) {
            $edit = $this->request($admin, '/admin/films/1/edit');
            self::assertSame(303, $this->submit($admin, $update, $edit, $fields + ['poster' => new CURLStringFile($imageBytes, 'poster.' . $ext, $mime)])['status']);
            $filename = $this->fixture->database->table('films')->getWhere(['id' => 1])->getRowArray()['poster_image'];
            self::assertMatchesRegularExpression('/^[0-9a-f]{32}\.' . $ext . '$/', $filename);
            $path = $this->fixture->directory . '/uploads/posters/' . $filename;
            self::assertFileExists($path);
            if ($oldPath !== null) {
                self::assertFileDoesNotExist($oldPath);
            }
            $oldPath = $path;
            $poster = $this->request($admin, '/films/1/poster');
            self::assertSame($mime, $poster['headers']['content-type']);
            self::assertSame($mime, getimagesizefromstring($poster['body'])['mime']);
        }
        $edit = $this->request($admin, '/admin/films/1/edit');
        self::assertSame(303, $this->submit($admin, $update, $edit, $fields)['status']);
        self::assertFileExists($oldPath);
        self::assertSame(303, $this->submit($admin, '/admin/films/1/delete', $this->request($admin, '/admin/films'))['status']);
        self::assertFileDoesNotExist($oldPath);
    }

    private function login(string $role): CurlHandle
    {
        $client = $this->client();
        $result = $this->submit($client, '/login', $this->request($client, '/login'), $this->fixture->accounts[$role]);
        self::assertSame(303, $result['status']);
        return $client;
    }

    private function filmData(): array
    {
        return [
            'title' => 'Film dari uji HTTP',
            'director' => 'Rafi Senja',
            'genre' => 'Dokumenter',
            'release_year' => '2024',
            'duration_minutes' => '25',
            'synopsis' => '<b>Contoh</b>',
        ];
    }

    private function client(?string $session = null): CurlHandle
    {
        $client = curl_init();
        curl_setopt_array($client, [CURLOPT_NOPROXY => '127.0.0.1', CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 5, CURLOPT_COOKIEFILE => '']);
        if ($session !== null) {
            curl_setopt($client, CURLOPT_COOKIELIST, "127.0.0.1\tFALSE\t/\tFALSE\t0\tcinelog_session\t" . $session);
        }
        return $client;
    }

    private function sessionId(CurlHandle $client): string
    {
        foreach (curl_getinfo($client, CURLINFO_COOKIELIST) as $cookie) {
            $parts = explode("\t", $cookie);
            if ($parts[5] === 'cinelog_session') {
                return $parts[6];
            }
        }
        self::fail('A session cookie is expected.');
    }

    private function submit(CurlHandle $client, string $path, array $form, array $data = []): array
    {
        self::assertSame(1, preg_match('/name="cinelog_csrf" value="([^"]+)"/', $form['body'], $token));
        return $this->request($client, $path, $data + ['cinelog_csrf' => $token[1]]);
    }

    private function request(CurlHandle $client, string $path, ?array $data = null): array
    {
        $headers = [];
        $payload = array_filter($data ?? [], static fn ($value) => $value instanceof CURLStringFile) ? $data : http_build_query($data ?? []);
        curl_setopt_array($client, [
            CURLOPT_URL => $this->fixture->url . ltrim($path, '/'),
            CURLOPT_HEADERFUNCTION => static function (CurlHandle $client, string $line) use (&$headers): int {
                if (str_contains($line, ':')) {
                    [$name, $value] = explode(':', $line, 2);
                    $headers[strtolower($name)] = trim($value);
                }
                return strlen($line);
            },
        ] + ($data === null ? [CURLOPT_HTTPGET => true] : [CURLOPT_POST => true, CURLOPT_POSTFIELDS => $payload]));
        $body = curl_exec($client);
        self::assertIsString($body, curl_error($client));
        return ['status' => curl_getinfo($client, CURLINFO_RESPONSE_CODE), 'body' => $body, 'headers' => $headers];
    }
}
