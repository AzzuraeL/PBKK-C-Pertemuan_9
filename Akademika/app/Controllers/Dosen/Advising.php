<?php

namespace App\Controllers\Dosen;

use App\Controllers\BaseController;
use App\Libraries\AcademicAdvisorResolver;
use App\Libraries\DbLock;
use App\Models\KrsItemModel;
use App\Models\KrsModel;
use App\Models\LecturerModel;
use CodeIgniter\Database\RawSql;
use CodeIgniter\Exceptions\PageNotFoundException;

class Advising extends BaseController
{
    public function advisees(): string
    {
        $lecturer = $this->currentLecturer();
        $today = date('Y-m-d');
        $records = db_connect()->table('academic_advisors')
            ->select('academic_advisors.*, students.student_number, students.full_name AS student_name, academic_periods.code AS period_code, academic_periods.name AS period_name')
            ->join('students', 'students.id = academic_advisors.student_id')
            ->join('academic_periods', 'academic_periods.id = academic_advisors.academic_period_id', 'left')
            ->where('academic_advisors.lecturer_id', (int) $lecturer['id'])
            ->where('academic_advisors.status', 'active')
            ->where('academic_advisors.effective_from <=', $today)
            ->groupStart()->where('academic_advisors.effective_to', null)->orWhere('academic_advisors.effective_to >=', $today)->groupEnd()
            ->orderBy('students.student_number', 'ASC')
            ->get()
            ->getResultArray();

        return view('dosen/advisees', [
            'title'        => 'Mahasiswa Bimbingan',
            'activeNav'    => 'advisees',
            'sectionLabel' => 'Dosen',
            'records'      => $records,
        ]);
    }

    public function pendingKrs(): string
    {
        $lecturer = $this->currentLecturer();
        $today = date('Y-m-d');
        $records = (new KrsModel())
            ->select('krs.*, students.student_number, students.full_name AS student_name, academic_periods.code AS period_code, academic_periods.name AS period_name')
            ->join('students', 'students.id = krs.student_id')
            ->join('academic_periods', 'academic_periods.id = krs.academic_period_id')
            ->join('academic_advisors', 'academic_advisors.student_id = krs.student_id')
            ->where('krs.status', 'submitted')
            ->where('academic_advisors.lecturer_id', (int) $lecturer['id'])
            ->where('academic_advisors.status', 'active')
            ->where('academic_advisors.effective_from <=', $today)
            ->groupStart()->where('academic_advisors.effective_to', null)->orWhere('academic_advisors.effective_to >=', $today)->groupEnd()
            ->groupStart()->where('academic_advisors.academic_period_id', null)->orWhere(new RawSql('academic_advisors.academic_period_id = krs.academic_period_id'))->groupEnd()
            ->distinct()
            ->orderBy('krs.submitted_at', 'ASC')
            ->findAll();

        return view('dosen/krs/index', [
            'title'        => 'Persetujuan KRS',
            'activeNav'    => 'krs',
            'sectionLabel' => 'Dosen',
            'records'      => $records,
            'success'      => service('session')->getFlashdata('success'),
            'error'        => service('session')->getFlashdata('error'),
        ]);
    }

    public function showKrs(int $id): string
    {
        $lecturer = $this->currentLecturer();
        $krs = (new KrsModel())
            ->select('krs.*, students.student_number, students.full_name AS student_name, academic_periods.code AS period_code, academic_periods.name AS period_name')
            ->join('students', 'students.id = krs.student_id')
            ->join('academic_periods', 'academic_periods.id = krs.academic_period_id')
            ->find($id) ?? throw PageNotFoundException::forPageNotFound();

        $advisor = (new AcademicAdvisorResolver())->forStudentAndPeriod((int) $krs['student_id'], (int) $krs['academic_period_id'], date('Y-m-d'));
        if (! is_array($advisor) || (int) $advisor['lecturer_id'] !== (int) $lecturer['id']) {
            throw PageNotFoundException::forPageNotFound();
        }

        $items = (new KrsItemModel())
            ->select('krs_items.*, classes.class_code, courses.course_code, courses.name AS course_name, courses.credit')
            ->join('classes', 'classes.id = krs_items.class_id')
            ->join('courses', 'courses.id = classes.course_id')
            ->where('krs_items.krs_id', $id)
            ->findAll();

        return view('dosen/krs/show', [
            'title'        => 'Review KRS',
            'activeNav'    => 'krs',
            'sectionLabel' => 'Dosen',
            'krs'          => $krs,
            'items'        => $items,
            'success'      => service('session')->getFlashdata('success'),
            'error'        => service('session')->getFlashdata('error'),
        ]);
    }

    public function review(int $id)
    {
        $lecturer = $this->currentLecturer();
        $decision = trim((string) $this->request->getPost('decision'));
        $reason = trim((string) $this->request->getPost('rejection_reason'));
        if (! in_array($decision, ['approved', 'rejected'], true)) {
            return redirect()->to(site_url('dosen/krs/' . $id), 303)->with('error', 'Keputusan review tidak valid.');
        }
        if ($decision === 'rejected' && $reason === '') {
            return redirect()->to(site_url('dosen/krs/' . $id), 303)->with('error', 'Alasan penolakan wajib diisi.');
        }

        $auth = service('session')->get('auth');
        $db = db_connect();
        $db->transBegin();
        $krs = DbLock::forUpdate($db, 'SELECT id, student_id, academic_period_id, status FROM krs WHERE id = ?', [$id]);
        if (! is_array($krs) || $krs['status'] !== 'submitted') {
            $db->transRollback();

            return redirect()->to(site_url('dosen/krs'), 303)->with('error', 'KRS tidak dalam status siap ditinjau.');
        }

        $advisor = (new AcademicAdvisorResolver())->forStudentAndPeriod((int) $krs['student_id'], (int) $krs['academic_period_id'], date('Y-m-d'));
        if (! is_array($advisor) || (int) $advisor['lecturer_id'] !== (int) $lecturer['id']) {
            $db->transRollback();
            throw PageNotFoundException::forPageNotFound();
        }

        (new KrsModel())->update($id, [
            'status'           => $decision,
            'advisor_id'       => (int) $lecturer['id'],
            'reviewed_at'      => date('Y-m-d H:i:s'),
            'reviewed_by'      => (int) $auth['user_id'],
            'rejection_reason' => $decision === 'rejected' ? $reason : null,
        ]);
        $db->transCommit();

        return redirect()->to(site_url('dosen/krs'), 303)->with('success', $decision === 'approved' ? 'KRS mahasiswa disetujui.' : 'KRS mahasiswa ditolak untuk revisi.');
    }

    private function currentLecturer(): array
    {
        $auth = service('session')->get('auth');

        return (new LecturerModel())->where('user_id', (int) $auth['user_id'])->where('status', 'active')->first()
            ?? throw PageNotFoundException::forPageNotFound();
    }
}
