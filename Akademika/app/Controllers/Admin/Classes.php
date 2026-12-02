<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AcademicPeriodModel;
use App\Models\ClassModel;
use App\Models\CourseModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Classes extends BaseController
{
    public function index(): string
    {
        $records = (new ClassModel())
            ->select('classes.*, courses.course_code, courses.name AS course_name, courses.credit, academic_periods.code AS period_code, academic_periods.name AS period_name')
            ->join('courses', 'courses.id = classes.course_id')
            ->join('academic_periods', 'academic_periods.id = classes.academic_period_id')
            ->orderBy('academic_periods.code', 'DESC')
            ->orderBy('courses.course_code', 'ASC')
            ->findAll();

        return view('admin/classes/index', [
            'title'        => 'Data Kelas',
            'activeNav'    => 'classes',
            'sectionLabel' => 'Akademik',
            'records'      => $records,
            'success'      => service('session')->getFlashdata('success'),
            'error'        => service('session')->getFlashdata('error'),
        ]);
    }

    public function createForm(): string
    {
        return view('admin/classes/form', [
            'title'        => 'Tambah Kelas',
            'activeNav'    => 'classes',
            'sectionLabel' => 'Akademik',
            'record'       => null,
            'courses'      => (new CourseModel())->where('status', 'active')->orderBy('course_code', 'ASC')->findAll(),
            'periods'      => (new AcademicPeriodModel())->orderBy('code', 'DESC')->findAll(),
            'errors'       => [],
        ]);
    }

    public function store()
    {
        return $this->save(null);
    }

    public function show(int $id): string
    {
        $record = (new ClassModel())
            ->select('classes.*, courses.course_code, courses.name AS course_name, courses.credit, academic_periods.code AS period_code, academic_periods.name AS period_name')
            ->join('courses', 'courses.id = classes.course_id')
            ->join('academic_periods', 'academic_periods.id = classes.academic_period_id')
            ->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return view('admin/classes/show', [
            'title'        => 'Detail Kelas',
            'activeNav'    => 'classes',
            'sectionLabel' => 'Akademik',
            'record'       => $record,
        ]);
    }

    public function edit(int $id): string
    {
        $record = (new ClassModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return view('admin/classes/form', [
            'title'        => 'Edit Kelas',
            'activeNav'    => 'classes',
            'sectionLabel' => 'Akademik',
            'record'       => $record,
            'courses'      => (new CourseModel())->orderBy('course_code', 'ASC')->findAll(),
            'periods'      => (new AcademicPeriodModel())->orderBy('code', 'DESC')->findAll(),
            'errors'       => [],
        ]);
    }

    public function update(int $id)
    {
        $record = (new ClassModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return $this->save($record);
    }

    public function setStatus(int $id)
    {
        $model = new ClassModel();
        $record = $model->find($id) ?? throw PageNotFoundException::forPageNotFound();
        $model->update($id, ['status' => $record['status'] === 'active' ? 'inactive' : 'active']);

        return redirect()->to(site_url('admin/classes'), 303)->with('success', 'Status kelas diperbarui.');
    }

    private function save(?array $record)
    {
        $data = [
            'course_id'          => trim((string) $this->request->getPost('course_id')),
            'academic_period_id' => trim((string) $this->request->getPost('academic_period_id')),
            'class_code'         => strtoupper(trim((string) $this->request->getPost('class_code'))),
            'capacity'           => trim((string) $this->request->getPost('capacity')),
            'status'             => in_array($this->request->getPost('status'), ['active', 'inactive'], true) ? $this->request->getPost('status') : 'active',
        ];

        $courses = (new CourseModel())->orderBy('course_code', 'ASC')->findAll();
        $periods = (new AcademicPeriodModel())->orderBy('code', 'DESC')->findAll();
        if (! $this->validateData($data, [
            'course_id'          => 'required|is_natural_no_zero',
            'academic_period_id' => 'required|is_natural_no_zero',
            'class_code'         => 'required|max_length[20]',
            'capacity'           => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[500]',
        ])) {
            return $this->response->setStatusCode(422)->setBody(view('admin/classes/form', [
                'title'        => $record ? 'Edit Kelas' : 'Tambah Kelas',
                'activeNav'    => 'classes',
                'sectionLabel' => 'Akademik',
                'record'       => $record ? array_merge($record, $data) : $data,
                'courses'      => $courses,
                'periods'      => $periods,
                'errors'       => $this->validator->getErrors(),
            ]));
        }

        $model = new ClassModel();
        $dup = $model->where([
            'course_id'          => (int) $data['course_id'],
            'academic_period_id' => (int) $data['academic_period_id'],
            'class_code'         => $data['class_code'],
        ]);
        if ($record !== null) {
            $dup->where('id !=', (int) $record['id']);
        }
        if ($dup->first() !== null) {
            return $this->response->setStatusCode(422)->setBody(view('admin/classes/form', [
                'title'        => $record ? 'Edit Kelas' : 'Tambah Kelas',
                'activeNav'    => 'classes',
                'sectionLabel' => 'Akademik',
                'record'       => $record ? array_merge($record, $data) : $data,
                'courses'      => $courses,
                'periods'      => $periods,
                'errors'       => ['class_code' => 'Kombinasi periode, mata kuliah, dan kode kelas sudah ada.'],
            ]));
        }

        if ($record === null) {
            $model->insert($data);
        } else {
            $model->update((int) $record['id'], $data);
        }

        return redirect()->to(site_url('admin/classes'), 303)->with('success', 'Data kelas berhasil disimpan.');
    }
}
