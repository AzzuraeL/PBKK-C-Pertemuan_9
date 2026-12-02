<?php

namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;
use App\Libraries\AcademicAdvisorResolver;
use App\Libraries\DbLock;
use App\Models\AcademicPeriodModel;
use App\Models\ClassModel;
use App\Models\KrsItemModel;
use App\Models\KrsModel;
use App\Models\StudentModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Krs extends BaseController
{
    public function index(): string
    {
        $student = $this->currentStudent();
        $records = (new KrsModel())
            ->select('krs.*, academic_periods.code AS period_code, academic_periods.name AS period_name')
            ->join('academic_periods', 'academic_periods.id = krs.academic_period_id')
            ->where('krs.student_id', (int) $student['id'])
            ->orderBy('academic_periods.code', 'DESC')
            ->findAll();

        return view('mahasiswa/krs/index', [
            'title'        => 'Kartu Rencana Studi (KRS)',
            'activeNav'    => 'krs',
            'sectionLabel' => 'Mahasiswa',
            'student'      => $student,
            'records'      => $records,
            'periods'      => (new AcademicPeriodModel())->orderBy('status', 'ASC')->orderBy('code', 'DESC')->findAll(),
            'success'      => service('session')->getFlashdata('success'),
            'error'        => service('session')->getFlashdata('error'),
        ]);
    }

    public function store()
    {
        $student = $this->currentStudent();
        $periodId = (int) $this->request->getPost('academic_period_id');
        if ($periodId < 1 || (new AcademicPeriodModel())->find($periodId) === null) {
            return redirect()->to(site_url('mahasiswa/krs'), 303)->with('error', 'Periode akademik tidak valid.');
        }

        $model = new KrsModel();
        $existing = $model->where(['student_id' => (int) $student['id'], 'academic_period_id' => $periodId])->first();
        if (is_array($existing)) {
            return redirect()->to(site_url('mahasiswa/krs/' . $existing['id']), 303)->with('error', 'KRS untuk periode tersebut sudah tersedia.');
        }

        $id = $model->insert([
            'student_id'         => (int) $student['id'],
            'academic_period_id' => $periodId,
            'status'             => 'draft',
        ]);

        return redirect()->to(site_url('mahasiswa/krs/' . $id), 303)->with('success', 'Draft KRS berhasil dibuat.');
    }

    public function show(int $id): string
    {
        $student = $this->currentStudent();
        $krs = (new KrsModel())
            ->select('krs.*, academic_periods.code AS period_code, academic_periods.name AS period_name, lecturers.full_name AS advisor_name')
            ->join('academic_periods', 'academic_periods.id = krs.academic_period_id')
            ->join('lecturers', 'lecturers.id = krs.advisor_id', 'left')
            ->where('krs.student_id', (int) $student['id'])
            ->find($id) ?? throw PageNotFoundException::forPageNotFound();

        $items = (new KrsItemModel())
            ->select('krs_items.*, classes.class_code, courses.course_code, courses.name AS course_name, courses.credit')
            ->join('classes', 'classes.id = krs_items.class_id')
            ->join('courses', 'courses.id = classes.course_id')
            ->where('krs_items.krs_id', $id)
            ->orderBy('courses.course_code', 'ASC')
            ->findAll();

        $editable = in_array($krs['status'], ['draft', 'rejected'], true);
        $takenIds = array_map('intval', array_column($items, 'class_id'));
        $classes = [];
        if ($editable) {
            $query = (new ClassModel())
                ->select('classes.id, classes.class_code, courses.course_code, courses.name AS course_name, courses.credit')
                ->join('courses', 'courses.id = classes.course_id')
                ->where('classes.academic_period_id', (int) $krs['academic_period_id'])
                ->where('classes.status', 'active')
                ->where('courses.status', 'active');
            if ($takenIds !== []) {
                $query->whereNotIn('classes.id', $takenIds);
            }
            $classes = $query->orderBy('courses.course_code', 'ASC')->findAll();
        }

        return view('mahasiswa/krs/show', [
            'title'        => 'Detail KRS',
            'activeNav'    => 'krs',
            'sectionLabel' => 'Mahasiswa',
            'student'      => $student,
            'krs'          => $krs,
            'items'        => $items,
            'classes'      => $classes,
            'editable'     => $editable,
            'success'      => service('session')->getFlashdata('success'),
            'error'        => service('session')->getFlashdata('error'),
        ]);
    }

    public function addItem(int $id)
    {
        $student = $this->currentStudent();
        $classId = (int) $this->request->getPost('class_id');
        $db = db_connect();
        $db->transBegin();

        $krs = DbLock::forUpdate($db, 'SELECT id, academic_period_id, status FROM krs WHERE id = ? AND student_id = ?', [$id, (int) $student['id']]);
        if (! is_array($krs) || ! in_array($krs['status'], ['draft', 'rejected'], true)) {
            $db->transRollback();

            return redirect()->to(site_url('mahasiswa/krs/' . $id), 303)->with('error', 'KRS tidak dapat diubah.');
        }

        $class = (new ClassModel())->where('academic_period_id', (int) $krs['academic_period_id'])->where('status', 'active')->find($classId);
        if ($class === null) {
            $db->transRollback();

            return redirect()->to(site_url('mahasiswa/krs/' . $id), 303)->with('error', 'Kelas tidak tersedia pada periode ini.');
        }

        $items = new KrsItemModel($db);
        if ($items->where(['krs_id' => $id, 'class_id' => $classId])->first() === null) {
            $items->insert(['krs_id' => $id, 'class_id' => $classId]);
        }
        $db->transCommit();

        return redirect()->to(site_url('mahasiswa/krs/' . $id), 303)->with('success', 'Kelas ditambahkan ke KRS.');
    }

    public function removeItem(int $id, int $itemId)
    {
        $student = $this->currentStudent();
        $krs = (new KrsModel())->where('student_id', (int) $student['id'])->find($id) ?? throw PageNotFoundException::forPageNotFound();
        if (! in_array($krs['status'], ['draft', 'rejected'], true)) {
            return redirect()->to(site_url('mahasiswa/krs/' . $id), 303)->with('error', 'KRS tidak dapat diubah.');
        }

        (new KrsItemModel())->where(['id' => $itemId, 'krs_id' => $id])->delete();

        return redirect()->to(site_url('mahasiswa/krs/' . $id), 303)->with('success', 'Kelas dihapus dari KRS.');
    }

    public function submit(int $id)
    {
        $student = $this->currentStudent();
        $db = db_connect();
        $db->transBegin();
        $krs = DbLock::forUpdate($db, 'SELECT id, academic_period_id, status FROM krs WHERE id = ? AND student_id = ?', [$id, (int) $student['id']]);
        if (! is_array($krs) || ! in_array($krs['status'], ['draft', 'rejected'], true)) {
            $db->transRollback();

            return redirect()->to(site_url('mahasiswa/krs/' . $id), 303)->with('error', 'KRS tidak dapat diajukan.');
        }

        if ((new KrsItemModel($db))->where('krs_id', $id)->countAllResults() === 0) {
            $db->transRollback();

            return redirect()->to(site_url('mahasiswa/krs/' . $id), 303)->with('error', 'Pilih minimal satu kelas sebelum mengajukan KRS.');
        }

        $advisor = (new AcademicAdvisorResolver())->forStudentAndPeriod((int) $student['id'], (int) $krs['academic_period_id'], date('Y-m-d'));
        if ($advisor === null) {
            $db->transRollback();

            return redirect()->to(site_url('mahasiswa/krs/' . $id), 303)->with('error', 'Dosen wali aktif belum ditetapkan oleh Admin.');
        }

        (new KrsModel($db))->update($id, [
            'status'           => 'submitted',
            'submitted_at'     => date('Y-m-d H:i:s'),
            'advisor_id'       => (int) $advisor['lecturer_id'],
            'reviewed_at'      => null,
            'reviewed_by'      => null,
            'rejection_reason' => null,
        ]);
        $db->transCommit();

        return redirect()->to(site_url('mahasiswa/krs/' . $id), 303)->with('success', 'KRS berhasil diajukan ke Dosen Wali.');
    }

    private function currentStudent(): array
    {
        $auth = service('session')->get('auth');

        return (new StudentModel())->where('user_id', (int) $auth['user_id'])->where('status', 'active')->first()
            ?? throw PageNotFoundException::forPageNotFound();
    }
}
