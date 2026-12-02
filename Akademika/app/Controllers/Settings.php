<?php

namespace App\Controllers;

use App\Models\LecturerModel;
use App\Models\StudentModel;
use App\Models\UserModel;

class Settings extends BaseController
{
    public function index()
    {
        $auth = service('session')->get('auth');
        $user = (new UserModel())->find((int) $auth['user_id']);
        $profile = match ($auth['role']) {
            'mahasiswa' => (new StudentModel())->where('user_id', (int) $auth['user_id'])->first(),
            'dosen'     => (new LecturerModel())->where('user_id', (int) $auth['user_id'])->first(),
            default     => null,
        };

        return view('settings/index', [
            'title'        => 'Pengaturan Akun',
            'activeNav'    => 'settings',
            'sectionLabel' => 'Akun',
            'user'         => $user,
            'profile'      => $profile,
            'role'         => $auth['role'],
            'success'      => service('session')->getFlashdata('success'),
            'error'        => service('session')->getFlashdata('error'),
        ]);
    }

    public function updateProfile()
    {
        $auth = service('session')->get('auth');
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $username = trim((string) $this->request->getPost('username'));
        $phone = trim((string) $this->request->getPost('phone'));

        $users = new UserModel();
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->to(site_url('settings'))->with('error', 'Format email tidak valid.');
        }

        $duplicate = $users->where('email', $email)->where('id !=', (int) $auth['user_id'])->first();
        if ($duplicate !== null) {
            return redirect()->to(site_url('settings'))->with('error', 'Email tersebut sudah digunakan akun lain.');
        }

        $users->update((int) $auth['user_id'], [
            'email'    => $email,
            'username' => $username !== '' ? $username : null,
        ]);

        if ($auth['role'] === 'mahasiswa') {
            $student = (new StudentModel())->where('user_id', (int) $auth['user_id'])->first();
            if ($student !== null) {
                (new StudentModel())->update((int) $student['id'], ['phone' => $phone !== '' ? $phone : null]);
            }
        } elseif ($auth['role'] === 'dosen') {
            $lecturer = (new LecturerModel())->where('user_id', (int) $auth['user_id'])->first();
            if ($lecturer !== null) {
                (new LecturerModel())->update((int) $lecturer['id'], ['phone' => $phone !== '' ? $phone : null]);
            }
        }

        $auth['email'] = $email;
        service('session')->set('auth', $auth);

        return redirect()->to(site_url('settings'))->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword()
    {
        $auth = service('session')->get('auth');
        $current = (string) $this->request->getPost('current_password');
        $new = (string) $this->request->getPost('new_password');
        $confirm = (string) $this->request->getPost('confirm_password');

        $users = new UserModel();
        $user = $users->find((int) $auth['user_id']);
        if (! is_array($user) || ! password_verify($current, $user['password_hash'])) {
            return redirect()->to(site_url('settings'))->with('error', 'Kata sandi saat ini tidak sesuai.');
        }
        if (strlen($new) < 8 || strlen($new) > 72 || $new !== $confirm) {
            return redirect()->to(site_url('settings'))->with('error', 'Kata sandi baru minimal 8 karakter dan harus sama dengan konfirmasi.');
        }

        $users->update((int) $user['id'], ['password_hash' => password_hash($new, PASSWORD_DEFAULT)]);

        return redirect()->to(site_url('settings'))->with('success', 'Kata sandi berhasil diperbarui.');
    }
}
