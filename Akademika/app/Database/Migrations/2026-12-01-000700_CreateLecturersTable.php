<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLecturersTable extends Migration
{
    public function up()
    {
        $options = $this->db->DBDriver === 'MySQLi' ? ['ENGINE' => 'InnoDB', 'DEFAULT CHARSET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_unicode_ci'] : [];
        $this->forge->addField([
            'id'              => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'         => ['type' => 'BIGINT', 'unsigned' => true],
            'lecturer_number' => ['type' => 'VARCHAR', 'constraint' => 40],
            'full_name'       => ['type' => 'VARCHAR', 'constraint' => 150],
            'phone'           => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'expertise'       => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'status'          => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'active'],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('user_id');
        $this->forge->addUniqueKey('lecturer_number');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->createTable('lecturers', false, $options);
    }

    public function down()
    {
        $this->forge->dropTable('lecturers', true);
    }
}
