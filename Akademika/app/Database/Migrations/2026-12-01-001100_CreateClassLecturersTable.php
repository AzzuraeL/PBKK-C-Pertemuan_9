<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateClassLecturersTable extends Migration
{
    public function up()
    {
        $options = $this->db->DBDriver === 'MySQLi' ? ['ENGINE' => 'InnoDB', 'DEFAULT CHARSET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_unicode_ci'] : [];
        $this->forge->addField([
            'id'             => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'class_id'       => ['type' => 'BIGINT', 'unsigned' => true],
            'lecturer_id'    => ['type' => 'BIGINT', 'unsigned' => true],
            'effective_from' => ['type' => 'DATE'],
            'effective_to'   => ['type' => 'DATE', 'null' => true],
            'status'         => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'active'],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['class_id', 'status']);
        $this->forge->addKey(['lecturer_id', 'status']);
        $this->forge->addForeignKey('class_id', 'classes', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->addForeignKey('lecturer_id', 'lecturers', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->createTable('class_lecturers', false, $options);
    }

    public function down()
    {
        $this->forge->dropTable('class_lecturers', true);
    }
}
