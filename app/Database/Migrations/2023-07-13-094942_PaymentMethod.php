<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class PaymentMethod extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'usigned' => true, 'constraint' => 5, 'unsigned' => true, 'auto_increment' => true],
            'key_id' => ['type' => 'VARCHAR', 'constraint' => 200],
            'key_secret' => ['type' => 'VARCHAR', 'constraint' => 200],
            'created_at datetime default current_timestamp',
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('payment_method');
    }

    public function down()
    {
        $this->forge->dropTable('payment_method');
    }
}
