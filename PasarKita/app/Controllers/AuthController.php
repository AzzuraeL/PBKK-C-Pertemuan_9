<?php

namespace App\Controllers;

use App\Models\RoleModel;
use App\Models\UserModel;

class AuthController extends BaseController
{
    private const DUMMY_HASH = '$2y$12$r7Xgbc8tCJrt16Z78iDLJ.0XtQZzUfHRz5zqGeXaMoIot6.glr8ci';

    public function loginForm()
    {
        return view('auth/login', [
            'title' => 'Masuk',
            'email' => '',
            'error' => service('session')->getFlashdata('error'),
        ]);
    }

    public function login()
    {
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');

        if (! service('throttler')->check('pasarkita-login-' . hash('sha256', $this->request->getIPAddress()), 15, 60)) {
            return $this->response->setStatusCode(429)->setBody(view('auth/login', [
                'title' => 'Masuk',
                'email' => $email,
                'error' => 'Terlalu banyak percobaan masuk. Tunggu sebentar.',
            ]));
        }

        $user = (new UserModel())
            ->select('users.*, roles.name AS role')
            ->join('roles', 'roles.id = users.role_id')
            ->where('users.email', $email)
            ->first();

        $valid = password_verify($password, $user['password_hash'] ?? self::DUMMY_HASH);
        if (! $valid || $user === null || (int) $user['is_active'] !== 1) {
            return $this->response->setStatusCode(422)->setBody(view('auth/login', [
                'title' => 'Masuk',
                'email' => $email,
                'error' => 'Email atau kata sandi tidak sesuai.',
            ]));
        }

        session()->regenerate(true);
        session()->set('pasarkita_user_id', (int) $user['id']);

        return redirect()->route(service('account')->destination($user), [], 303);
    }

    public function registerForm()
    {
        return view('auth/register', [
            'title'  => 'Daftar Pelanggan',
            'values' => [],
            'errors' => [],
        ]);
    }

    public function register()
    {
        $data = [
            'name'     => trim((string) $this->request->getPost('name')),
            'email'    => strtolower(trim((string) $this->request->getPost('email'))),
            'password' => (string) $this->request->getPost('password'),
            'confirm'  => (string) $this->request->getPost('password_confirmation'),
        ];

        if (! $this->validateData($data, [
            'name'     => 'required|max_length[120]',
            'email'    => 'required|valid_email|max_length[150]',
            'password' => 'required|min_length[8]|max_length[72]',
            'confirm'  => 'required|matches[password]',
        ])) {
            return $this->response->setStatusCode(422)->setBody(view('auth/register', [
                'title'  => 'Daftar Pelanggan',
                'values' => $data,
                'errors' => $this->validator->getErrors(),
            ]));
        }

        $users = new UserModel();
        if ($users->where('email', $data['email'])->first() !== null) {
            return $this->response->setStatusCode(422)->setBody(view('auth/register', [
                'title'  => 'Daftar Pelanggan',
                'values' => $data,
                'errors' => ['email' => 'Email sudah terdaftar.'],
            ]));
        }

        $role = (new RoleModel())->where('name', 'customer')->first();
        $id = $users->insert([
            'role_id'       => (int) $role['id'],
            'name'          => $data['name'],
            'email'         => $data['email'],
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            'is_active'     => 1,
        ]);

        session()->regenerate(true);
        session()->set('pasarkita_user_id', (int) $id);

        return redirect()->route('customer.dashboard', [], 303)->with('notice', 'Pendaftaran berhasil. Selamat berbelanja di PasarKita.');
    }

    public function logout()
    {
        session()->destroy();
        $cookie = config(\Config\Cookie::class);

        return redirect()->route('home', [], 303)
            ->deleteCookie(config(\Config\Session::class)->cookieName, $cookie->domain, $cookie->path, '');
    }
}
