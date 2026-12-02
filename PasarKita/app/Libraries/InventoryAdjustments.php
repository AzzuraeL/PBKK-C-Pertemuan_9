<?php

declare(strict_types=1);

namespace App\Libraries;

use App\Models\ProductModel;
use App\Models\StockMovementModel;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Exceptions\PageNotFoundException;
use DomainException;

final class InventoryAdjustments
{
    private readonly StoreTransaction $transaction;

    public function __construct(private readonly BaseConnection $db)
    {
        $this->transaction = new StoreTransaction($db);
    }

    public function adjust(int $productId, int $delta, string $note): void
    {
        if ($delta === 0) {
            throw new DomainException('Perubahan stok tidak boleh 0.');
        }

        $this->transaction->run(function () use ($productId, $delta, $note): void {
            $product = $this->transaction->lockRow($this->db->table('products')->select('id, stock')->where('id', $productId))
                ?? throw PageNotFoundException::forPageNotFound();
            $nextStock = (int) $product['stock'] + $delta;
            if ($nextStock < 0) {
                throw new DomainException('Stok akhir tidak boleh kurang dari 0.');
            }
            (new ProductModel($this->db))->update($productId, ['stock' => $nextStock]);
            (new StockMovementModel($this->db))->recordChange($productId, $delta, $note);
        });
    }
}
