<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKeranjang extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'id_user' => [
                'type' => 'INT',
                'unsigned' => true,
            ],
            'id_layanan' => [
                'type' => 'INT',
                'unsigned' => true,
            ],
            'qty' => [
                'type' => 'INT',
                'unsigned' => true,
                'default' => 1,
            ],
            'harga' => [
                'type' => 'DECIMAL',
                'constraint' => '12,2',
                'null' => true,
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['active', 'paid', 'removed'],
                'default' => 'active',
            ],
            'catatan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('keranjang', true);
    }

    public function down()
    {
        $this->forge->dropTable('keranjang', true);
    }
}

