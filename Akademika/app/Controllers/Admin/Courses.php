<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CourseModel;
use App\Models\StudyProgramModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Courses extends BaseController
{
    public function index(): string
    {
        $q = trim((string) $this->request->getGet('q'));
        $model = (new CourseModel())
            ->select('courses.*, study_programs.name AS program_name')
            ->join('study_programs', 'study_programs.id = courses.study_program_id', 'left');
        if ($q !== '') {
            $model->groupStart()->like('courses.course_code', $q)->orLike('courses.name', $q)->groupEnd();
        }

        return view('admin/courses/index', [
            'title'        => 'Mata Kuliah',
            'activeNav'    => 'courses',
            'sectionLabel' => 'Master Data',
            'records'      => $model->orderBy('courses.course_code', 'ASC')->findAll(),
            'search'       => $q,
            'success'      => service('session')->getFlashdata('success'),
            'error'        => service('session')->getFlashdata('error'),
        ]);
    }

    public function createForm(): string
    {
        return view('admin/courses/form', [
            'title'        => 'Tambah Mata Kuliah',
            'activeNav'    => 'courses',
            'sectionLabel' => 'Master Data',
            'record'       => null,
            'programs'     => (new StudyProgramModel())->orderBy('name', 'ASC')->findAll(),
            'errors'       => [],
        ]);
    }

    public function store()
    {
        return $this->save(null);
    }

    public function edit(int $id): string
    {
        $record = (new CourseModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return view('admin/courses/form', [
            'title'        => 'Edit Mata Kuliah',
            'activeNav'    => 'courses',
            'sectionLabel' => 'Master Data',
            'record'       => $record,
            'programs'     => (new StudyProgramModel())->orderBy('name', 'ASC')->findAll(),
            'errors'       => [],
        ]);
    }

    public function update(int $id)
    {
        $record = (new CourseModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return $this->save($record);
    }

    public function setStatus(int $id)
    {
        $model = new CourseModel();
        $record = $model->find($id) ?? throw PageNotFoundException::forPageNotFound();
        $model->update($id, ['status' => $record['status'] === 'active' ? 'inactive' : 'active']);

        return redirect()->to(site_url('admin/courses'), 303)->with('success', 'Status mata kuliah diperbarui.');
    }

    private function save(?array $record)
    {
        $prodiRaw = trim((string) $this->request->getPost('study_program_id'));
        $data = [
            'study_program_id' => $prodiRaw !== '' ? (int) $prodiRaw : null,
            'course_code'      => strtoupper(trim((string) $this->request->getPost('course_code'))),
            'name'             => trim((string) $this->request->getPost('name')),
            'credit'           => trim((string) $this->request->getPost('credit')),
            'semester'         => trim((string) ($this->request->getPost('semester') ?? '1')),
            'description'      => trim((string) $this->request->getPost('description')) ?: null,
            'status'           => in_array($this->request->getPost('status'), ['active', 'inactive'], true) ? $this->request->getPost('status') : 'active',
        ];

        $programs = (new StudyProgramModel())->orderBy('name', 'ASC')->findAll();
        if (! $this->validateData($data, [
            'course_code' => 'required|max_length[30]',
            'name'        => 'required|max_length[150]',
            'credit'      => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[12]',
            'semester'    => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[14]',
        ])) {
            return $this->response->setStatusCode(422)->setBody(view('admin/courses/form', [
                'title'        => $record ? 'Edit Mata Kuliah' : 'Tambah Mata Kuliah',
                'activeNav'    => 'courses',
                'sectionLabel' => 'Master Data',
                'record'       => $record ? array_merge($record, $data) : $data,
                'programs'     => $programs,
                'errors'       => $this->validator->getErrors(),
            ]));
        }

        $model = new CourseModel();
        $dup = $model->where('course_code', $data['course_code']);
        if ($record !== null) {
            $dup->where('id !=', (int) $record['id']);
        }
        if ($dup->first() !== null) {
            return $this->response->setStatusCode(422)->setBody(view('admin/courses/form', [
                'title'        => $record ? 'Edit Mata Kuliah' : 'Tambah Mata Kuliah',
                'activeNav'    => 'courses',
                'sectionLabel' => 'Master Data',
                'record'       => $record ? array_merge($record, $data) : $data,
                'programs'     => $programs,
                'errors'       => ['course_code' => 'Kode mata kuliah sudah digunakan.'],
            ]));
        }

        if ($record === null) {
            $model->insert($data);
        } else {
            $model->update((int) $record['id'], $data);
        }

        return redirect()->to(site_url('admin/courses'), 303)->with('success', 'Mata kuliah berhasil disimpan.');
    }
}
