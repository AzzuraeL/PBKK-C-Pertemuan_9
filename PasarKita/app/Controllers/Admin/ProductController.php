<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\ProductImages;
use App\Libraries\Rupiah;
use App\Models\CategoryModel;
use App\Models\OrderItemModel;
use App\Models\ProductModel;
use App\Models\StockMovementModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use DomainException;

class ProductController extends BaseController
{
    public function index(): string
    {
        $q = trim((string) $this->request->getGet('q'));
        $catId = trim((string) $this->request->getGet('category_id'));

        $model = (new ProductModel())
            ->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id = products.category_id');
        if ($q !== '') {
            $model->groupStart()->like('products.name', $q)->orLike('products.slug', $q)->groupEnd();
        }
        if ($catId !== '' && ctype_digit($catId)) {
            $model->where('products.category_id', (int) $catId);
        }

        return view('admin/products/index', [
            'title'       => 'Manajemen Produk',
            'activeAdmin' => 'products',
            'products'    => $model->orderBy('products.id', 'DESC')->findAll(),
            'categories'  => (new CategoryModel())->orderBy('name', 'ASC')->findAll(),
            'search'      => $q,
            'categoryId'  => $catId,
            'notice'      => session()->getFlashdata('notice'),
            'error'       => session()->getFlashdata('error'),
        ]);
    }

    public function create(): string
    {
        return view('admin/products/form', [
            'title'       => 'Tambah Produk',
            'activeAdmin' => 'products',
            'product'     => null,
            'categories'  => (new CategoryModel())->where('is_active', 1)->orderBy('name', 'ASC')->findAll(),
            'errors'      => [],
        ]);
    }

    public function store()
    {
        return $this->save(null);
    }

    public function edit(int $id): string
    {
        $product = (new ProductModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return view('admin/products/form', [
            'title'       => 'Edit Produk',
            'activeAdmin' => 'products',
            'product'     => $product,
            'categories'  => (new CategoryModel())->orderBy('name', 'ASC')->findAll(),
            'errors'      => [],
        ]);
    }

    public function update(int $id)
    {
        $product = (new ProductModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return $this->save($product);
    }

    public function delete(int $id)
    {
        $products = new ProductModel();
        $product = $products->find($id) ?? throw PageNotFoundException::forPageNotFound();

        $hasHistory = (new OrderItemModel())->where('product_id', $id)->countAllResults() > 0
            || (new StockMovementModel())->where('product_id', $id)->countAllResults() > 0;
        if ($hasHistory) {
            $products->update($id, ['is_active' => 0]);

            return redirect()->route('admin.products', [], 303)->with('notice', 'Produk memiliki riwayat transaksi/stok sehingga dinonaktifkan dari katalog.');
        }

        $products->delete($id);
        (new ProductImages())->remove($product['image']);

        return redirect()->route('admin.products', [], 303)->with('notice', 'Produk berhasil dihapus.');
    }

    private function save(?array $existing)
    {
        $name = trim((string) $this->request->getPost('name'));
        $slugInput = trim((string) $this->request->getPost('slug'));
        $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $slugInput !== '' ? $slugInput : $name), '-'));

        $data = [
            'category_id' => trim((string) $this->request->getPost('category_id')),
            'name'        => $name,
            'slug'        => $slug,
            'description' => trim((string) $this->request->getPost('description')),
            'price'       => trim((string) $this->request->getPost('price')),
            'stock'       => trim((string) $this->request->getPost('stock')),
            'is_active'   => $this->request->getPost('is_active') === '1' ? 1 : 0,
        ];

        $categories = (new CategoryModel())->orderBy('name', 'ASC')->findAll();
        if (! $this->validateData($data, [
            'category_id' => 'required|is_natural_no_zero',
            'name'        => 'required|max_length[150]',
            'slug'        => 'required|max_length[160]',
            'description' => 'required|max_length[5000]',
            'price'       => 'required|numeric|greater_than[0]',
            'stock'       => 'required|integer|greater_than_equal_to[0]',
        ])) {
            return $this->response->setStatusCode(422)->setBody(view('admin/products/form', [
                'title'       => $existing ? 'Edit Produk' : 'Tambah Produk',
                'activeAdmin' => 'products',
                'product'     => $existing ? array_merge($existing, $data) : $data,
                'categories'  => $categories,
                'errors'      => $this->validator->getErrors(),
            ]));
        }

        $model = new ProductModel();
        $dup = $model->where('slug', $data['slug']);
        if ($existing !== null) {
            $dup->where('id !=', (int) $existing['id']);
        }
        if ($dup->first() !== null) {
            return $this->response->setStatusCode(422)->setBody(view('admin/products/form', [
                'title'       => $existing ? 'Edit Produk' : 'Tambah Produk',
                'activeAdmin' => 'products',
                'product'     => $existing ? array_merge($existing, $data) : $data,
                'categories'  => $categories,
                'errors'      => ['slug' => 'Slug produk sudah digunakan.'],
            ]));
        }

        $images = new ProductImages();
        $newImage = null;
        try {
            $newImage = $images->store($this->request->getFile('image'));
        } catch (DomainException $e) {
            return $this->response->setStatusCode(422)->setBody(view('admin/products/form', [
                'title'       => $existing ? 'Edit Produk' : 'Tambah Produk',
                'activeAdmin' => 'products',
                'product'     => $existing ? array_merge($existing, $data) : $data,
                'categories'  => $categories,
                'errors'      => ['image' => $e->getMessage()],
            ]));
        }

        $payload = [
            'category_id' => (int) $data['category_id'],
            'name'        => $data['name'],
            'slug'        => $data['slug'],
            'description' => $data['description'],
            'price'       => Rupiah::decimal(Rupiah::minor($data['price'])),
            'stock'       => (int) $data['stock'],
            'is_active'   => $data['is_active'],
        ];
        if ($newImage !== null) {
            $payload['image'] = $newImage;
        }

        $movements = new StockMovementModel();
        if ($existing === null) {
            $newId = (int) $model->insert($payload);
            if ($payload['stock'] > 0) {
                $movements->recordChange($newId, $payload['stock'], 'Stok awal produk baru');
            }
        } else {
            $delta = $payload['stock'] - (int) $existing['stock'];
            $model->update((int) $existing['id'], $payload);
            if ($delta !== 0) {
                $movements->recordChange((int) $existing['id'], $delta, 'Perubahan stok melalui edit produk');
            }
            if ($newImage !== null && ! empty($existing['image'])) {
                $images->remove($existing['image']);
            }
        }

        return redirect()->route('admin.products', [], 303)->with('notice', $existing ? 'Produk berhasil diperbarui.' : 'Produk berhasil ditambahkan.');
    }
}
