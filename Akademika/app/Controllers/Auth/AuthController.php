<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Models\UserModel;

class AuthController extends BaseController
{
    private const VALID_ROLES = ['admin', 'dosen', 'mahasiswa'];
    private const DUMMY_HASH  = '$2y$12$r7Xgbc8tCJrt16Z78iDLJ.0XtQZzUfHRz5zqGeXaMoIot6.glr8ci';

    public function loginForm()
    {
        $auth = service('session')->get('auth');
        if (is_array($auth) && in_array($auth['role'] ?? null, self::VALID_ROLES, true)) {
            return redirect()->to(site_url($auth['role'] . '/dashboard'));
        }

        return view('auth/login', [
            'email'     => '',
            'errors'    => [],
            'authError' => service('session')->getFlashdata('auth_error'),
        ]);
    }

    public function login()
    {
        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');

        if (! service('throttler')->check('akademika-login-' . hash('sha256', $this->request->getIPAddress()), 15, 60)) {
            return $this->response->setStatusCode(429)->setBody(view('auth/login', [
                'email'     => $email,
                'errors'    => [],
                'authError' => 'Terlalu banyak percobaan login. Silakan tunggu sebentar.',
            ]));
        }

        if (! $this->validateData(['email' => $email, 'password' => $password], [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ])) {
            return $this->response->setStatusCode(422)->setBody(view('auth/login', [
                'email'     => $email,
                'errors'    => $this->validator->getErrors(),
                'authError' => null,
            ]));
        }

        $users = new UserModel();
        $user = $users
            ->select('users.id, users.email, users.password_hash, users.status, roles.name AS role')
            ->join('roles', 'roles.id = users.role_id')
            ->where('users.email', $email)
            ->first();

        $valid = password_verify($password, $user['password_hash'] ?? self::DUMMY_HASH);
        if (! $valid || ! is_array($user) || $user['status'] !== 'active' || ! in_array($user['role'], self::VALID_ROLES, true)) {
            return $this->response->setStatusCode(422)->setBody(view('auth/login', [
                'email'     => $email,
                'errors'    => [],
                'authError' => 'Email atau kata sandi tidak valid, atau akun sedang nonaktif.',
            ]));
        }

        $users->update((int) $user['id'], ['last_login_at' => date('Y-m-d H:i:s')]);
        $session = service('session');
        $session->regenerate(true);
        $session->set('auth', [
            'user_id' => (int) $user['id'],
            'email'   => $user['email'],
            'role'    => $user['role'],
        ]);

        return redirect()->to(site_url($user['role'] . '/dashboard'), 303);
    }

    public function logout()
    {
        service('session')->destroy();

        return redirect()->to(site_url('login'), 303);
    }
}
