<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateContactMessagesTable extends Migration
{
    public function up()
    {
        $options = $this->db->DBDriver === 'MySQLi' ? ['ENGINE' => 'InnoDB', 'DEFAULT CHARSET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_unicode_ci'] : [];
        $this->forge->addField([
            'id'           => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'sender_name'  => ['type' => 'VARCHAR', 'constraint' => 120],
            'sender_email' => ['type' => 'VARCHAR', 'constraint' => 150],
            'subject'      => ['type' => 'VARCHAR', 'constraint' => 160],
            'message'      => ['type' => 'TEXT'],
            'status'       => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'unread'],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('status');
        $this->forge->createTable('contact_messages', false, $options);
    }

    public function down()
    {
        $this->forge->dropTable('contact_messages', true);
    }
}
