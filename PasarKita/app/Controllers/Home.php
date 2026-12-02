<?php

namespace App\Controllers;

use App\Libraries\ProductImages;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Home extends BaseController
{
    public function index(): string
    {
        $categories = (new CategoryModel())->where('is_active', 1)->orderBy('name', 'ASC')->findAll();
        $products = (new ProductModel())
            ->select('products.*, categories.name AS category_name, categories.slug AS category_slug')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.is_active', 1)
            ->where('categories.is_active', 1)
            ->orderBy('products.id', 'DESC')
            ->findAll(8);

        return view('home', [
            'title'      => 'Beranda',
            'categories' => $categories,
            'products'   => $products,
        ]);
    }

    public function catalog(): string
    {
        $q = trim((string) $this->request->getGet('q'));
        $catSlug = trim((string) $this->request->getGet('category'));
        $sort = trim((string) $this->request->getGet('sort'));

        $categories = (new CategoryModel())->where('is_active', 1)->orderBy('name', 'ASC')->findAll();
        $model = (new ProductModel())
            ->select('products.*, categories.name AS category_name, categories.slug AS category_slug')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.is_active', 1)
            ->where('categories.is_active', 1);

        if ($q !== '') {
            $model->groupStart()->like('products.name', $q)->orLike('products.description', $q)->groupEnd();
        }
        if ($catSlug !== '') {
            $model->where('categories.slug', $catSlug);
        }

        match ($sort) {
            'price_asc'  => $model->orderBy('products.price', 'ASC'),
            'price_desc' => $model->orderBy('products.price', 'DESC'),
            'name'       => $model->orderBy('products.name', 'ASC'),
            default      => $model->orderBy('products.id', 'DESC'),
        };

        $products = $model->paginate(9);

        return view('storefront/catalog', [
            'title'      => 'Katalog Produk',
            'products'   => $products,
            'categories' => $categories,
            'query'      => $q,
            'catSlug'    => $catSlug,
            'sort'       => $sort,
            'pager'      => $model->pager,
        ]);
    }

    public function product(string $slug): string
    {
        $product = (new ProductModel())
            ->select('products.*, categories.name AS category_name, categories.slug AS category_slug')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.slug', $slug)
            ->where('products.is_active', 1)
            ->where('categories.is_active', 1)
            ->first() ?? throw PageNotFoundException::forPageNotFound();

        return view('storefront/product', [
            'title'   => $product['name'],
            'product' => $product,
            'error'   => service('session')->getFlashdata('error'),
        ]);
    }

    public function image(string $slug)
    {
        $product = (new ProductModel())
            ->select('products.image, products.is_active, categories.is_active AS category_active')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.slug', $slug)
            ->first() ?? throw PageNotFoundException::forPageNotFound();

        $user = service('account')->current();
        $isAdmin = ($user['role'] ?? null) === 'admin';
        if (! $isAdmin && ((int) $product['is_active'] !== 1 || (int) $product['category_active'] !== 1)) {
            throw PageNotFoundException::forPageNotFound();
        }

        [$path, $mime] = (new ProductImages())->resolve($product['image']) ?? [FCPATH . 'assets/img/product-placeholder.png', 'image/png'];
        $bytes = @file_get_contents($path);
        if ($bytes === false) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $this->response->setHeader('Content-Type', $mime)->setHeader('X-Content-Type-Options', 'nosniff')->noCache()->setBody($bytes);
    }
}
