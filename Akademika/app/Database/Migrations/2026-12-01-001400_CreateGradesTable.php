<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateGradesTable extends Migration
{
    public function up()
    {
        $options = $this->db->DBDriver === 'MySQLi' ? ['ENGINE' => 'InnoDB', 'DEFAULT CHARSET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_unicode_ci'] : [];
        $this->forge->addField([
            'id'            => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'krs_item_id'   => ['type' => 'BIGINT', 'unsigned' => true],
            'entered_by'    => ['type' => 'BIGINT', 'unsigned' => true],
            'finalized_by'  => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'final_grade'   => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'numeric_score' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'status'        => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'draft'],
            'submitted_at'  => ['type' => 'DATETIME', 'null' => true],
            'finalized_at'  => ['type' => 'DATETIME', 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('krs_item_id');
        $this->forge->addKey('status');
        $this->forge->addForeignKey('krs_item_id', 'krs_items', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->addForeignKey('entered_by', 'users', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->addForeignKey('finalized_by', 'users', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->createTable('grades', false, $options);
    }

    public function down()
    {
        $this->forge->dropTable('grades', true);
    }
}
