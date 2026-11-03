<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCategoriesToBoardConfigs extends Migration
{
    public function up()
{
    $this->forge->addColumn('board_configs', [
        'categories' => [
            'type'       => 'VARCHAR',
            'constraint' => '255',
            'null'       => true,
            'after'      => 'description',
            'comment'    => '콤마로 구분된 카테고리 목록'
        ],
    ]);
}

    public function down()
    {
        //
    }
}
