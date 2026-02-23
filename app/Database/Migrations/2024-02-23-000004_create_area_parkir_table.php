<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAreaParkirTable extends Migration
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
            'nama_area' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'kapasitas' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('area_parkir');
    }

    public function down()
    {
        $this->forge->dropTable('area_parkir');
    }
}
