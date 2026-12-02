<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderItemModel extends Model
{
    protected $table = 'order_items';
    protected $primaryKey = 'id';
    protected $allowedFields = ['order_id', 'product_id', 'product_name', 'unit_price', 'quantity', 'subtotal'];
    protected $useTimestamps = true;
}
