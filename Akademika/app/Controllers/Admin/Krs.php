<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AcademicPeriodModel;
use App\Models\KrsItemModel;
use App\Models\KrsModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Krs extends BaseController
{
    public function index(): string
    {
        $q = trim((string) $this->request->getGet('q'));
        $status = trim((string) $this->request->getGet('status'));
        $periodId = trim((string) $this->request->getGet('academic_period_id'));

        $model = (new KrsModel())
            ->select('krs.*, students.student_number, students.full_name AS student_name, academic_periods.code AS period_code, academic_periods.name AS period_name, lecturers.full_name AS advisor_name')
            ->join('students', 'students.id = krs.student_id')
            ->join('academic_periods', 'academic_periods.id = krs.academic_period_id')
            ->join('lecturers', 'lecturers.id = krs.advisor_id', 'left');
        if ($q !== '') {
            $model->groupStart()->like('students.student_number', $q)->orLike('students.full_name', $q)->groupEnd();
        }
        if (in_array($status, ['draft', 'submitted', 'approved', 'rejected'], true)) {
            $model->where('krs.status', $status);
        }
        if ($periodId !== '' && ctype_digit($periodId)) {
            $model->where('krs.academic_period_id', (int) $periodId);
        }

        return view('admin/krs/index', [
            'title'        => 'Monitoring KRS',
            'activeNav'    => 'krs',
            'sectionLabel' => 'Akademik',
            'records'      => $model->orderBy('krs.id', 'DESC')->findAll(),
            'periods'      => (new AcademicPeriodModel())->orderBy('code', 'DESC')->findAll(),
            'search'       => $q,
            'status'       => $status,
            'periodId'     => $periodId,
        ]);
    }

    public function show(int $id): string
    {
        $krs = (new KrsModel())
            ->select('krs.*, students.student_number, students.full_name AS student_name, academic_periods.code AS period_code, academic_periods.name AS period_name, lecturers.full_name AS advisor_name')
            ->join('students', 'students.id = krs.student_id')
            ->join('academic_periods', 'academic_periods.id = krs.academic_period_id')
            ->join('lecturers', 'lecturers.id = krs.advisor_id', 'left')
            ->find($id) ?? throw PageNotFoundException::forPageNotFound();

        $items = (new KrsItemModel())
            ->select('krs_items.*, classes.class_code, courses.course_code, courses.name AS course_name, courses.credit')
            ->join('classes', 'classes.id = krs_items.class_id')
            ->join('courses', 'courses.id = classes.course_id')
            ->where('krs_items.krs_id', $id)
            ->orderBy('courses.course_code', 'ASC')
            ->findAll();

        return view('admin/krs/show', [
            'title'        => 'Detail KRS',
            'activeNav'    => 'krs',
            'sectionLabel' => 'Akademik',
            'krs'          => $krs,
            'items'        => $items,
        ]);
    }
}
