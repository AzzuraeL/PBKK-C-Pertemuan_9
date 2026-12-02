<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DepartmentModel;
use App\Models\StudyProgramModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class StudyPrograms extends BaseController
{
    public function index(): string
    {
        $q = trim((string) $this->request->getGet('q'));
        $model = (new StudyProgramModel())
            ->select('study_programs.*, departments.name AS department_name, departments.code AS department_code')
            ->join('departments', 'departments.id = study_programs.department_id', 'left');
        if ($q !== '') {
            $model->groupStart()->like('study_programs.code', $q)->orLike('study_programs.name', $q)->groupEnd();
        }

        return view('admin/study_programs/index', [
            'title'        => 'Program Studi',
            'activeNav'    => 'programs',
            'sectionLabel' => 'Master Data',
            'records'      => $model->orderBy('study_programs.code', 'ASC')->findAll(),
            'search'       => $q,
            'success'      => service('session')->getFlashdata('success'),
            'error'        => service('session')->getFlashdata('error'),
        ]);
    }

    public function createForm(): string
    {
        return view('admin/study_programs/form', [
            'title'        => 'Tambah Program Studi',
            'activeNav'    => 'programs',
            'sectionLabel' => 'Master Data',
            'record'       => null,
            'departments'  => (new DepartmentModel())->where('status', 'active')->orderBy('name', 'ASC')->findAll(),
            'errors'       => [],
        ]);
    }

    public function store()
    {
        return $this->save(null);
    }

    public function edit(int $id): string
    {
        $record = (new StudyProgramModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return view('admin/study_programs/form', [
            'title'        => 'Edit Program Studi',
            'activeNav'    => 'programs',
            'sectionLabel' => 'Master Data',
            'record'       => $record,
            'departments'  => (new DepartmentModel())->orderBy('name', 'ASC')->findAll(),
            'errors'       => [],
        ]);
    }

    public function update(int $id)
    {
        $record = (new StudyProgramModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return $this->save($record);
    }

    public function setStatus(int $id)
    {
        $model = new StudyProgramModel();
        $record = $model->find($id) ?? throw PageNotFoundException::forPageNotFound();
        $model->update($id, ['status' => $record['status'] === 'active' ? 'inactive' : 'active']);

        return redirect()->to(site_url('admin/study-programs'), 303)->with('success', 'Status program studi diperbarui.');
    }

    private function save(?array $record)
    {
        $deptRaw = trim((string) $this->request->getPost('department_id'));
        $data = [
            'department_id' => $deptRaw !== '' ? (int) $deptRaw : null,
            'code'          => strtoupper(trim((string) $this->request->getPost('code'))),
            'name'          => trim((string) $this->request->getPost('name')),
            'status'        => in_array($this->request->getPost('status'), ['active', 'inactive'], true) ? $this->request->getPost('status') : 'active',
        ];

        $departments = (new DepartmentModel())->orderBy('name', 'ASC')->findAll();
        if (! $this->validateData($data, ['code' => 'required|max_length[20]', 'name' => 'required|max_length[255]'])) {
            return $this->response->setStatusCode(422)->setBody(view('admin/study_programs/form', [
                'title'        => $record ? 'Edit Program Studi' : 'Tambah Program Studi',
                'activeNav'    => 'programs',
                'sectionLabel' => 'Master Data',
                'record'       => $record ? array_merge($record, $data) : $data,
                'departments'  => $departments,
                'errors'       => $this->validator->getErrors(),
            ]));
        }

        $model = new StudyProgramModel();
        $dup = $model->where('code', $data['code']);
        if ($record !== null) {
            $dup->where('id !=', (int) $record['id']);
        }
        if ($dup->first() !== null) {
            return $this->response->setStatusCode(422)->setBody(view('admin/study_programs/form', [
                'title'        => $record ? 'Edit Program Studi' : 'Tambah Program Studi',
                'activeNav'    => 'programs',
                'sectionLabel' => 'Master Data',
                'record'       => $record ? array_merge($record, $data) : $data,
                'departments'  => $departments,
                'errors'       => ['code' => 'Kode program studi sudah digunakan.'],
            ]));
        }

        if ($record === null) {
            $model->insert($data);
        } else {
            $model->update((int) $record['id'], $data);
        }

        return redirect()->to(site_url('admin/study-programs'), 303)->with('success', $record ? 'Program studi berhasil diperbarui.' : 'Program studi berhasil ditambahkan.');
    }
}
