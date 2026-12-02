<?php

namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;
use App\Libraries\GradeScale;
use App\Models\AcademicPeriodModel;
use App\Models\CampusProfileModel;
use App\Models\GradeModel;
use App\Models\StudentModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Results extends BaseController
{
    public function khs(): string
    {
        $student = $this->currentStudent();
        $periods = (new AcademicPeriodModel())->orderBy('code', 'DESC')->findAll();
        $periodRaw = $this->request->getGet('academic_period_id');
        $periodId = is_string($periodRaw) && ctype_digit($periodRaw) ? (int) $periodRaw : (isset($periods[0]['id']) ? (int) $periods[0]['id'] : null);

        $query = (new GradeModel())
            ->select('grades.final_grade, grades.numeric_score, courses.course_code, courses.name AS course_name, courses.credit, classes.class_code, academic_periods.code AS period_code, academic_periods.name AS period_name')
            ->join('krs_items', 'krs_items.id = grades.krs_item_id')
            ->join('krs', 'krs.id = krs_items.krs_id')
            ->join('classes', 'classes.id = krs_items.class_id')
            ->join('courses', 'courses.id = classes.course_id')
            ->join('academic_periods', 'academic_periods.id = krs.academic_period_id')
            ->where('krs.student_id', (int) $student['id'])
            ->where('krs.status', 'approved')
            ->where('grades.status', 'finalized');

        if ($periodId !== null) {
            $query->where('krs.academic_period_id', $periodId);
        }

        $records = $query->orderBy('courses.course_code', 'ASC')->findAll();

        return view('mahasiswa/results/khs', [
            'title'        => 'Kartu Hasil Studi (KHS)',
            'activeNav'    => 'khs',
            'sectionLabel' => 'Mahasiswa',
            'student'      => $student,
            'periods'      => $periods,
            'periodId'     => $periodId,
            'summary'      => GradeScale::summarize($records),
            'campus'       => (new CampusProfileModel())->first(),
        ]);
    }

    public function transcript(): string
    {
        $student = $this->currentStudent();
        $records = (new GradeModel())
            ->select('grades.final_grade, grades.numeric_score, courses.course_code, courses.name AS course_name, courses.credit, courses.semester, classes.class_code, academic_periods.code AS period_code, academic_periods.name AS period_name')
            ->join('krs_items', 'krs_items.id = grades.krs_item_id')
            ->join('krs', 'krs.id = krs_items.krs_id')
            ->join('classes', 'classes.id = krs_items.class_id')
            ->join('courses', 'courses.id = classes.course_id')
            ->join('academic_periods', 'academic_periods.id = krs.academic_period_id')
            ->where('krs.student_id', (int) $student['id'])
            ->where('krs.status', 'approved')
            ->where('grades.status', 'finalized')
            ->orderBy('academic_periods.code', 'ASC')
            ->orderBy('courses.course_code', 'ASC')
            ->findAll();

        return view('mahasiswa/results/transcript', [
            'title'        => 'Transkrip Nilai',
            'activeNav'    => 'transcript',
            'sectionLabel' => 'Mahasiswa',
            'student'      => $student,
            'summary'      => GradeScale::summarize($records),
            'campus'       => (new CampusProfileModel())->first(),
        ]);
    }

    private function currentStudent(): array
    {
        $auth = service('session')->get('auth');

        return (new StudentModel())
            ->select('students.*, study_programs.name AS program_name, departments.name AS department_name')
            ->join('study_programs', 'study_programs.id = students.study_program_id')
            ->join('departments', 'departments.id = study_programs.department_id', 'left')
            ->where('students.user_id', (int) $auth['user_id'])
            ->where('students.status', 'active')
            ->first() ?? throw PageNotFoundException::forPageNotFound();
    }
}
