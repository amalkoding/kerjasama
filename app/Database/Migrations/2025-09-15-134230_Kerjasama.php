<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Kerjasama extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'kode_dokumen' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => false,
            ],
            'judul_kerjasama' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => false,
            ],
            'jenis_dokumen' => [
                'type'       => 'ENUM',
                'constraint' => ['MoU', 'PKS', 'IA'],
                'default'    => 'MoU',
                'null'       => false,
            ],
            'id_instansi' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'status_kerjasama' => [
                'type'       => 'ENUM',
                'constraint' => ['Berlaku', 'Kadaluarsa'],
                'default'    => 'Berlaku',
                'null'       => false,
            ],
            'tanggal_mulai' => [
                'type' => 'DATE',
                'null' => false,
            ],
            'tanggal_selesai' => [
                'type' => 'DATE',
                'null' => false,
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
        $this->forge->addForeignKey('id_instansi', 'instansi', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('kerjasama');
    }

    public function down()
    {
        $this->forge->dropTable('kerjasama');
    }
}
