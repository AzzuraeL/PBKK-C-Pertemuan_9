<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOrdersTable extends Migration
{
    public function up()
    {
        $options = $this->db->DBDriver === 'MySQLi' ? ['ENGINE' => 'InnoDB', 'DEFAULT CHARSET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_unicode_ci'] : [];
        $this->forge->addField([
            'id'               => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'          => ['type' => 'BIGINT', 'unsigned' => true],
            'order_number'     => ['type' => 'VARCHAR', 'constraint' => 40],
            'subtotal'         => ['type' => 'DECIMAL', 'constraint' => '14,2'],
            'shipping_cost'    => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => '0.00'],
            'total_amount'     => ['type' => 'DECIMAL', 'constraint' => '14,2'],
            'status'           => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'pending'],
            'shipping_name'    => ['type' => 'VARCHAR', 'constraint' => 120],
            'shipping_phone'   => ['type' => 'VARCHAR', 'constraint' => 30],
            'shipping_address' => ['type' => 'TEXT'],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ])->addPrimaryKey('id')->addUniqueKey('order_number')->addKey('user_id')->addKey('status')
          ->addForeignKey('user_id', 'users', 'id', 'RESTRICT', 'RESTRICT')
          ->createTable('orders', false, $options);
    }

    public function down()
    {
        $this->forge->dropTable('orders', true);
    }
}
