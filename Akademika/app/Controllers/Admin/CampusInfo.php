<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CampusPostModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class CampusInfo extends BaseController
{
    public function index(): string
    {
        return view('admin/campus/info_index', [
            'title'        => 'Informasi Kampus',
            'activeNav'    => 'campus_info',
            'sectionLabel' => 'Portal Kampus',
            'records'      => (new CampusPostModel())->orderBy('published_at', 'DESC')->findAll(),
            'success'      => service('session')->getFlashdata('success'),
            'error'        => service('session')->getFlashdata('error'),
        ]);
    }

    public function createForm(): string
    {
        return view('admin/campus/info_form', [
            'title'        => 'Tambah Informasi Kampus',
            'activeNav'    => 'campus_info',
            'sectionLabel' => 'Portal Kampus',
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
        $record = (new CampusPostModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return view('admin/campus/info_form', [
            'title'        => 'Edit Informasi Kampus',
            'activeNav'    => 'campus_info',
            'sectionLabel' => 'Portal Kampus',
            'record'       => $record,
            'errors'       => [],
        ]);
    }

    public function update(int $id)
    {
        $record = (new CampusPostModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return $this->save($record);
    }

    public function delete(int $id)
    {
        $model = new CampusPostModel();
        $model->find($id) ?? throw PageNotFoundException::forPageNotFound();
        $model->delete($id);

        return redirect()->to(site_url('admin/campus-info'), 303)->with('success', 'Informasi kampus dihapus.');
    }

    private function save(?array $record)
    {
        $data = [
            'title'        => trim((string) $this->request->getPost('title')),
            'category'     => trim((string) $this->request->getPost('category')),
            'content'      => trim((string) $this->request->getPost('content')),
            'published_at' => trim((string) $this->request->getPost('published_at')) ?: date('Y-m-d'),
            'status'       => in_array($this->request->getPost('status'), ['published', 'draft'], true) ? $this->request->getPost('status') : 'published',
        ];
        if (! $this->validateData($data, [
            'title'    => 'required|max_length[160]',
            'category' => 'required|max_length[60]',
            'content'  => 'required|max_length[5000]',
        ])) {
            return $this->response->setStatusCode(422)->setBody(view('admin/campus/info_form', [
                'title'        => $record ? 'Edit Informasi Kampus' : 'Tambah Informasi Kampus',
                'activeNav'    => 'campus_info',
                'sectionLabel' => 'Portal Kampus',
                'record'       => $record ? array_merge($record, $data) : $data,
                'errors'       => $this->validator->getErrors(),
            ]));
        }

        $model = new CampusPostModel();
        if ($record === null) {
            $model->insert($data);
        } else {
            $model->update((int) $record['id'], $data);
        }

        return redirect()->to(site_url('admin/campus-info'), 303)->with('success', 'Informasi kampus berhasil disimpan.');
    }
}
