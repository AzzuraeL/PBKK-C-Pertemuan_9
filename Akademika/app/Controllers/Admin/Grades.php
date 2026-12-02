<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\DbLock;
use App\Models\AcademicPeriodModel;
use App\Models\GradeModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Grades extends BaseController
{
    public function index(): string
    {
        $q = trim((string) $this->request->getGet('q'));
        $status = trim((string) $this->request->getGet('status'));
        $periodId = trim((string) $this->request->getGet('academic_period_id'));

        $model = (new GradeModel())
            ->select('grades.*, students.student_number, students.full_name AS student_name, classes.class_code, courses.course_code, courses.name AS course_name, courses.credit, academic_periods.code AS period_code, academic_periods.name AS period_name')
            ->join('krs_items', 'krs_items.id = grades.krs_item_id')
            ->join('krs', 'krs.id = krs_items.krs_id')
            ->join('students', 'students.id = krs.student_id')
            ->join('classes', 'classes.id = krs_items.class_id')
            ->join('courses', 'courses.id = classes.course_id')
            ->join('academic_periods', 'academic_periods.id = krs.academic_period_id');

        if ($q !== '') {
            $model->groupStart()->like('students.student_number', $q)->orLike('students.full_name', $q)->orLike('courses.name', $q)->groupEnd();
        }
        if (in_array($status, ['draft', 'submitted', 'finalized'], true)) {
            $model->where('grades.status', $status);
        }
        if ($periodId !== '' && ctype_digit($periodId)) {
            $model->where('krs.academic_period_id', (int) $periodId);
        }

        return view('admin/grades/index', [
            'title'        => 'Finalisasi Nilai',
            'activeNav'    => 'grades',
            'sectionLabel' => 'Akademik',
            'records'      => $model->orderBy('academic_periods.code', 'DESC')->orderBy('courses.course_code', 'ASC')->findAll(),
            'periods'      => (new AcademicPeriodModel())->orderBy('code', 'DESC')->findAll(),
            'search'       => $q,
            'status'       => $status,
            'periodId'     => $periodId,
            'success'      => service('session')->getFlashdata('success'),
            'error'        => service('session')->getFlashdata('error'),
        ]);
    }

    public function finalize(int $id)
    {
        $auth = service('session')->get('auth');
        $db = db_connect();
        $db->transBegin();

        $grade = DbLock::forUpdate($db, 'SELECT id, krs_item_id, status FROM grades WHERE id = ?', [$id]);
        if (! is_array($grade)) {
            $db->transRollback();
            throw PageNotFoundException::forPageNotFound();
        }
        if ($grade['status'] !== 'submitted') {
            $db->transRollback();

            return redirect()->to(site_url('admin/grades'), 303)->with('error', 'Hanya nilai berstatus submitted yang dapat difinalisasi.');
        }

        $krsItem = $db->table('krs_items')
            ->select('krs_items.id')
            ->join('krs', 'krs.id = krs_items.krs_id')
            ->where('krs_items.id', (int) $grade['krs_item_id'])
            ->where('krs.status', 'approved')
            ->get()
            ->getRowArray();

        if (! is_array($krsItem)) {
            $db->transRollback();

            return redirect()->to(site_url('admin/grades'), 303)->with('error', 'KRS terkait belum berstatus disetujui.');
        }

        (new GradeModel())->update($id, [
            'status'       => 'finalized',
            'finalized_by' => (int) $auth['user_id'],
            'finalized_at' => date('Y-m-d H:i:s'),
        ]);
        $db->transCommit();

        return redirect()->to(site_url('admin/grades'), 303)->with('success', 'Nilai berhasil difinalisasi.');
    }
}
