<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAcademicAdvisorsTable extends Migration
{
    public function up()
    {
        $options = $this->db->DBDriver === 'MySQLi' ? ['ENGINE' => 'InnoDB', 'DEFAULT CHARSET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_unicode_ci'] : [];
        $this->forge->addField([
            'id'                 => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'student_id'         => ['type' => 'BIGINT', 'unsigned' => true],
            'lecturer_id'        => ['type' => 'BIGINT', 'unsigned' => true],
            'academic_period_id' => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'effective_from'     => ['type' => 'DATE'],
            'effective_to'       => ['type' => 'DATE', 'null' => true],
            'status'             => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'active'],
            'created_at'         => ['type' => 'DATETIME', 'null' => true],
            'updated_at'         => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['student_id', 'status']);
        $this->forge->addKey(['lecturer_id', 'status']);
        $this->forge->addForeignKey('student_id', 'students', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->addForeignKey('lecturer_id', 'lecturers', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->addForeignKey('academic_period_id', 'academic_periods', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->createTable('academic_advisors', false, $options);
    }

    public function down()
    {
        $this->forge->dropTable('academic_advisors', true);
    }
}
