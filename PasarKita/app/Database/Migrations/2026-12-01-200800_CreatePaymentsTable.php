<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePaymentsTable extends Migration
{
    public function up()
    {
        $options = $this->db->DBDriver === 'MySQLi' ? ['ENGINE' => 'InnoDB', 'DEFAULT CHARSET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_unicode_ci'] : [];
        $this->forge->addField([
            'id'         => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'order_id'   => ['type' => 'BIGINT', 'unsigned' => true],
            'method'     => ['type' => 'VARCHAR', 'constraint' => 30],
            'amount'     => ['type' => 'DECIMAL', 'constraint' => '14,2'],
            'status'     => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'pending'],
            'paid_at'    => ['type' => 'DATETIME', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ])->addPrimaryKey('id')->addKey('order_id')
          ->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'RESTRICT')
          ->createTable('payments', false, $options);
    }

    public function down()
    {
        $this->forge->dropTable('payments', true);
    }
}
