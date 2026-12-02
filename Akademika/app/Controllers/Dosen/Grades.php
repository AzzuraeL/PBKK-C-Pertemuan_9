<?php

namespace App\Controllers\Dosen;

use App\Controllers\BaseController;
use App\Libraries\DbLock;
use App\Libraries\GradeScale;
use App\Models\GradeModel;
use App\Models\KrsItemModel;
use App\Models\LecturerModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Grades extends BaseController
{
    public function classes(): string
    {
        return $this->classList('Kelas Diampu', 'classes');
    }

    public function index(): string
    {
        return $this->classList('Input Nilai', 'grades');
    }

    public function showClass(int $classId): string
    {
        $lecturer = $this->currentLecturer();
        $class = $this->findTaughtClass($classId, (int) $lecturer['id']) ?? throw PageNotFoundException::forPageNotFound();

        $items = (new KrsItemModel())
            ->select('krs_items.id AS krs_item_id, students.student_number, students.full_name AS student_name, courses.course_code, courses.name AS course_name, courses.credit, classes.class_code, grades.id AS grade_id, grades.final_grade, grades.numeric_score, grades.status AS grade_status')
            ->join('krs', 'krs.id = krs_items.krs_id')
            ->join('students', 'students.id = krs.student_id')
            ->join('classes', 'classes.id = krs_items.class_id')
            ->join('courses', 'courses.id = classes.course_id')
            ->join('grades', 'grades.krs_item_id = krs_items.id', 'left')
            ->where('krs.status', 'approved')
            ->where('classes.id', $classId)
            ->orderBy('students.student_number', 'ASC')
            ->findAll();

        return view('dosen/grades/class', [
            'title'        => 'Input Nilai Kelas',
            'activeNav'    => 'grades',
            'sectionLabel' => 'Dosen',
            'class'        => $class,
            'items'        => $items,
            'success'      => service('session')->getFlashdata('success'),
            'error'        => service('session')->getFlashdata('error'),
        ]);
    }

    public function save(int $krsItemId)
    {
        $lecturer = $this->currentLecturer();
        $action = trim((string) $this->request->getPost('action'));
        if (! in_array($action, ['draft', 'submit'], true)) {
            return redirect()->to(site_url('dosen/grades'), 303)->with('error', 'Aksi nilai tidak valid.');
        }

        $finalGrade = strtoupper(trim((string) $this->request->getPost('final_grade')));
        $numericRaw = trim((string) $this->request->getPost('numeric_score'));

        if ($numericRaw !== '' && (! is_numeric($numericRaw) || (float) $numericRaw < 0 || (float) $numericRaw > 100)) {
            return redirect()->to(site_url('dosen/grades'), 303)->with('error', 'Nilai angka harus berada antara 0 sampai 100.');
        }
        $numericScore = $numericRaw !== '' ? number_format((float) $numericRaw, 2, '.', '') : null;
        if ($finalGrade === '' && $numericScore !== null) {
            $finalGrade = GradeScale::letterFromNumeric((float) $numericScore) ?? '';
        }
        $finalGrade = $finalGrade !== '' ? $finalGrade : null;

        if ($action === 'submit' && $finalGrade === null && $numericScore === null) {
            return redirect()->to(site_url('dosen/grades'), 303)->with('error', 'Isi nilai huruf atau nilai angka sebelum mengajukan.');
        }

        $auth = service('session')->get('auth');
        $db = db_connect();
        $db->transBegin();

        $item = DbLock::forUpdate(
            $db,
            'SELECT krs_items.id, krs_items.class_id, krs.status AS krs_status FROM krs_items JOIN krs ON krs.id = krs_items.krs_id WHERE krs_items.id = ?',
            [$krsItemId],
        );
        if (! is_array($item) || $item['krs_status'] !== 'approved') {
            $db->transRollback();
            throw PageNotFoundException::forPageNotFound();
        }

        $classId = (int) $item['class_id'];
        if ($this->findTaughtClass($classId, (int) $lecturer['id']) === null) {
            $db->transRollback();
            throw PageNotFoundException::forPageNotFound();
        }

        $grade = DbLock::forUpdate($db, 'SELECT id, status FROM grades WHERE krs_item_id = ?', [$krsItemId]);
        if (is_array($grade) && $grade['status'] !== 'draft') {
            $db->transRollback();

            return redirect()->to(site_url('dosen/grades/classes/' . $classId), 303)->with('error', 'Nilai yang sudah diajukan atau difinalisasi tidak dapat diubah.');
        }

        $now = date('Y-m-d H:i:s');
        $payload = [
            'entered_by'    => (int) $auth['user_id'],
            'final_grade'   => $finalGrade,
            'numeric_score' => $numericScore,
            'status'        => $action === 'submit' ? 'submitted' : 'draft',
            'submitted_at'  => $action === 'submit' ? $now : null,
            'finalized_by'  => null,
            'finalized_at'  => null,
        ];
        $grades = new GradeModel($db);
        if (is_array($grade)) {
            $grades->update((int) $grade['id'], $payload);
        } else {
            $grades->insert($payload + ['krs_item_id' => $krsItemId]);
        }
        $db->transCommit();

        return redirect()->to(site_url('dosen/grades/classes/' . $classId), 303)
            ->with('success', $action === 'submit' ? 'Nilai dikirim ke Admin untuk finalisasi.' : 'Draft nilai tersimpan.');
    }

    private function classList(string $title, string $activeNav): string
    {
        $lecturer = $this->currentLecturer();
        $classes = db_connect()->table('class_lecturers')
            ->select('classes.id, classes.class_code, classes.status AS class_status, courses.course_code, courses.name AS course_name, courses.credit, academic_periods.code AS period_code, academic_periods.name AS period_name')
            ->join('classes', 'classes.id = class_lecturers.class_id')
            ->join('courses', 'courses.id = classes.course_id')
            ->join('academic_periods', 'academic_periods.id = classes.academic_period_id')
            ->where('class_lecturers.lecturer_id', (int) $lecturer['id'])
            ->where('class_lecturers.status', 'active')
            ->distinct()
            ->orderBy('academic_periods.code', 'DESC')
            ->orderBy('courses.course_code', 'ASC')
            ->get()
            ->getResultArray();

        return view('dosen/classes', [
            'title'        => $title,
            'activeNav'    => $activeNav,
            'sectionLabel' => 'Dosen',
            'classes'      => $classes,
            'success'      => service('session')->getFlashdata('success'),
            'error'        => service('session')->getFlashdata('error'),
        ]);
    }

    private function findTaughtClass(int $classId, int $lecturerId): ?array
    {
        return db_connect()->table('class_lecturers')
            ->select('classes.id, classes.class_code, courses.course_code, courses.name AS course_name, courses.credit, academic_periods.code AS period_code, academic_periods.name AS period_name')
            ->join('classes', 'classes.id = class_lecturers.class_id')
            ->join('courses', 'courses.id = classes.course_id')
            ->join('academic_periods', 'academic_periods.id = classes.academic_period_id')
            ->where('classes.id', $classId)
            ->where('class_lecturers.lecturer_id', $lecturerId)
            ->where('class_lecturers.status', 'active')
            ->get()
            ->getRowArray();
    }

    private function currentLecturer(): array
    {
        $auth = service('session')->get('auth');

        return (new LecturerModel())->where('user_id', (int) $auth['user_id'])->where('status', 'active')->first()
            ?? throw PageNotFoundException::forPageNotFound();
    }
}
