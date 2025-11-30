<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPictureCategoryToLayanan extends Migration
{
    public function up()
    {
        $this->forge->addColumn('layanan', [
            'picture' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'after' => 'harga',
            ],
            'category' => [
                'type' => 'ENUM',
                'constraint' => ['kucing', 'anjing'],
                'null' => true,
                'after' => 'picture',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('layanan', 'picture');
        $this->forge->dropColumn('layanan', 'category');
    }
}

