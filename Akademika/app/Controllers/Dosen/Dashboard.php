<?php

namespace App\Controllers\Dosen;

use App\Controllers\BaseController;
use App\Models\KrsModel;
use App\Models\LecturerModel;
use CodeIgniter\Database\RawSql;
use CodeIgniter\Exceptions\PageNotFoundException;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $auth = service('session')->get('auth');
        $lecturer = (new LecturerModel())->where('user_id', (int) $auth['user_id'])->first() ?? throw PageNotFoundException::forPageNotFound();
        $today = date('Y-m-d');

        $adviseeCount = db_connect()->table('academic_advisors')
            ->where('lecturer_id', (int) $lecturer['id'])
            ->where('status', 'active')
            ->where('effective_from <=', $today)
            ->groupStart()->where('effective_to', null)->orWhere('effective_to >=', $today)->groupEnd()
            ->countAllResults();

        $pendingKrsCount = (new KrsModel())
            ->join('academic_advisors', 'academic_advisors.student_id = krs.student_id')
            ->where('krs.status', 'submitted')
            ->where('academic_advisors.lecturer_id', (int) $lecturer['id'])
            ->where('academic_advisors.status', 'active')
            ->where('academic_advisors.effective_from <=', $today)
            ->groupStart()->where('academic_advisors.effective_to', null)->orWhere('academic_advisors.effective_to >=', $today)->groupEnd()
            ->groupStart()->where('academic_advisors.academic_period_id', null)->orWhere(new RawSql('academic_advisors.academic_period_id = krs.academic_period_id'))->groupEnd()
            ->countAllResults();

        $taughtCount = db_connect()->table('class_lecturers')
            ->where('lecturer_id', (int) $lecturer['id'])
            ->where('status', 'active')
            ->countAllResults();

        return view('dosen/dashboard', [
            'title'           => 'Dashboard Dosen',
            'activeNav'       => 'dashboard',
            'sectionLabel'    => 'Dosen',
            'lecturer'        => $lecturer,
            'adviseeCount'    => $adviseeCount,
            'pendingKrsCount' => $pendingKrsCount,
            'taughtCount'     => $taughtCount,
        ]);
    }
}
