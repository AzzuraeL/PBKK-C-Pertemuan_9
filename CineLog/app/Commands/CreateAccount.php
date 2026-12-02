<?php

namespace App\Commands;

use App\Models\UserModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use CodeIgniter\Database\Exceptions\DatabaseException;

class CreateAccount extends BaseCommand
{
    protected $group = 'CineLog';
    protected $name = 'cinelog:create-user';
    protected $description = 'Membuat akun admin atau user secara lokal.';
    protected $usage = 'cinelog:create-user <admin|user> <nama> <email>';

    public function run(array $params)
    {
        $role = $params[0] ?? '';
        $name = trim($params[1] ?? '');
        $email = strtolower(trim($params[2] ?? ''));
        $password = getenv('CINELOG_ACCOUNT_PASSWORD');
        if (count($params) !== 3 || ! in_array($role, ['admin', 'user'], true) || $name === '' || mb_strlen($name) > 100
            || strlen($email) > 150 || ! filter_var($email, FILTER_VALIDATE_EMAIL) || ! is_string($password)
            || strlen($password) < 12 || strlen($password) > 72 || str_contains($password, "\0")) {
            CLI::error('Gunakan role admin atau user, nama dan email valid, serta CINELOG_ACCOUNT_PASSWORD sepanjang 12–72 byte.');
            return EXIT_ERROR;
        }
        $users = new UserModel();
        try {
            if ($users->where('email', $email)->first() !== null || $users->insert([
                'name' => $name,
                'email' => $email,
                'role' => $role,
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            ]) === false) {
                CLI::error('Akun gagal dibuat. Periksa apakah email sudah digunakan.');
                return EXIT_ERROR;
            }
        } catch (DatabaseException) {
            CLI::error('Akun gagal dibuat. Periksa konfigurasi dan ketersediaan database.');
            return EXIT_ERROR;
        }
        CLI::write('Akun CineLog berhasil dibuat.', 'green');
        return EXIT_SUCCESS;
    }
}
