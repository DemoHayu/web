<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ReAddCategoryToLayanan extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();
        $fields = $db->getFieldNames('layanan');
        if (! in_array('category', $fields, true)) {
            $this->forge->addColumn('layanan', [
                'category' => [
                    'type' => 'ENUM',
                    'constraint' => ['kucing', 'anjing'],
                    'null' => true,
                    'after' => 'picture',
                ],
            ]);
        }
    }

    public function down()
    {
        $db = \Config\Database::connect();
        $fields = $db->getFieldNames('layanan');
        if (in_array('category', $fields, true)) {
            $this->forge->dropColumn('layanan', 'category');
        }
    }
}

