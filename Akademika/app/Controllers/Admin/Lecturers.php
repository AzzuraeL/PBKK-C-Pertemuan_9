<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LecturerModel;
use App\Models\RoleModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Lecturers extends BaseController
{
    public function index(): string
    {
        $q = trim((string) $this->request->getGet('q'));
        $model = (new LecturerModel())
            ->select('lecturers.*, users.email, users.status AS user_status')
            ->join('users', 'users.id = lecturers.user_id');
        if ($q !== '') {
            $model->groupStart()->like('lecturers.lecturer_number', $q)->orLike('lecturers.full_name', $q)->orLike('users.email', $q)->groupEnd();
        }

        return view('admin/lecturers/index', [
            'title'        => 'Data Dosen',
            'activeNav'    => 'lecturers',
            'sectionLabel' => 'Akademik',
            'records'      => $model->orderBy('lecturers.lecturer_number', 'ASC')->findAll(),
            'search'       => $q,
            'success'      => service('session')->getFlashdata('success'),
            'error'        => service('session')->getFlashdata('error'),
        ]);
    }

    public function createForm(): string
    {
        return view('admin/lecturers/form', [
            'title'        => 'Tambah Dosen',
            'activeNav'    => 'lecturers',
            'sectionLabel' => 'Akademik',
            'record'       => null,
            'errors'       => [],
        ]);
    }

    public function store()
    {
        $data = [
            'lecturer_number' => strtoupper(trim((string) $this->request->getPost('lecturer_number'))),
            'full_name'       => trim((string) $this->request->getPost('full_name')),
            'email'           => strtolower(trim((string) $this->request->getPost('email'))),
            'phone'           => trim((string) $this->request->getPost('phone')) ?: null,
            'expertise'       => trim((string) $this->request->getPost('expertise')) ?: null,
            'password'        => (string) $this->request->getPost('password'),
        ];

        if (! $this->validateData($data, [
            'lecturer_number' => 'required|max_length[40]',
            'full_name'       => 'required|max_length[150]',
            'email'           => 'required|valid_email|max_length[150]',
            'password'        => 'required|min_length[8]|max_length[72]',
        ])) {
            return $this->response->setStatusCode(422)->setBody(view('admin/lecturers/form', [
                'title'        => 'Tambah Dosen',
                'activeNav'    => 'lecturers',
                'sectionLabel' => 'Akademik',
                'record'       => $data,
                'errors'       => $this->validator->getErrors(),
            ]));
        }

        $users = new UserModel();
        $lecturers = new LecturerModel();
        if ($users->where('email', $data['email'])->first() !== null || $lecturers->where('lecturer_number', $data['lecturer_number'])->first() !== null) {
            return $this->response->setStatusCode(422)->setBody(view('admin/lecturers/form', [
                'title'        => 'Tambah Dosen',
                'activeNav'    => 'lecturers',
                'sectionLabel' => 'Akademik',
                'record'       => $data,
                'errors'       => ['lecturer_number' => 'NIDN/NIP atau email sudah terdaftar.'],
            ]));
        }

        $role = (new RoleModel())->where('name', 'dosen')->first();
        $db = db_connect();
        $db->transBegin();
        $userId = $users->insert([
            'role_id'       => (int) $role['id'],
            'username'      => strtolower($data['lecturer_number']),
            'email'         => $data['email'],
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            'status'        => 'active',
        ]);
        $lecturers->insert([
            'user_id'         => (int) $userId,
            'lecturer_number' => $data['lecturer_number'],
            'full_name'       => $data['full_name'],
            'phone'           => $data['phone'],
            'expertise'       => $data['expertise'],
            'status'          => 'active',
        ]);
        $db->transCommit();

        return redirect()->to(site_url('admin/lecturers'), 303)->with('success', 'Dosen berhasil ditambahkan.');
    }

    public function show(int $id): string
    {
        $record = (new LecturerModel())
            ->select('lecturers.*, users.email, users.status AS user_status')
            ->join('users', 'users.id = lecturers.user_id')
            ->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return view('admin/lecturers/show', [
            'title'        => 'Detail Dosen',
            'activeNav'    => 'lecturers',
            'sectionLabel' => 'Akademik',
            'record'       => $record,
        ]);
    }

    public function edit(int $id): string
    {
        $record = (new LecturerModel())
            ->select('lecturers.*, users.email')
            ->join('users', 'users.id = lecturers.user_id')
            ->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return view('admin/lecturers/form', [
            'title'        => 'Edit Dosen',
            'activeNav'    => 'lecturers',
            'sectionLabel' => 'Akademik',
            'record'       => $record,
            'errors'       => [],
        ]);
    }

    public function update(int $id)
    {
        $lecturers = new LecturerModel();
        $record = $lecturers->find($id) ?? throw PageNotFoundException::forPageNotFound();
        $data = [
            'lecturer_number' => strtoupper(trim((string) $this->request->getPost('lecturer_number'))),
            'full_name'       => trim((string) $this->request->getPost('full_name')),
            'phone'           => trim((string) $this->request->getPost('phone')) ?: null,
            'expertise'       => trim((string) $this->request->getPost('expertise')) ?: null,
        ];

        if (! $this->validateData($data, [
            'lecturer_number' => 'required|max_length[40]',
            'full_name'       => 'required|max_length[150]',
        ])) {
            return $this->response->setStatusCode(422)->setBody(view('admin/lecturers/form', [
                'title'        => 'Edit Dosen',
                'activeNav'    => 'lecturers',
                'sectionLabel' => 'Akademik',
                'record'       => array_merge($record, $data),
                'errors'       => $this->validator->getErrors(),
            ]));
        }

        $lecturers->update($id, $data);

        return redirect()->to(site_url('admin/lecturers/' . $id), 303)->with('success', 'Data dosen berhasil diperbarui.');
    }

    public function setStatus(int $id)
    {
        $lecturers = new LecturerModel();
        $record = $lecturers->find($id) ?? throw PageNotFoundException::forPageNotFound();
        $next = $record['status'] === 'active' ? 'inactive' : 'active';
        $lecturers->update($id, ['status' => $next]);
        (new UserModel())->update((int) $record['user_id'], ['status' => $next]);

        return redirect()->to(site_url('admin/lecturers'), 303)->with('success', 'Status dosen diperbarui.');
    }
}
