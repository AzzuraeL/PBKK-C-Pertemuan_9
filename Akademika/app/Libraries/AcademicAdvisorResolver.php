<?php

namespace App\Libraries;

use App\Models\AcademicAdvisorModel;

class AcademicAdvisorResolver
{
    public function forStudentAndPeriod(int $studentId, int $periodId, string $date): ?array
    {
        $assignments = (new AcademicAdvisorModel())
            ->select([
                'academic_advisors.id',
                'academic_advisors.lecturer_id',
                'academic_advisors.academic_period_id',
                'academic_advisors.effective_from',
                'academic_advisors.effective_to',
            ])
            ->join('lecturers', 'lecturers.id = academic_advisors.lecturer_id')
            ->join('users', 'users.id = lecturers.user_id')
            ->join('roles', 'roles.id = users.role_id')
            ->where('academic_advisors.student_id', $studentId)
            ->where('academic_advisors.status', 'active')
            ->where('academic_advisors.effective_from <=', $date)
            ->groupStart()
                ->where('academic_advisors.effective_to', null)
                ->orWhere('academic_advisors.effective_to >=', $date)
            ->groupEnd()
            ->groupStart()
                ->where('academic_advisors.academic_period_id', null)
                ->orWhere('academic_advisors.academic_period_id', $periodId)
            ->groupEnd()
            ->where('lecturers.status', 'active')
            ->where('users.status', 'active')
            ->where('roles.name', 'dosen')
            ->findAll();

        return count($assignments) === 1 ? $assignments[0] : null;
    }
}
