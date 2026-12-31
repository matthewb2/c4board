<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddBoardIpBansTable extends Migration
{
    public function up()
    {
        if (! $this->db->tableExists('board_ip_bans')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'board_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'default'    => 0,
                    'comment'    => '0 = all boards',
                ],
                'ip_address' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 45,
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
            $this->forge->addUniqueKey(['board_id', 'ip_address'], 'board_ip_unique');
            $this->forge->addKey('ip_address');
            $this->forge->createTable('board_ip_bans');
        }
    }

    public function down()
    {
        if ($this->db->tableExists('board_ip_bans')) {
            $this->forge->dropTable('board_ip_bans');
        }
    }
}
