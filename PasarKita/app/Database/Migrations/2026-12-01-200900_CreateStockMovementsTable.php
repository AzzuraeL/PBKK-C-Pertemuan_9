<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateStockMovementsTable extends Migration
{
    public function up()
    {
        $options = $this->db->DBDriver === 'MySQLi' ? ['ENGINE' => 'InnoDB', 'DEFAULT CHARSET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_unicode_ci'] : [];
        $this->forge->addField([
            'id'            => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'product_id'    => ['type' => 'BIGINT', 'unsigned' => true],
            'order_id'      => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'movement_type' => ['type' => 'VARCHAR', 'constraint' => 10],
            'quantity'      => ['type' => 'INT', 'unsigned' => true],
            'note'          => ['type' => 'VARCHAR', 'constraint' => 255],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ])->addPrimaryKey('id')->addKey('product_id')->addKey('order_id')
          ->addForeignKey('product_id', 'products', 'id', 'RESTRICT', 'RESTRICT')
          ->addForeignKey('order_id', 'orders', 'id', 'SET NULL', 'RESTRICT')
          ->createTable('stock_movements', false, $options);
    }

    public function down()
    {
        $this->forge->dropTable('stock_movements', true);
    }
}
