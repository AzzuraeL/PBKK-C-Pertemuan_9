<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CampusProfileModel;

class CampusProfile extends BaseController
{
    public function identity(): string
    {
        return view('admin/campus/identity', [
            'title'        => 'Identitas Kampus',
            'activeNav'    => 'campus_identity',
            'sectionLabel' => 'Portal Kampus',
            'record'       => (new CampusProfileModel())->first() ?? [],
            'success'      => service('session')->getFlashdata('success'),
            'error'        => service('session')->getFlashdata('error'),
        ]);
    }

    public function saveIdentity()
    {
        $data = [
            'campus_name' => trim((string) $this->request->getPost('campus_name')),
            'tagline'     => trim((string) $this->request->getPost('tagline')),
            'address'     => trim((string) $this->request->getPost('address')),
            'email'       => strtolower(trim((string) $this->request->getPost('email'))),
            'phone'       => trim((string) $this->request->getPost('phone')),
            'website'     => trim((string) $this->request->getPost('website')),
        ];
        if (! $this->validateData($data, [
            'campus_name' => 'required|max_length[150]',
            'tagline'     => 'required|max_length[200]',
            'address'     => 'required|max_length[255]',
            'email'       => 'required|valid_email|max_length[150]',
            'phone'       => 'required|max_length[40]',
        ])) {
            return redirect()->to(site_url('admin/campus-identity'), 303)->with('error', 'Lengkapi identitas kampus dengan data valid.');
        }

        $model = new CampusProfileModel();
        $existing = $model->first();
        if ($existing === null) {
            $model->insert($data + ['history' => '', 'vision' => '', 'mission' => '']);
        } else {
            $model->update((int) $existing['id'], $data);
        }

        return redirect()->to(site_url('admin/campus-identity'), 303)->with('success', 'Identitas kampus berhasil diperbarui.');
    }

    public function about(): string
    {
        return view('admin/campus/about', [
            'title'        => 'Tentang Kampus',
            'activeNav'    => 'campus_about',
            'sectionLabel' => 'Portal Kampus',
            'record'       => (new CampusProfileModel())->first() ?? [],
            'success'      => service('session')->getFlashdata('success'),
            'error'        => service('session')->getFlashdata('error'),
        ]);
    }

    public function saveAbout()
    {
        $data = [
            'history' => trim((string) $this->request->getPost('history')),
            'vision'  => trim((string) $this->request->getPost('vision')),
            'mission' => trim((string) $this->request->getPost('mission')),
        ];
        if (! $this->validateData($data, [
            'history' => 'required|max_length[5000]',
            'vision'  => 'required|max_length[2000]',
            'mission' => 'required|max_length[3000]',
        ])) {
            return redirect()->to(site_url('admin/campus-about'), 303)->with('error', 'Lengkapi sejarah, visi, dan misi kampus.');
        }

        $model = new CampusProfileModel();
        $existing = $model->first();
        if ($existing === null) {
            $model->insert($data + ['campus_name' => 'Akademika', 'tagline' => '', 'address' => '', 'email' => 'info@akademika.ac.id', 'phone' => '-', 'website' => '']);
        } else {
            $model->update((int) $existing['id'], $data);
        }

        return redirect()->to(site_url('admin/campus-about'), 303)->with('success', 'Informasi tentang kampus berhasil diperbarui.');
    }
}
