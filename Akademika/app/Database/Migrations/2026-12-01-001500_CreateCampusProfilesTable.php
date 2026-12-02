<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCampusProfilesTable extends Migration
{
    public function up()
    {
        $options = $this->db->DBDriver === 'MySQLi' ? ['ENGINE' => 'InnoDB', 'DEFAULT CHARSET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_unicode_ci'] : [];
        $this->forge->addField([
            'id'           => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'campus_name'  => ['type' => 'VARCHAR', 'constraint' => 150],
            'tagline'      => ['type' => 'VARCHAR', 'constraint' => 200],
            'address'      => ['type' => 'VARCHAR', 'constraint' => 255],
            'email'        => ['type' => 'VARCHAR', 'constraint' => 150],
            'phone'        => ['type' => 'VARCHAR', 'constraint' => 40],
            'website'      => ['type' => 'VARCHAR', 'constraint' => 150],
            'history'      => ['type' => 'TEXT'],
            'vision'       => ['type' => 'TEXT'],
            'mission'      => ['type' => 'TEXT'],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('campus_profiles', false, $options);
    }

    public function down()
    {
        $this->forge->dropTable('campus_profiles', true);
    }
}
