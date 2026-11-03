<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCategoryToPosts extends Migration
{
    public function up()
{
    $this->forge->addColumn('posts', [
        'category' => [
            'type'       => 'VARCHAR',
            'constraint' => '50',
            'null'       => true,
            'after'      => 'board_id'
        ],
    ]);
}

    public function down()
    {
        //
    }
}
