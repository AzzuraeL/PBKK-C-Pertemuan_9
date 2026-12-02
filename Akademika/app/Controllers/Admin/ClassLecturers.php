<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ClassLecturerModel;
use App\Models\ClassModel;
use App\Models\LecturerModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ClassLecturers extends BaseController
{
    public function index(): string
    {
        $records = (new ClassLecturerModel())
            ->select('class_lecturers.*, classes.class_code, courses.course_code, courses.name AS course_name, academic_periods.code AS period_code, lecturers.lecturer_number, lecturers.full_name AS lecturer_name')
            ->join('classes', 'classes.id = class_lecturers.class_id')
            ->join('courses', 'courses.id = classes.course_id')
            ->join('academic_periods', 'academic_periods.id = classes.academic_period_id')
            ->join('lecturers', 'lecturers.id = class_lecturers.lecturer_id')
            ->orderBy('academic_periods.code', 'DESC')
            ->orderBy('courses.course_code', 'ASC')
            ->findAll();

        return view('admin/class_lecturers/index', [
            'title'        => 'Dosen Pengampu Kelas',
            'activeNav'    => 'class_lecturers',
            'sectionLabel' => 'Penugasan',
            'records'      => $records,
            'success'      => service('session')->getFlashdata('success'),
            'error'        => service('session')->getFlashdata('error'),
        ]);
    }

    public function createForm(): string
    {
        return view('admin/class_lecturers/form', [
            'title'        => 'Tugaskan Dosen Pengampu',
            'activeNav'    => 'class_lecturers',
            'sectionLabel' => 'Penugasan',
            'classes'      => (new ClassModel())->select('classes.id, classes.class_code, courses.course_code, courses.name AS course_name, academic_periods.code AS period_code')->join('courses', 'courses.id = classes.course_id')->join('academic_periods', 'academic_periods.id = classes.academic_period_id')->where('classes.status', 'active')->orderBy('academic_periods.code', 'DESC')->findAll(),
            'lecturers'    => (new LecturerModel())->where('status', 'active')->orderBy('full_name', 'ASC')->findAll(),
            'errors'       => [],
        ]);
    }

    public function store()
    {
        $data = [
            'class_id'       => trim((string) $this->request->getPost('class_id')),
            'lecturer_id'    => trim((string) $this->request->getPost('lecturer_id')),
            'effective_from' => trim((string) $this->request->getPost('effective_from')) ?: date('Y-m-d'),
            'effective_to'   => trim((string) $this->request->getPost('effective_to')) ?: null,
            'status'         => 'active',
        ];
        if (! $this->validateData($data, [
            'class_id'       => 'required|is_natural_no_zero',
            'lecturer_id'    => 'required|is_natural_no_zero',
            'effective_from' => 'required',
        ])) {
            return redirect()->to(site_url('admin/class-lecturers/new'))->with('error', 'Lengkapi pilihan kelas, dosen, dan tanggal efektif.');
        }

        (new ClassLecturerModel())->insert($data);

        return redirect()->to(site_url('admin/class-lecturers'), 303)->with('success', 'Penugasan dosen pengampu berhasil disimpan.');
    }

    public function setStatus(int $id)
    {
        $model = new ClassLecturerModel();
        $record = $model->find($id) ?? throw PageNotFoundException::forPageNotFound();
        $model->update($id, ['status' => $record['status'] === 'active' ? 'inactive' : 'active']);

        return redirect()->to(site_url('admin/class-lecturers'), 303)->with('success', 'Status penugasan pengampu diperbarui.');
    }
}
