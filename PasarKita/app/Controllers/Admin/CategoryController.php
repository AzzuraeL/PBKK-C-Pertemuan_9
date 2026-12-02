<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class CategoryController extends BaseController
{
    public function index(): string
    {
        $categories = (new CategoryModel())->orderBy('name', 'ASC')->findAll();
        $products = new ProductModel();
        foreach ($categories as &$cat) {
            $cat['product_count'] = $products->where('category_id', (int) $cat['id'])->countAllResults();
        }
        unset($cat);

        return view('admin/categories/index', [
            'title'       => 'Manajemen Kategori',
            'activeAdmin' => 'categories',
            'categories'  => $categories,
            'notice'      => session()->getFlashdata('notice'),
            'error'       => session()->getFlashdata('error'),
        ]);
    }

    public function create(): string
    {
        return view('admin/categories/form', [
            'title'       => 'Tambah Kategori',
            'activeAdmin' => 'categories',
            'category'    => null,
            'errors'      => [],
        ]);
    }

    public function store()
    {
        return $this->save(null);
    }

    public function edit(int $id): string
    {
        $cat = (new CategoryModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return view('admin/categories/form', [
            'title'       => 'Edit Kategori',
            'activeAdmin' => 'categories',
            'category'    => $cat,
            'errors'      => [],
        ]);
    }

    public function update(int $id)
    {
        $cat = (new CategoryModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return $this->save($cat);
    }

    public function delete(int $id)
    {
        $model = new CategoryModel();
        $model->find($id) ?? throw PageNotFoundException::forPageNotFound();
        if ((new ProductModel())->where('category_id', $id)->countAllResults() > 0) {
            $model->update($id, ['is_active' => 0]);

            return redirect()->route('admin.categories', [], 303)->with('notice', 'Kategori masih memiliki produk sehingga dinonaktifkan.');
        }

        $model->delete($id);

        return redirect()->route('admin.categories', [], 303)->with('notice', 'Kategori berhasil dihapus.');
    }

    private function save(?array $existing)
    {
        $name = trim((string) $this->request->getPost('name'));
        $slugInput = trim((string) $this->request->getPost('slug'));
        $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $slugInput !== '' ? $slugInput : $name), '-'));
        $data = [
            'name'      => $name,
            'slug'      => $slug,
            'is_active' => $this->request->getPost('is_active') === '1' ? 1 : 0,
        ];

        if (! $this->validateData($data, ['name' => 'required|max_length[100]', 'slug' => 'required|max_length[120]'])) {
            return $this->response->setStatusCode(422)->setBody(view('admin/categories/form', [
                'title'       => $existing ? 'Edit Kategori' : 'Tambah Kategori',
                'activeAdmin' => 'categories',
                'category'    => $existing ? array_merge($existing, $data) : $data,
                'errors'      => $this->validator->getErrors(),
            ]));
        }

        $model = new CategoryModel();
        if ($existing === null) {
            $model->insert($data);
        } else {
            $model->update((int) $existing['id'], $data);
        }

        return redirect()->route('admin.categories', [], 303)->with('notice', $existing ? 'Kategori diperbarui.' : 'Kategori ditambahkan.');
    }
}
