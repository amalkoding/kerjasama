<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Luaran extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_luaran' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_aktivitas' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'jenis_luaran' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => false,
            ],
            'target' => [
                'type'       => 'TEXT',
                'null'       => false,
            ],
            'realisasi' => [
                'type'       => 'TEXT',
                'null'       => true,
            ],
            'dokumen' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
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
        $this->forge->addKey('id_luaran', true);
        $this->forge->addForeignKey('id_aktivitas', 'aktivitas_kerjasama', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('luaran');
    }

    public function down()
    {
        $this->forge->dropTable('luaran');
    }
}
