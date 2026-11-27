<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSkinToBoardConfigs extends Migration
{
    public function up()
    {
        $this->forge->addColumn('board_configs', [
            'skin' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'default'    => 'default',
                'null'       => false,
                'after'      => 'categories',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('board_configs', 'skin');
    }
}
