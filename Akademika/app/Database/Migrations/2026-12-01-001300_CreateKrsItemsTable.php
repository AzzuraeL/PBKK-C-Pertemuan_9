<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKrsItemsTable extends Migration
{
    public function up()
    {
        $options = $this->db->DBDriver === 'MySQLi' ? ['ENGINE' => 'InnoDB', 'DEFAULT CHARSET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_unicode_ci'] : [];
        $this->forge->addField([
            'id'         => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'krs_id'     => ['type' => 'BIGINT', 'unsigned' => true],
            'class_id'   => ['type' => 'BIGINT', 'unsigned' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey(['krs_id', 'class_id']);
        $this->forge->addForeignKey('krs_id', 'krs', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->addForeignKey('class_id', 'classes', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->createTable('krs_items', false, $options);
    }

    public function down()
    {
        $this->forge->dropTable('krs_items', true);
    }
}
