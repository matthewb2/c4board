<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddVotesToPosts extends Migration
{
    public function up()
    {
        $fields = [];

        if (! $this->db->fieldExists('likes', 'posts')) {
            $fields['likes'] = [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'default'    => 0,
                'after'      => 'views',
            ];
        }

        if (! $this->db->fieldExists('dislikes', 'posts')) {
            $fields['dislikes'] = [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'default'    => 0,
                'after'      => 'likes',
            ];
        }

        if (! empty($fields)) {
            $this->forge->addColumn('posts', $fields);
        }

        if (! $this->db->tableExists('post_votes')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'post_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'user_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'voter_key' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 64,
                ],
                'vote_type' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 10,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('post_id');
            $this->forge->addUniqueKey(['post_id', 'voter_key'], 'post_voter_unique');
            $this->forge->createTable('post_votes');
        }
    }

    public function down()
    {
        if ($this->db->tableExists('post_votes')) {
            $this->forge->dropTable('post_votes');
        }

        $drop = [];
        if ($this->db->fieldExists('dislikes', 'posts')) {
            $drop[] = 'dislikes';
        }
        if ($this->db->fieldExists('likes', 'posts')) {
            $drop[] = 'likes';
        }
        if (! empty($drop)) {
            $this->forge->dropColumn('posts', $drop);
        }
    }
}
