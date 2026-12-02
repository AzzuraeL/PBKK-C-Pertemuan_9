<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOrderItemsTable extends Migration
{
    public function up()
    {
        $options = $this->db->DBDriver === 'MySQLi' ? ['ENGINE' => 'InnoDB', 'DEFAULT CHARSET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_unicode_ci'] : [];
        $this->forge->addField([
            'id'           => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'order_id'     => ['type' => 'BIGINT', 'unsigned' => true],
            'product_id'   => ['type' => 'BIGINT', 'unsigned' => true],
            'product_name' => ['type' => 'VARCHAR', 'constraint' => 150],
            'unit_price'   => ['type' => 'DECIMAL', 'constraint' => '14,2'],
            'quantity'     => ['type' => 'INT', 'unsigned' => true],
            'subtotal'     => ['type' => 'DECIMAL', 'constraint' => '14,2'],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ])->addPrimaryKey('id')->addKey('order_id')
          ->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'RESTRICT')
          ->addForeignKey('product_id', 'products', 'id', 'RESTRICT', 'RESTRICT')
          ->createTable('order_items', false, $options);
    }

    public function down()
    {
        $this->forge->dropTable('order_items', true);
    }
}
