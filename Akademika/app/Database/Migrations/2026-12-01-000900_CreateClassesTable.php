<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateClassesTable extends Migration
{
    public function up()
    {
        $options = $this->db->DBDriver === 'MySQLi' ? ['ENGINE' => 'InnoDB', 'DEFAULT CHARSET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_unicode_ci'] : [];
        $this->forge->addField([
            'id'                 => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'course_id'          => ['type' => 'BIGINT', 'unsigned' => true],
            'academic_period_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'class_code'         => ['type' => 'VARCHAR', 'constraint' => 20],
            'capacity'           => ['type' => 'SMALLINT', 'unsigned' => true, 'default' => 30],
            'status'             => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'active'],
            'created_at'         => ['type' => 'DATETIME', 'null' => true],
            'updated_at'         => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey(['academic_period_id', 'course_id', 'class_code']);
        $this->forge->addForeignKey('course_id', 'courses', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->addForeignKey('academic_period_id', 'academic_periods', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->createTable('classes', false, $options);
    }

    public function down()
    {
        $this->forge->dropTable('classes', true);
    }
}
