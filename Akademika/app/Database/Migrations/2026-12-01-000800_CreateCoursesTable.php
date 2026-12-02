<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCoursesTable extends Migration
{
    public function up()
    {
        $options = $this->db->DBDriver === 'MySQLi' ? ['ENGINE' => 'InnoDB', 'DEFAULT CHARSET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_unicode_ci'] : [];
        $this->forge->addField([
            'id'               => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'study_program_id' => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'course_code'      => ['type' => 'VARCHAR', 'constraint' => 30],
            'name'             => ['type' => 'VARCHAR', 'constraint' => 150],
            'credit'           => ['type' => 'TINYINT', 'unsigned' => true],
            'semester'         => ['type' => 'TINYINT', 'unsigned' => true, 'default' => 1],
            'description'      => ['type' => 'TEXT', 'null' => true],
            'status'           => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'active'],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('course_code');
        $this->forge->addKey('study_program_id');
        $this->forge->addForeignKey('study_program_id', 'study_programs', 'id', 'SET NULL', 'RESTRICT');
        $this->forge->createTable('courses', false, $options);
    }

    public function down()
    {
        $this->forge->dropTable('courses', true);
    }
}
