<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AcademicAdvisorModel;
use App\Models\AcademicPeriodModel;
use App\Models\LecturerModel;
use App\Models\StudentModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Advisors extends BaseController
{
    public function index(): string
    {
        $records = (new AcademicAdvisorModel())
            ->select('academic_advisors.*, students.student_number, students.full_name AS student_name, lecturers.lecturer_number, lecturers.full_name AS lecturer_name, academic_periods.code AS period_code')
            ->join('students', 'students.id = academic_advisors.student_id')
            ->join('lecturers', 'lecturers.id = academic_advisors.lecturer_id')
            ->join('academic_periods', 'academic_periods.id = academic_advisors.academic_period_id', 'left')
            ->orderBy('students.student_number', 'ASC')
            ->findAll();

        return view('admin/advisors/index', [
            'title'        => 'Dosen Wali',
            'activeNav'    => 'advisors',
            'sectionLabel' => 'Penugasan',
            'records'      => $records,
            'success'      => service('session')->getFlashdata('success'),
            'error'        => service('session')->getFlashdata('error'),
        ]);
    }

    public function createForm(): string
    {
        return view('admin/advisors/form', [
            'title'        => 'Tetapkan Dosen Wali',
            'activeNav'    => 'advisors',
            'sectionLabel' => 'Penugasan',
            'students'     => (new StudentModel())->where('status', 'active')->orderBy('student_number', 'ASC')->findAll(),
            'lecturers'    => (new LecturerModel())->where('status', 'active')->orderBy('full_name', 'ASC')->findAll(),
            'periods'      => (new AcademicPeriodModel())->orderBy('code', 'DESC')->findAll(),
            'errors'       => [],
        ]);
    }

    public function store()
    {
        $periodRaw = trim((string) $this->request->getPost('academic_period_id'));
        $data = [
            'student_id'         => trim((string) $this->request->getPost('student_id')),
            'lecturer_id'        => trim((string) $this->request->getPost('lecturer_id')),
            'academic_period_id' => $periodRaw !== '' ? (int) $periodRaw : null,
            'effective_from'     => trim((string) $this->request->getPost('effective_from')) ?: date('Y-m-d'),
            'effective_to'       => trim((string) $this->request->getPost('effective_to')) ?: null,
            'status'             => 'active',
        ];
        if (! $this->validateData($data, [
            'student_id'     => 'required|is_natural_no_zero',
            'lecturer_id'    => 'required|is_natural_no_zero',
            'effective_from' => 'required',
        ])) {
            return redirect()->to(site_url('admin/advisors/new'))->with('error', 'Lengkapi mahasiswa, dosen wali, dan tanggal efektif.');
        }

        (new AcademicAdvisorModel())->insert($data);

        return redirect()->to(site_url('admin/advisors'), 303)->with('success', 'Penugasan dosen wali berhasil disimpan.');
    }

    public function setStatus(int $id)
    {
        $model = new AcademicAdvisorModel();
        $record = $model->find($id) ?? throw PageNotFoundException::forPageNotFound();
        $model->update($id, ['status' => $record['status'] === 'active' ? 'inactive' : 'active']);

        return redirect()->to(site_url('admin/advisors'), 303)->with('success', 'Status dosen wali diperbarui.');
    }
}
