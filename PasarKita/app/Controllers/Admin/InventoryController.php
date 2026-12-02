<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\InventoryAdjustments;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\StockMovementModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use DomainException;

class InventoryController extends BaseController
{
    public const LOW_STOCK = 5;

    public function index(): string
    {
        $catId = trim((string) $this->request->getGet('category_id'));
        $condition = trim((string) $this->request->getGet('condition'));

        $model = (new ProductModel())
            ->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id = products.category_id');
        if ($catId !== '' && ctype_digit($catId)) {
            $model->where('products.category_id', (int) $catId);
        }
        match ($condition) {
            'out' => $model->where('products.stock', 0),
            'low' => $model->where('products.stock >', 0)->where('products.stock <=', self::LOW_STOCK),
            'ok'  => $model->where('products.stock >', self::LOW_STOCK),
            default => null,
        };

        return view('admin/inventory/index', [
            'title'       => 'Inventaris Stok',
            'activeAdmin' => 'inventory',
            'products'    => $model->orderBy('products.stock', 'ASC')->findAll(),
            'categories'  => (new CategoryModel())->orderBy('name', 'ASC')->findAll(),
            'categoryId'  => $catId,
            'condition'   => $condition,
            'lowStock'    => self::LOW_STOCK,
            'notice'      => session()->getFlashdata('notice'),
            'error'       => session()->getFlashdata('error'),
        ]);
    }

    public function adjust(int $id): string
    {
        $product = (new ProductModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return view('admin/inventory/adjust', [
            'title'       => 'Sesuaikan Stok',
            'activeAdmin' => 'inventory',
            'product'     => $product,
            'error'       => session()->getFlashdata('error'),
        ]);
    }

    public function submit(int $id)
    {
        $delta = (int) $this->request->getPost('delta');
        $note = trim((string) $this->request->getPost('note'));
        if ($note === '') {
            return redirect()->route('admin.inventory.adjust', [$id], 303)->with('error', 'Alasan penyesuaian stok wajib diisi.');
        }

        try {
            (new InventoryAdjustments(db_connect()))->adjust($id, $delta, $note);
        } catch (DomainException $e) {
            return redirect()->route('admin.inventory.adjust', [$id], 303)->with('error', $e->getMessage());
        }

        return redirect()->route('admin.inventory', [], 303)->with('notice', 'Stok berhasil disesuaikan dan dicatat di riwayat.');
    }

    public function history(): string
    {
        $productId = trim((string) $this->request->getGet('product_id'));
        $type = trim((string) $this->request->getGet('type'));

        $model = (new StockMovementModel())
            ->select('stock_movements.*, products.name AS product_name, orders.order_number')
            ->join('products', 'products.id = stock_movements.product_id')
            ->join('orders', 'orders.id = stock_movements.order_id', 'left');

        if ($productId !== '' && ctype_digit($productId)) {
            $model->where('stock_movements.product_id', (int) $productId);
        }
        if (in_array($type, ['in', 'out'], true)) {
            $model->where('stock_movements.movement_type', $type);
        }

        return view('admin/inventory/history', [
            'title'       => 'Riwayat Pergerakan Stok',
            'activeAdmin' => 'inventory',
            'movements'   => $model->orderBy('stock_movements.id', 'DESC')->findAll(100),
            'products'    => (new ProductModel())->orderBy('name', 'ASC')->findAll(),
            'productId'   => $productId,
            'type'        => $type,
        ]);
    }
}
