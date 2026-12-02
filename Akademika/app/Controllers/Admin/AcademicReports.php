<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\GradeScale;
use App\Models\AcademicPeriodModel;
use App\Models\CampusProfileModel;
use App\Models\GradeModel;
use App\Models\StudentModel;

class AcademicReports extends BaseController
{
    public function khs(): string
    {
        $students = (new StudentModel())
            ->select('students.id, students.student_number, students.full_name, study_programs.name AS program_name')
            ->join('study_programs', 'study_programs.id = students.study_program_id')
            ->orderBy('students.student_number', 'ASC')
            ->findAll();
        $periods = (new AcademicPeriodModel())->orderBy('code', 'DESC')->findAll();

        $studentId = $this->intQuery('student_id') ?? (isset($students[0]['id']) ? (int) $students[0]['id'] : null);
        $periodId = $this->intQuery('academic_period_id') ?? (isset($periods[0]['id']) ? (int) $periods[0]['id'] : null);

        $selectedStudent = null;
        foreach ($students as $st) {
            if ((int) $st['id'] === $studentId) {
                $selectedStudent = $st;
                break;
            }
        }

        $records = [];
        if ($studentId !== null) {
            $query = (new GradeModel())
                ->select('grades.final_grade, grades.numeric_score, courses.course_code, courses.name AS course_name, courses.credit, classes.class_code, academic_periods.code AS period_code, academic_periods.name AS period_name')
                ->join('krs_items', 'krs_items.id = grades.krs_item_id')
                ->join('krs', 'krs.id = krs_items.krs_id')
                ->join('classes', 'classes.id = krs_items.class_id')
                ->join('courses', 'courses.id = classes.course_id')
                ->join('academic_periods', 'academic_periods.id = krs.academic_period_id')
                ->where('krs.student_id', $studentId)
                ->where('krs.status', 'approved')
                ->where('grades.status', 'finalized');
            if ($periodId !== null) {
                $query->where('krs.academic_period_id', $periodId);
            }
            $records = $query->orderBy('courses.course_code', 'ASC')->findAll();
        }

        $summary = GradeScale::summarize($records);

        return view('admin/reports/khs', [
            'title'           => 'Kartu Hasil Studi (KHS)',
            'activeNav'       => 'khs',
            'sectionLabel'    => 'Laporan Akademik',
            'students'        => $students,
            'periods'         => $periods,
            'studentId'       => $studentId,
            'periodId'        => $periodId,
            'selectedStudent' => $selectedStudent,
            'summary'         => $summary,
            'campus'          => (new CampusProfileModel())->first(),
        ]);
    }

    public function transcript(): string
    {
        $students = (new StudentModel())
            ->select('students.id, students.student_number, students.full_name, study_programs.name AS program_name, departments.name AS department_name')
            ->join('study_programs', 'study_programs.id = students.study_program_id')
            ->join('departments', 'departments.id = study_programs.department_id', 'left')
            ->orderBy('students.student_number', 'ASC')
            ->findAll();

        $studentId = $this->intQuery('student_id') ?? (isset($students[0]['id']) ? (int) $students[0]['id'] : null);
        $selectedStudent = null;
        foreach ($students as $st) {
            if ((int) $st['id'] === $studentId) {
                $selectedStudent = $st;
                break;
            }
        }

        $records = [];
        if ($studentId !== null) {
            $records = (new GradeModel())
                ->select('grades.final_grade, grades.numeric_score, courses.course_code, courses.name AS course_name, courses.credit, courses.semester, classes.class_code, academic_periods.code AS period_code, academic_periods.name AS period_name')
                ->join('krs_items', 'krs_items.id = grades.krs_item_id')
                ->join('krs', 'krs.id = krs_items.krs_id')
                ->join('classes', 'classes.id = krs_items.class_id')
                ->join('courses', 'courses.id = classes.course_id')
                ->join('academic_periods', 'academic_periods.id = krs.academic_period_id')
                ->where('krs.student_id', $studentId)
                ->where('krs.status', 'approved')
                ->where('grades.status', 'finalized')
                ->orderBy('academic_periods.code', 'ASC')
                ->orderBy('courses.course_code', 'ASC')
                ->findAll();
        }

        return view('admin/reports/transcript', [
            'title'           => 'Transkrip Nilai',
            'activeNav'       => 'transcripts',
            'sectionLabel'    => 'Laporan Akademik',
            'students'        => $students,
            'studentId'       => $studentId,
            'selectedStudent' => $selectedStudent,
            'summary'         => GradeScale::summarize($records),
            'campus'          => (new CampusProfileModel())->first(),
        ]);
    }

    private function intQuery(string $key): ?int
    {
        $val = $this->request->getGet($key);

        return is_string($val) && ctype_digit($val) && (int) $val > 0 ? (int) $val : null;
    }
}
