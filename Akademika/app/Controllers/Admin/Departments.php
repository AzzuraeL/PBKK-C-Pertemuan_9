<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DepartmentModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Departments extends BaseController
{
    public function index(): string
    {
        $q = trim((string) $this->request->getGet('q'));
        $model = new DepartmentModel();
        if ($q !== '') {
            $model->groupStart()->like('code', $q)->orLike('name', $q)->groupEnd();
        }

        return view('admin/departments/index', [
            'title'        => 'Data Jurusan',
            'activeNav'    => 'departments',
            'sectionLabel' => 'Master Data',
            'records'      => $model->orderBy('code', 'ASC')->findAll(),
            'search'       => $q,
            'success'      => service('session')->getFlashdata('success'),
            'error'        => service('session')->getFlashdata('error'),
        ]);
    }

    public function createForm(): string
    {
        return view('admin/departments/form', [
            'title'        => 'Tambah Jurusan',
            'activeNav'    => 'departments',
            'sectionLabel' => 'Master Data',
            'record'       => null,
            'errors'       => [],
        ]);
    }

    public function store()
    {
        return $this->save(null);
    }

    public function edit(int $id): string
    {
        $record = (new DepartmentModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return view('admin/departments/form', [
            'title'        => 'Edit Jurusan',
            'activeNav'    => 'departments',
            'sectionLabel' => 'Master Data',
            'record'       => $record,
            'errors'       => [],
        ]);
    }

    public function update(int $id)
    {
        $record = (new DepartmentModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return $this->save($record);
    }

    public function setStatus(int $id)
    {
        $model = new DepartmentModel();
        $record = $model->find($id) ?? throw PageNotFoundException::forPageNotFound();
        $next = $record['status'] === 'active' ? 'inactive' : 'active';
        $model->update($id, ['status' => $next]);

        return redirect()->to(site_url('admin/departments'), 303)->with('success', 'Status jurusan diperbarui.');
    }

    private function save(?array $record)
    {
        $data = [
            'code'   => strtoupper(trim((string) $this->request->getPost('code'))),
            'name'   => trim((string) $this->request->getPost('name')),
            'status' => trim((string) ($this->request->getPost('status') ?? 'active')),
        ];
        if (! in_array($data['status'], ['active', 'inactive'], true)) {
            $data['status'] = 'active';
        }

        $rules = [
            'code' => 'required|max_length[20]',
            'name' => 'required|max_length[150]',
        ];
        if (! $this->validateData($data, $rules)) {
            return $this->response->setStatusCode(422)->setBody(view('admin/departments/form', [
                'title'        => $record ? 'Edit Jurusan' : 'Tambah Jurusan',
                'activeNav'    => 'departments',
                'sectionLabel' => 'Master Data',
                'record'       => $record ? array_merge($record, $data) : $data,
                'errors'       => $this->validator->getErrors(),
            ]));
        }

        $model = new DepartmentModel();
        $dup = $model->where('code', $data['code']);
        if ($record !== null) {
            $dup->where('id !=', (int) $record['id']);
        }
        if ($dup->first() !== null) {
            return $this->response->setStatusCode(422)->setBody(view('admin/departments/form', [
                'title'        => $record ? 'Edit Jurusan' : 'Tambah Jurusan',
                'activeNav'    => 'departments',
                'sectionLabel' => 'Master Data',
                'record'       => $record ? array_merge($record, $data) : $data,
                'errors'       => ['code' => 'Kode jurusan sudah terdaftar.'],
            ]));
        }

        if ($record === null) {
            $model->insert($data);
        } else {
            $model->update((int) $record['id'], $data);
        }

        return redirect()->to(site_url('admin/departments'), 303)->with('success', $record ? 'Jurusan berhasil diperbarui.' : 'Jurusan berhasil ditambahkan.');
    }
}
