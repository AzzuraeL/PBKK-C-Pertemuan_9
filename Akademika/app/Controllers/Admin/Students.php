<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\RoleModel;
use App\Models\StudentModel;
use App\Models\StudyProgramModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Students extends BaseController
{
    public function index(): string
    {
        $q = trim((string) $this->request->getGet('q'));
        $prodiId = trim((string) $this->request->getGet('study_program_id'));

        $model = (new StudentModel())
            ->select('students.*, users.email, users.status AS user_status, study_programs.name AS program_name, study_programs.code AS program_code')
            ->join('users', 'users.id = students.user_id')
            ->join('study_programs', 'study_programs.id = students.study_program_id');
        if ($q !== '') {
            $model->groupStart()->like('students.student_number', $q)->orLike('students.full_name', $q)->orLike('users.email', $q)->groupEnd();
        }
        if ($prodiId !== '' && ctype_digit($prodiId)) {
            $model->where('students.study_program_id', (int) $prodiId);
        }

        return view('admin/students/index', [
            'title'        => 'Data Mahasiswa',
            'activeNav'    => 'students',
            'sectionLabel' => 'Akademik',
            'records'      => $model->orderBy('students.student_number', 'ASC')->findAll(),
            'programs'     => (new StudyProgramModel())->orderBy('name', 'ASC')->findAll(),
            'search'       => $q,
            'programId'    => $prodiId,
            'success'      => service('session')->getFlashdata('success'),
            'error'        => service('session')->getFlashdata('error'),
        ]);
    }

    public function createForm(): string
    {
        return view('admin/students/form', [
            'title'        => 'Tambah Mahasiswa',
            'activeNav'    => 'students',
            'sectionLabel' => 'Akademik',
            'record'       => null,
            'programs'     => (new StudyProgramModel())->where('status', 'active')->orderBy('name', 'ASC')->findAll(),
            'errors'       => [],
        ]);
    }

    public function store()
    {
        $data = [
            'student_number'   => strtoupper(trim((string) $this->request->getPost('student_number'))),
            'full_name'        => trim((string) $this->request->getPost('full_name')),
            'email'            => strtolower(trim((string) $this->request->getPost('email'))),
            'study_program_id' => trim((string) $this->request->getPost('study_program_id')),
            'phone'            => trim((string) $this->request->getPost('phone')) ?: null,
            'address'          => trim((string) $this->request->getPost('address')) ?: null,
            'password'         => (string) $this->request->getPost('password'),
        ];

        $programs = (new StudyProgramModel())->where('status', 'active')->orderBy('name', 'ASC')->findAll();
        if (! $this->validateData($data, [
            'student_number'   => 'required|max_length[40]',
            'full_name'        => 'required|max_length[150]',
            'email'            => 'required|valid_email|max_length[150]',
            'study_program_id' => 'required|is_natural_no_zero',
            'password'         => 'required|min_length[8]|max_length[72]',
        ])) {
            return $this->response->setStatusCode(422)->setBody(view('admin/students/form', [
                'title'        => 'Tambah Mahasiswa',
                'activeNav'    => 'students',
                'sectionLabel' => 'Akademik',
                'record'       => $data,
                'programs'     => $programs,
                'errors'       => $this->validator->getErrors(),
            ]));
        }

        $users = new UserModel();
        $students = new StudentModel();
        if ($users->where('email', $data['email'])->first() !== null || $students->where('student_number', $data['student_number'])->first() !== null) {
            return $this->response->setStatusCode(422)->setBody(view('admin/students/form', [
                'title'        => 'Tambah Mahasiswa',
                'activeNav'    => 'students',
                'sectionLabel' => 'Akademik',
                'record'       => $data,
                'programs'     => $programs,
                'errors'       => ['student_number' => 'NIM atau email sudah terdaftar.'],
            ]));
        }

        $role = (new RoleModel())->where('name', 'mahasiswa')->first();
        $db = db_connect();
        $db->transBegin();
        $userId = $users->insert([
            'role_id'       => (int) $role['id'],
            'username'      => strtolower($data['student_number']),
            'email'         => $data['email'],
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            'status'        => 'active',
        ]);
        $students->insert([
            'user_id'          => (int) $userId,
            'study_program_id' => (int) $data['study_program_id'],
            'student_number'   => $data['student_number'],
            'full_name'        => $data['full_name'],
            'phone'            => $data['phone'],
            'address'          => $data['address'],
            'status'           => 'active',
        ]);
        $db->transCommit();

        return redirect()->to(site_url('admin/students'), 303)->with('success', 'Mahasiswa berhasil ditambahkan.');
    }

    public function show(int $id): string
    {
        $record = (new StudentModel())
            ->select('students.*, users.email, users.status AS user_status, study_programs.name AS program_name, study_programs.code AS program_code')
            ->join('users', 'users.id = students.user_id')
            ->join('study_programs', 'study_programs.id = students.study_program_id')
            ->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return view('admin/students/show', [
            'title'        => 'Detail Mahasiswa',
            'activeNav'    => 'students',
            'sectionLabel' => 'Akademik',
            'record'       => $record,
        ]);
    }

    public function edit(int $id): string
    {
        $record = (new StudentModel())
            ->select('students.*, users.email')
            ->join('users', 'users.id = students.user_id')
            ->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return view('admin/students/form', [
            'title'        => 'Edit Mahasiswa',
            'activeNav'    => 'students',
            'sectionLabel' => 'Akademik',
            'record'       => $record,
            'programs'     => (new StudyProgramModel())->orderBy('name', 'ASC')->findAll(),
            'errors'       => [],
        ]);
    }

    public function update(int $id)
    {
        $students = new StudentModel();
        $record = $students->find($id) ?? throw PageNotFoundException::forPageNotFound();
        $data = [
            'student_number'   => strtoupper(trim((string) $this->request->getPost('student_number'))),
            'full_name'        => trim((string) $this->request->getPost('full_name')),
            'study_program_id' => trim((string) $this->request->getPost('study_program_id')),
            'phone'            => trim((string) $this->request->getPost('phone')) ?: null,
            'address'          => trim((string) $this->request->getPost('address')) ?: null,
        ];

        if (! $this->validateData($data, [
            'student_number'   => 'required|max_length[40]',
            'full_name'        => 'required|max_length[150]',
            'study_program_id' => 'required|is_natural_no_zero',
        ])) {
            return $this->response->setStatusCode(422)->setBody(view('admin/students/form', [
                'title'        => 'Edit Mahasiswa',
                'activeNav'    => 'students',
                'sectionLabel' => 'Akademik',
                'record'       => array_merge($record, $data),
                'programs'     => (new StudyProgramModel())->orderBy('name', 'ASC')->findAll(),
                'errors'       => $this->validator->getErrors(),
            ]));
        }

        $students->update($id, $data);

        return redirect()->to(site_url('admin/students/' . $id), 303)->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function setStatus(int $id)
    {
        $students = new StudentModel();
        $record = $students->find($id) ?? throw PageNotFoundException::forPageNotFound();
        $next = $record['status'] === 'active' ? 'inactive' : 'active';
        $students->update($id, ['status' => $next]);
        (new UserModel())->update((int) $record['user_id'], ['status' => $next]);

        return redirect()->to(site_url('admin/students'), 303)->with('success', 'Status mahasiswa dan akun diperbarui.');
    }
}
