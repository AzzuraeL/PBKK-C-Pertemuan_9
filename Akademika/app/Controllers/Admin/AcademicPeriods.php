<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AcademicPeriodModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class AcademicPeriods extends BaseController
{
    public function index(): string
    {
        return view('admin/academic_periods/index', [
            'title'        => 'Tahun Akademik',
            'activeNav'    => 'periods',
            'sectionLabel' => 'Master Data',
            'records'      => (new AcademicPeriodModel())->orderBy('code', 'DESC')->findAll(),
            'success'      => service('session')->getFlashdata('success'),
            'error'        => service('session')->getFlashdata('error'),
        ]);
    }

    public function createForm(): string
    {
        return view('admin/academic_periods/form', [
            'title'        => 'Tambah Tahun Akademik',
            'activeNav'    => 'periods',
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
        $record = (new AcademicPeriodModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return view('admin/academic_periods/form', [
            'title'        => 'Edit Tahun Akademik',
            'activeNav'    => 'periods',
            'sectionLabel' => 'Master Data',
            'record'       => $record,
            'errors'       => [],
        ]);
    }

    public function update(int $id)
    {
        $record = (new AcademicPeriodModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return $this->save($record);
    }

    public function setStatus(int $id)
    {
        $model = new AcademicPeriodModel();
        $record = $model->find($id) ?? throw PageNotFoundException::forPageNotFound();
        $next = $record['status'] === 'active' ? 'inactive' : 'active';
        if ($next === 'active') {
            $model->where('status', 'active')->set(['status' => 'inactive'])->update();
        }
        $model->update($id, ['status' => $next]);

        return redirect()->to(site_url('admin/academic-periods'), 303)->with('success', 'Status tahun akademik diperbarui.');
    }

    private function save(?array $record)
    {
        $data = [
            'code'       => strtoupper(trim((string) $this->request->getPost('code'))),
            'name'       => trim((string) $this->request->getPost('name')),
            'start_date' => trim((string) $this->request->getPost('start_date')) ?: null,
            'end_date'   => trim((string) $this->request->getPost('end_date')) ?: null,
            'status'     => in_array($this->request->getPost('status'), ['active', 'inactive'], true) ? $this->request->getPost('status') : 'inactive',
        ];

        if (! $this->validateData($data, ['code' => 'required|max_length[25]', 'name' => 'required|max_length[150]'])) {
            return $this->response->setStatusCode(422)->setBody(view('admin/academic_periods/form', [
                'title'        => $record ? 'Edit Tahun Akademik' : 'Tambah Tahun Akademik',
                'activeNav'    => 'periods',
                'sectionLabel' => 'Master Data',
                'record'       => $record ? array_merge($record, $data) : $data,
                'errors'       => $this->validator->getErrors(),
            ]));
        }

        $model = new AcademicPeriodModel();
        if ($data['status'] === 'active') {
            $model->where('status', 'active')->set(['status' => 'inactive'])->update();
        }
        if ($record === null) {
            $model->insert($data);
        } else {
            $model->update((int) $record['id'], $data);
        }

        return redirect()->to(site_url('admin/academic-periods'), 303)->with('success', 'Tahun akademik berhasil disimpan.');
    }
}
