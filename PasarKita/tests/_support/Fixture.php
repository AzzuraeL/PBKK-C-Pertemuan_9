<?php

declare(strict_types=1);

namespace Tests\Support;

use App\Database\Seeds\DatabaseSeeder;
use App\Models\RoleModel;
use App\Models\UserModel;
use CodeIgniter\Database\BaseConnection;
use Config\Database;
use Config\Migrations;
use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RuntimeException;

final class Fixture
{
    public string $directory;
    public string $url;
    public BaseConnection $database;
    public array $accounts = [];
    private mixed $server = null;

    public function __construct()
    {
        $this->directory = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'pasarkita-fixture-' . bin2hex(random_bytes(8));
        if (! mkdir($this->directory, 0700)) {
            throw new RuntimeException('Could not create the temporary fixture directory.');
        }

        try {
            $settings = config(Database::class)->tests;
            $settings['DBDriver'] = 'SQLite3';
            $settings['DBPrefix'] = '';
            $settings['database'] = $this->directory . '/pasarkita.sqlite';
            $this->database = Database::connect($settings, false);

            $runner = service('migrations', config(Migrations::class), $this->database, false);
            $runner->setNamespace('App')->latest();
            (new DatabaseSeeder(config(Database::class), $this->database))->run();

            $roles = array_column((new RoleModel($this->database))->findAll(), 'id', 'name');
            $users = new UserModel($this->database);
            foreach (['admin' => 'Admin PasarKita', 'customer' => 'Pelanggan Demo'] as $role => $name) {
                $email = $role . '@pasarkita.test';
                $password = 'Pass-' . bin2hex(random_bytes(10));
                $users->insert([
                    'role_id'       => (int) $roles[$role],
                    'name'          => $name,
                    'email'         => $email,
                    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                    'is_active'     => 1,
                ]);
                $this->accounts[$role] = compact('email', 'password');
            }
            $this->start();
        } catch (\Throwable $error) {
            $this->close();
            throw $error;
        }
    }

    public function close(): void
    {
        if (is_resource($this->server)) {
            proc_terminate($this->server);
            proc_close($this->server);
        }
        if (isset($this->database)) {
            $this->database->close();
        }
        $directory = realpath($this->directory);
        if ($directory === false || dirname($directory) !== realpath(sys_get_temp_dir())
            || ! str_starts_with(basename($directory), 'pasarkita-fixture-')) {
            return;
        }

        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($directory, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST,
        );
        foreach ($files as $file) {
            $path = $file->getPathname();
            if ($file->isDir() && ! $file->isLink()) {
                rmdir($path);
            } else {
                unlink($path);
            }
        }
        rmdir($directory);
    }

    private function start(): void
    {
        $socket = stream_socket_server('tcp://127.0.0.1:0');
        if ($socket === false) {
            throw new RuntimeException('Could not reserve a loopback port.');
        }
        $address = stream_socket_get_name($socket, false);
        fclose($socket);
        $this->url = 'http://' . $address . '/';

        $command = [PHP_BINARY, '-d', 'upload_tmp_dir=' . $this->directory, '-S', $address, '-t', 'public', __DIR__ . '/router.php'];
        if (PHP_OS_FAMILY === 'Windows') {
            $ini = (string) @file_get_contents(php_ini_loaded_file() ?: '');
            if (! preg_match('/^\s*extension\s*=\s*"?(?:php_)?sqlite3\b/im', $ini)) {
                array_splice($command, 1, 0, ['-d', 'extension=sqlite3']);
            }
            if (! preg_match('/^\s*extension\s*=\s*"?(?:php_)?gd\b/im', $ini)) {
                array_splice($command, 1, 0, ['-d', 'extension=gd']);
            }
        }
        $log = $this->directory . '/server.log';
        $environment = array_replace(getenv(), [
            'PASARKITA_TEST_DIRECTORY' => $this->directory,
            'PASARKITA_TEST_URL'       => $this->url,
        ]);
        $this->server = proc_open($command, [0 => ['pipe', 'r'], 1 => ['file', $log, 'a'], 2 => ['file', $log, 'a']], $pipes, ROOTPATH, $environment);
        if (! is_resource($this->server)) {
            throw new RuntimeException('Could not start the loopback fixture server.');
        }
        fclose($pipes[0]);

        $client = curl_init($this->url);
        curl_setopt_array($client, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 1, CURLOPT_NOPROXY => '127.0.0.1']);
        for ($attempt = 0; $attempt < 50; $attempt++) {
            curl_exec($client);
            if (curl_getinfo($client, CURLINFO_RESPONSE_CODE) === 200) {
                return;
            }
            usleep(100_000);
        }
        throw new RuntimeException('The loopback fixture server did not become ready. ' . file_get_contents($log));
    }
}
