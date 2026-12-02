<?php

namespace App\Commands;

use App\Models\RoleModel;
use App\Models\UserModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class CreateAdmin extends BaseCommand
{
    protected $group       = 'PasarKita';
    protected $name        = 'pasarkita:create-admin';
    protected $description = 'Membuat akun admin PasarKita secara lokal.';
    protected $usage       = 'pasarkita:create-admin [nama] [email]';

    public function run(array $params)
    {
        $name = trim($params[0] ?? 'Admin PasarKita');
        $email = strtolower(trim($params[1] ?? 'admin@pasarkita.local'));
        $password = getenv('PASARKITA_ADMIN_PASSWORD');

        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || ! is_string($password) || strlen($password) < 12 || strlen($password) > 72) {
            CLI::error('Gunakan email valid dan PASARKITA_ADMIN_PASSWORD sepanjang 12–72 byte.');
            return EXIT_ERROR;
        }

        $role = (new RoleModel())->where('name', 'admin')->first();
        if ($role === null) {
            CLI::error('Role admin belum tersedia. Jalankan DatabaseSeeder terlebih dahulu.');
            return EXIT_ERROR;
        }

        $users = new UserModel();
        if ($users->where('email', $email)->first() !== null) {
            CLI::error('Email admin sudah terdaftar.');
            return EXIT_ERROR;
        }

        $users->insert([
            'role_id'       => (int) $role['id'],
            'name'          => $name,
            'email'         => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'is_active'     => 1,
        ]);

        CLI::write('Akun admin PasarKita berhasil dibuat: ' . $email, 'green');
        return EXIT_SUCCESS;
    }
}
