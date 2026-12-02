<?php

namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;
use App\Libraries\GradeScale;
use App\Models\GradeModel;
use App\Models\KrsModel;
use App\Models\StudentModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $auth = service('session')->get('auth');
        $student = (new StudentModel())
            ->select('students.*, study_programs.name AS program_name')
            ->join('study_programs', 'study_programs.id = students.study_program_id')
            ->where('students.user_id', (int) $auth['user_id'])
            ->first() ?? throw PageNotFoundException::forPageNotFound();

        $krsRows = (new KrsModel())->where('student_id', (int) $student['id'])->findAll();
        $finalGrades = (new GradeModel())
            ->select('grades.final_grade, grades.numeric_score, courses.credit')
            ->join('krs_items', 'krs_items.id = grades.krs_item_id')
            ->join('krs', 'krs.id = krs_items.krs_id')
            ->join('classes', 'classes.id = krs_items.class_id')
            ->join('courses', 'courses.id = classes.course_id')
            ->where('krs.student_id', (int) $student['id'])
            ->where('krs.status', 'approved')
            ->where('grades.status', 'finalized')
            ->findAll();
        $summary = GradeScale::summarize($finalGrades);

        return view('mahasiswa/dashboard', [
            'title'        => 'Dashboard Mahasiswa',
            'activeNav'    => 'dashboard',
            'sectionLabel' => 'Mahasiswa',
            'student'      => $student,
            'krsCount'     => count($krsRows),
            'pendingKrs'   => count(array_filter($krsRows, static fn (array $r): bool => $r['status'] === 'submitted')),
            'summary'      => $summary,
        ]);
    }
}
