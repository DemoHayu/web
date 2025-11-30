<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class DropCategoryFromLayanan extends Migration
{
    public function up()
    {
        $this->forge->dropColumn('layanan', 'category');
    }

    public function down()
    {
        $this->forge->addColumn('layanan', [
            'category' => [
                'type' => 'ENUM',
                'constraint' => ['kucing', 'anjing'],
                'null' => true,
            ],
        ]);
    }
}

