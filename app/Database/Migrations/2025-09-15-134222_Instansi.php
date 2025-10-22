<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Instansi extends Migration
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
            'nama_instansi' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => false,
            ],
            'jenis_instansi' => [
                'type'       => 'ENUM',
                'constraint' => [
                    'Perguruan Tinggi',
                    'Industri/Perusahaan',
                    'Kementerian/Lembaga',
                    'Organisasi Non-Profit',
                    'Internasional'
                ],
                'default'    => 'Perguruan Tinggi',
                'null'       => false,
                'comment'    => 'Kategori instansi',
            ],
            'alamat' => [
                'type'       => 'TEXT',
                'null'       => false,
            ],
            'kontak_person' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => false,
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
        $this->forge->createTable('instansi');
    }

    public function down()
    {
        $this->forge->dropTable('instansi');
    }
}
