<?php

namespace App\Models;

use CodeIgniter\Model;

class StockMovementModel extends Model
{
    protected $table = 'stock_movements';
    protected $primaryKey = 'id';
    protected $allowedFields = ['product_id', 'order_id', 'movement_type', 'quantity', 'note'];
    protected $useTimestamps = true;

    public function recordChange(int $productId, int $delta, string $note, ?int $orderId = null): void
    {
        $this->insert([
            'product_id'    => $productId,
            'order_id'      => $orderId,
            'movement_type' => $delta >= 0 ? 'in' : 'out',
            'quantity'      => abs($delta),
            'note'          => $note,
        ]);
    }
}
