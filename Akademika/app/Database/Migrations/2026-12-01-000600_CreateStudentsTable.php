<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateStudentsTable extends Migration
{
    public function up()
    {
        $options = $this->db->DBDriver === 'MySQLi' ? ['ENGINE' => 'InnoDB', 'DEFAULT CHARSET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_unicode_ci'] : [];
        $this->forge->addField([
            'id'               => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'          => ['type' => 'BIGINT', 'unsigned' => true],
            'study_program_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'student_number'   => ['type' => 'VARCHAR', 'constraint' => 40],
            'full_name'        => ['type' => 'VARCHAR', 'constraint' => 150],
            'phone'            => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'address'          => ['type' => 'TEXT', 'null' => true],
            'status'           => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'active'],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('user_id');
        $this->forge->addUniqueKey('student_number');
        $this->forge->addKey('study_program_id');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->addForeignKey('study_program_id', 'study_programs', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->createTable('students', false, $options);
    }

    public function down()
    {
        $this->forge->dropTable('students', true);
    }
}
