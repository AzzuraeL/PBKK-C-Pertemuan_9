<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    private const DUMMY_HASH = '$2y$12$r7Xgbc8tCJrt16Z78iDLJ.0XtQZzUfHRz5zqGeXaMoIot6.glr8ci';

    public function form()
    {
        $account = service('account');
        $user = $account->current();
        if ($user !== null) {
            return redirect()->route($account->destination($user))->noCache();
        }

        return $this->response->noCache()->setBody(view('login'));
    }

    public function login()
    {
        $account = service('account');
        $existing = $account->current();
        if ($existing !== null) {
            return redirect()->route($account->destination($existing), [], 303)->noCache();
        }
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $email = is_string($email) ? strtolower(trim($email)) : '';
        if (! service('throttler')->check('cinelog-login-' . hash('sha256', $this->request->getIPAddress()), 12, 60)) {
            return $this->response->setStatusCode(429)->noCache()->setBody(view('login', [
                'error' => 'Terlalu banyak percobaan masuk. Coba lagi sebentar.',
            ]));
        }
        if (strlen($email) <= 150 && filter_var($email, FILTER_VALIDATE_EMAIL)
            && is_string($password) && strlen($password) <= 72 && ! str_contains($password, "\0")) {
            $user = (new UserModel())->where('email', $email)->first();
            $valid = password_verify($password, $user['password_hash'] ?? self::DUMMY_HASH);
            if ($valid && $user !== null && in_array($user['role'], ['admin', 'user'], true)) {
                session()->regenerate(true);
                session()->set('cinelog_user', $user['id']);

                return redirect()->route($account->destination($user), [], 303)->noCache();
            }
        }

        return $this->response->setStatusCode(422)->noCache()->setBody(view('login', [
            'email' => substr($email, 0, 150),
            'error' => 'Email atau kata sandi tidak sesuai.',
        ]));
    }

    public function logout()
    {
        session()->destroy();
        $cookie = config(\Config\Cookie::class);

        return redirect()->route('home', [], 303)->deleteCookie(config(\Config\Session::class)->cookieName, $cookie->domain, $cookie->path, '')->noCache();
    }

    public function account()
    {
        return view('account');
    }
}
