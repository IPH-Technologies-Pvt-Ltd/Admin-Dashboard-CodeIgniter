<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProduct extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 5,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'product_title' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'product_description' => [
                'type' => 'VARCHAR',
                'constraint' => '250',
            ],
            'brand' => [
                'type' => 'VARCHAR',
                'constraint' => '250',
            ],
            'price' => [
                'type' => 'INT',
                'constraint' => '250',
            ],
            'category' => [
                'type' => 'VARCHAR',
                'constraint' => '250',
            ],
            'product_image' => [
                'type' => 'VARCHAR',
                'constraint' => '250',
            ],
            'product_gallery' => [
                'type' => 'VARCHAR',
                'constraint' => '250',
            ],
            'created_at datetime default current_timestamp',
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('products');
    }

    public function down()
    {
        $this->forge->dropTable('blog');
    }
}
