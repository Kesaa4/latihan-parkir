<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateParkirTable extends Migration
{
    public function up()
    {
        $fields = [
            'area_parkir_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'jenis_kendaraan',
            ],
            'petugas_masuk_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'area_parkir_id',
            ],
            'petugas_keluar_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'petugas_masuk_id',
            ],
        ];
        $this->forge->addColumn('parkir', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('parkir', ['area_parkir_id', 'petugas_masuk_id', 'petugas_keluar_id']);
    }
}
