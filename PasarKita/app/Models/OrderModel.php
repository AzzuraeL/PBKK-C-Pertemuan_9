<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'order_number', 'subtotal', 'shipping_cost', 'total_amount', 'status', 'shipping_name', 'shipping_phone', 'shipping_address'];
    protected $useTimestamps = true;

    public static function requireValidNumber(string $number): void
    {
        if (preg_match('/\APK-[A-F0-9]{12,32}\z/', $number) !== 1) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
    }
}
