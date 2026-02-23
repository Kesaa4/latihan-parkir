<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateParkirTable extends Migration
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
            'plat_nomor' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
            ],
            'jenis_kendaraan' => [
                'type'       => 'ENUM',
                'constraint' => ['motor', 'mobil'],
            ],
            'waktu_masuk' => [
                'type' => 'DATETIME',
            ],
            'waktu_keluar' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'biaya' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['parkir', 'keluar'],
                'default'    => 'parkir',
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('parkir');
    }

    public function down()
    {
        $this->forge->dropTable('parkir');
    }
}
