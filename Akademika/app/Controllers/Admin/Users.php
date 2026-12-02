<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\RoleModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Users extends BaseController
{
    public function index(): string
    {
        $q = trim((string) $this->request->getGet('q'));
        $model = (new UserModel())
            ->select('users.*, roles.name AS role_name')
            ->join('roles', 'roles.id = users.role_id');
        if ($q !== '') {
            $model->groupStart()->like('users.email', $q)->orLike('users.username', $q)->groupEnd();
        }

        return view('admin/users/index', [
            'title'        => 'Manajemen Users',
            'activeNav'    => 'users',
            'sectionLabel' => 'Pengguna',
            'records'      => $model->orderBy('users.id', 'ASC')->findAll(),
            'search'       => $q,
            'success'      => service('session')->getFlashdata('success'),
            'error'        => service('session')->getFlashdata('error'),
        ]);
    }

    public function createForm(): string
    {
        return view('admin/users/form', [
            'title'        => 'Tambah User',
            'activeNav'    => 'users',
            'sectionLabel' => 'Pengguna',
            'record'       => null,
            'roles'        => (new RoleModel())->orderBy('id', 'ASC')->findAll(),
            'errors'       => [],
        ]);
    }

    public function store()
    {
        return $this->save(null);
    }

    public function edit(int $id): string
    {
        $record = (new UserModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return view('admin/users/form', [
            'title'        => 'Edit User',
            'activeNav'    => 'users',
            'sectionLabel' => 'Pengguna',
            'record'       => $record,
            'roles'        => (new RoleModel())->orderBy('id', 'ASC')->findAll(),
            'errors'       => [],
        ]);
    }

    public function update(int $id)
    {
        $record = (new UserModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return $this->save($record);
    }

    public function setStatus(int $id)
    {
        $auth = service('session')->get('auth');
        if ((int) ($auth['user_id'] ?? 0) === $id) {
            return redirect()->to(site_url('admin/users'), 303)->with('error', 'Tidak dapat menonaktifkan akun Anda sendiri.');
        }
        $model = new UserModel();
        $record = $model->find($id) ?? throw PageNotFoundException::forPageNotFound();
        $model->update($id, ['status' => $record['status'] === 'active' ? 'inactive' : 'active']);

        return redirect()->to(site_url('admin/users'), 303)->with('success', 'Status akun pengguna diperbarui.');
    }

    private function save(?array $record)
    {
        $password = (string) $this->request->getPost('password');
        $data = [
            'role_id'  => trim((string) $this->request->getPost('role_id')),
            'username' => trim((string) $this->request->getPost('username')) ?: null,
            'email'    => strtolower(trim((string) $this->request->getPost('email'))),
            'status'   => in_array($this->request->getPost('status'), ['active', 'inactive'], true) ? $this->request->getPost('status') : 'active',
        ];
        $roles = (new RoleModel())->orderBy('id', 'ASC')->findAll();
        $rules = [
            'role_id' => 'required|is_natural_no_zero',
            'email'   => 'required|valid_email|max_length[150]',
        ];
        if ($record === null || $password !== '') {
            $data['password'] = $password;
            $rules['password'] = 'required|min_length[8]|max_length[72]';
        }

        if (! $this->validateData($data, $rules)) {
            return $this->response->setStatusCode(422)->setBody(view('admin/users/form', [
                'title'        => $record ? 'Edit User' : 'Tambah User',
                'activeNav'    => 'users',
                'sectionLabel' => 'Pengguna',
                'record'       => $record ? array_merge($record, $data) : $data,
                'roles'        => $roles,
                'errors'       => $this->validator->getErrors(),
            ]));
        }

        $model = new UserModel();
        $dup = $model->where('email', $data['email']);
        if ($record !== null) {
            $dup->where('id !=', (int) $record['id']);
        }
        if ($dup->first() !== null) {
            return $this->response->setStatusCode(422)->setBody(view('admin/users/form', [
                'title'        => $record ? 'Edit User' : 'Tambah User',
                'activeNav'    => 'users',
                'sectionLabel' => 'Pengguna',
                'record'       => $record ? array_merge($record, $data) : $data,
                'roles'        => $roles,
                'errors'       => ['email' => 'Email sudah terdaftar.'],
            ]));
        }

        $payload = [
            'role_id'  => (int) $data['role_id'],
            'username' => $data['username'],
            'email'    => $data['email'],
            'status'   => $data['status'],
        ];
        if ($password !== '') {
            $payload['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        }

        if ($record === null) {
            $model->insert($payload);
        } else {
            $model->update((int) $record['id'], $payload);
        }

        return redirect()->to(site_url('admin/users'), 303)->with('success', $record ? 'Data user berhasil diperbarui.' : 'User baru berhasil ditambahkan.');
    }
}
