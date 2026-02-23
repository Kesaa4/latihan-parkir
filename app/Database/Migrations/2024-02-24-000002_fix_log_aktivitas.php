<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class FixLogAktivitas extends Migration
{
    public function up()
    {
        // Cek apakah kolom user_id masih ada
        if ($this->db->fieldExists('user_id', 'tb_log_aktivitas')) {
            // Rename kolom user_id menjadi id_user
            $this->db->query('ALTER TABLE tb_log_aktivitas CHANGE user_id id_user INT(11) NOT NULL');
        }
        
        // Cek apakah kolom waktu masih ada
        if ($this->db->fieldExists('waktu', 'tb_log_aktivitas')) {
            // Rename kolom waktu menjadi waktu_aktivitas
            $this->db->query('ALTER TABLE tb_log_aktivitas CHANGE waktu waktu_aktivitas DATETIME NOT NULL');
        }
    }

    public function down()
    {
        // Kembalikan ke nama lama
        if ($this->db->fieldExists('id_user', 'tb_log_aktivitas')) {
            $this->db->query('ALTER TABLE tb_log_aktivitas CHANGE id_user user_id INT(11) NOT NULL');
        }
        
        if ($this->db->fieldExists('waktu_aktivitas', 'tb_log_aktivitas')) {
            $this->db->query('ALTER TABLE tb_log_aktivitas CHANGE waktu_aktivitas waktu DATETIME NOT NULL');
        }
    }
}
