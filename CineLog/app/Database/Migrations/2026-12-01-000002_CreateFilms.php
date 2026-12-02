<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFilms extends Migration
{
    public function up()
    {
        $options = $this->db->DBDriver === 'MySQLi' ? ['ENGINE' => 'InnoDB'] : [];
        $this->forge->addField([
            'id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'title' => ['type' => 'VARCHAR', 'constraint' => 150],
            'director' => ['type' => 'VARCHAR', 'constraint' => 100],
            'genre' => ['type' => 'VARCHAR', 'constraint' => 60],
            'release_year' => ['type' => 'SMALLINT', 'unsigned' => true],
            'duration_minutes' => ['type' => 'SMALLINT', 'unsigned' => true],
            'synopsis' => ['type' => 'TEXT'],
            'poster_image' => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ])->addKey('id', true)->addKey('title')->createTable('films', false, $options);
    }

    public function down()
    {
        $this->forge->dropTable('films');
    }
}
