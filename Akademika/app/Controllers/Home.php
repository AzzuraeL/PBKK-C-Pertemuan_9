<?php

namespace App\Controllers;

use App\Models\CampusPostModel;
use App\Models\CampusProfileModel;
use App\Models\ContactMessageModel;
use App\Models\DepartmentModel;
use App\Models\StudyProgramModel;

class Home extends BaseController
{
    public function index(): string
    {
        $profile = (new CampusProfileModel())->first() ?? [
            'campus_name' => 'Akademika',
            'tagline'     => 'Sistem Informasi Akademik Terpadu',
            'address'     => 'Surabaya',
            'email'       => 'info@akademika.ac.id',
            'phone'       => '-',
            'website'     => '',
            'history'     => '',
            'vision'      => '',
            'mission'     => '',
        ];

        $posts = (new CampusPostModel())
            ->where('status', 'published')
            ->orderBy('published_at', 'DESC')
            ->findAll(6);

        $departments = (new DepartmentModel())->where('status', 'active')->orderBy('name', 'ASC')->findAll();
        $programs = (new StudyProgramModel())
            ->select('study_programs.*, departments.name AS department_name')
            ->join('departments', 'departments.id = study_programs.department_id', 'left')
            ->where('study_programs.status', 'active')
            ->orderBy('study_programs.name', 'ASC')
            ->findAll();

        return view('portal/home', [
            'profile'     => $profile,
            'posts'       => $posts,
            'departments' => $departments,
            'programs'    => $programs,
            'success'     => service('session')->getFlashdata('contact_success'),
            'error'       => service('session')->getFlashdata('contact_error'),
        ]);
    }

    public function submitContact()
    {
        $data = [
            'sender_name'  => trim((string) $this->request->getPost('sender_name')),
            'sender_email' => strtolower(trim((string) $this->request->getPost('sender_email'))),
            'subject'      => trim((string) $this->request->getPost('subject')),
            'message'      => trim((string) $this->request->getPost('message')),
        ];

        $rules = [
            'sender_name'  => 'required|max_length[120]',
            'sender_email' => 'required|valid_email|max_length[150]',
            'subject'      => 'required|max_length[160]',
            'message'      => 'required|max_length[2000]',
        ];

        if (! $this->validateData($data, $rules)) {
            service('session')->setFlashdata('contact_error', 'Mohon lengkapi nama, email valid, subjek, dan isi pesan dengan benar.');

            return redirect()->to(site_url('/#hubungi-kami'));
        }

        (new ContactMessageModel())->insert($data + ['status' => 'unread']);
        service('session')->setFlashdata('contact_success', 'Pesan Anda berhasil dikirim. Bagian akademik akan segera menindaklanjuti.');

        return redirect()->to(site_url('/#hubungi-kami'));
    }
}
