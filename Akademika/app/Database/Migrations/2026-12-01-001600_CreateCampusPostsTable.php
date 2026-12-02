<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCampusPostsTable extends Migration
{
    public function up()
    {
        $options = $this->db->DBDriver === 'MySQLi' ? ['ENGINE' => 'InnoDB', 'DEFAULT CHARSET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_unicode_ci'] : [];
        $this->forge->addField([
            'id'           => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'title'        => ['type' => 'VARCHAR', 'constraint' => 160],
            'category'     => ['type' => 'VARCHAR', 'constraint' => 60],
            'content'      => ['type' => 'TEXT'],
            'published_at' => ['type' => 'DATE'],
            'status'       => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'published'],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('status');
        $this->forge->createTable('campus_posts', false, $options);
    }

    public function down()
    {
        $this->forge->dropTable('campus_posts', true);
    }
}
