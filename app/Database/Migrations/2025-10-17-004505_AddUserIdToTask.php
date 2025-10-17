<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUserIdToTask extends Migration
{
    public function up()
    {
        
        $this->forge->addColumn('task', [
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'id',
            ],
        ]);

        $this->forge->addKey('user_id');
        $this->db->query('
            ALTER TABLE `task`
            ADD CONSTRAINT `task_user_id_fk`
            FOREIGN KEY (`user_id`) REFERENCES `user`(`id`)
            ON DELETE SET NULL ON UPDATE CASCADE
        ');
    }

    public function down()
    {
        $this->db->query('ALTER TABLE `task` DROP FOREIGN KEY `task_user_id_fk`');
        $this->forge->dropColumn('task', 'user_id');
    }
}
