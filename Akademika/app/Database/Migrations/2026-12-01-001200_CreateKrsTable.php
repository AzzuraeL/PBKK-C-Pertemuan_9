<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKrsTable extends Migration
{
    public function up()
    {
        $options = $this->db->DBDriver === 'MySQLi' ? ['ENGINE' => 'InnoDB', 'DEFAULT CHARSET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_unicode_ci'] : [];
        $this->forge->addField([
            'id'                 => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'student_id'         => ['type' => 'BIGINT', 'unsigned' => true],
            'academic_period_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'status'             => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'draft'],
            'submitted_at'       => ['type' => 'DATETIME', 'null' => true],
            'advisor_id'         => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'reviewed_at'        => ['type' => 'DATETIME', 'null' => true],
            'reviewed_by'        => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'rejection_reason'   => ['type' => 'TEXT', 'null' => true],
            'created_at'         => ['type' => 'DATETIME', 'null' => true],
            'updated_at'         => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey(['student_id', 'academic_period_id']);
        $this->forge->addKey('status');
        $this->forge->addForeignKey('student_id', 'students', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->addForeignKey('academic_period_id', 'academic_periods', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->addForeignKey('advisor_id', 'lecturers', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->addForeignKey('reviewed_by', 'users', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->createTable('krs', false, $options);
    }

    public function down()
    {
        $this->forge->dropTable('krs', true);
    }
}
