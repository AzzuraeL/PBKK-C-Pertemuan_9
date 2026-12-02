<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AcademicPeriodModel;
use App\Models\ClassModel;
use App\Models\ContactMessageModel;
use App\Models\CourseModel;
use App\Models\DepartmentModel;
use App\Models\GradeModel;
use App\Models\KrsModel;
use App\Models\LecturerModel;
use App\Models\StudentModel;
use App\Models\StudyProgramModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $activePeriod = (new AcademicPeriodModel())->where('status', 'active')->first();

        return view('admin/dashboard', [
            'title'          => 'Dashboard Admin',
            'activeNav'      => 'dashboard',
            'sectionLabel'   => 'Administrator',
            'activePeriod'   => $activePeriod,
            'counts'         => [
                'departments'     => (new DepartmentModel())->countAllResults(),
                'study_programs'  => (new StudyProgramModel())->countAllResults(),
                'courses'         => (new CourseModel())->countAllResults(),
                'students'        => (new StudentModel())->countAllResults(),
                'lecturers'       => (new LecturerModel())->countAllResults(),
                'classes'         => (new ClassModel())->where('status', 'active')->countAllResults(),
                'users'           => (new UserModel())->countAllResults(),
                'pending_krs'     => (new KrsModel())->where('status', 'submitted')->countAllResults(),
                'submitted_grades'=> (new GradeModel())->where('status', 'submitted')->countAllResults(),
                'unread_messages' => (new ContactMessageModel())->where('status', 'unread')->countAllResults(),
            ],
        ]);
    }
}
