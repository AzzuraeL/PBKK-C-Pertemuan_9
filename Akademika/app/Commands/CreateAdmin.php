<?php

namespace App\Commands;

use App\Models\RoleModel;
use App\Models\UserModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class CreateAdmin extends BaseCommand
{
    protected $group       = 'Akademika';
    protected $name        = 'akademika:create-admin';
    protected $description = 'Membuat akun admin awal Akademika.';
    protected $usage       = 'akademika:create-admin [email]';

    public function run(array $params)
    {
        $email = strtolower(trim($params[0] ?? 'admin@akademika.local'));
        $password = getenv('AKADEMIKA_ADMIN_PASSWORD');
        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || ! is_string($password) || strlen($password) < 12 || strlen($password) > 72) {
            CLI::error('Gunakan email valid dan AKADEMIKA_ADMIN_PASSWORD sepanjang 12–72 byte.');
            return EXIT_ERROR;
        }

        $role = (new RoleModel())->where('name', 'admin')->first();
        if (! is_array($role)) {
            CLI::error('Role admin belum tersedia. Jalankan php spark db:seed DatabaseSeeder terlebih dahulu.');
            return EXIT_ERROR;
        }

        $users = new UserModel();
        if ($users->where('email', $email)->first() !== null) {
            CLI::error('Email admin sudah terdaftar.');
            return EXIT_ERROR;
        }

        $users->insert([
            'role_id'       => (int) $role['id'],
            'username'      => 'admin',
            'email'         => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'status'        => 'active',
        ]);

        CLI::write('Akun admin Akademika berhasil dibuat: ' . $email, 'green');
        return EXIT_SUCCESS;
    }
}
