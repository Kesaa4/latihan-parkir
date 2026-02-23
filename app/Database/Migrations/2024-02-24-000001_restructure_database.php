<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RestructureDatabase extends Migration
{
    public function up()
    {
        // 1. Buat tabel tb_kendaraan
        $this->forge->addField([
            'id_kendaraan' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'auto_increment' => true,
            ],
            'plat_nomor' => [
                'type'       => 'VARCHAR',
                'constraint' => '15',
            ],
            'jenis_kendaraan' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
            ],
            'warna' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
            ],
            'pemilik' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'id_user' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
        ]);
        $this->forge->addKey('id_kendaraan', true);
        $this->forge->createTable('tb_kendaraan');

        // 2. Rename tabel parkir menjadi tb_transaksi
        $this->forge->renameTable('parkir', 'tb_transaksi');
        
        // 3. Modifikasi tb_transaksi
        $this->db->query('ALTER TABLE tb_transaksi CHANGE id id_parkir INT(11) AUTO_INCREMENT');
        $this->db->query('ALTER TABLE tb_transaksi ADD id_kendaraan INT(11) AFTER id_parkir');
        $this->db->query('ALTER TABLE tb_transaksi ADD id_tarif INT(11) AFTER waktu_keluar');
        $this->db->query('ALTER TABLE tb_transaksi ADD durasi_jam INT(5) AFTER id_tarif');
        $this->db->query('ALTER TABLE tb_transaksi CHANGE biaya biaya_total DECIMAL(10,0) NULL');
        $this->db->query('ALTER TABLE tb_transaksi CHANGE status status ENUM("masuk","keluar") DEFAULT "masuk"');
        $this->db->query('ALTER TABLE tb_transaksi CHANGE petugas_masuk_id id_user INT(11) NULL');
        $this->db->query('ALTER TABLE tb_transaksi CHANGE area_parkir_id id_area INT(11) NULL');
        $this->db->query('ALTER TABLE tb_transaksi DROP COLUMN petugas_keluar_id');
        $this->db->query('ALTER TABLE tb_transaksi DROP COLUMN plat_nomor');
        $this->db->query('ALTER TABLE tb_transaksi DROP COLUMN jenis_kendaraan');

        // 4. Rename tabel users menjadi tb_user
        $this->forge->renameTable('users', 'tb_user');
        
        // 5. Modifikasi tb_user
        $this->db->query('ALTER TABLE tb_user CHANGE id id_user INT(11) AUTO_INCREMENT');
        $this->db->query('ALTER TABLE tb_user CHANGE nama nama_lengkap VARCHAR(50)');
        $this->db->query('ALTER TABLE tb_user CHANGE password password VARCHAR(100)');
        $this->db->query('ALTER TABLE tb_user ADD status_aktif TINYINT(1) DEFAULT 1 AFTER role');
        $this->db->query('ALTER TABLE tb_user DROP COLUMN created_at');

        // 6. Rename tabel tarif menjadi tb_tarif
        $this->forge->renameTable('tarif', 'tb_tarif');
        
        // 7. Modifikasi tb_tarif
        $this->db->query('ALTER TABLE tb_tarif CHANGE id id_tarif INT(11) AUTO_INCREMENT');
        $this->db->query('ALTER TABLE tb_tarif ADD jenis_kendaraan_enum ENUM("motor","mobil","lainnya") AFTER id_tarif');
        $this->db->query('UPDATE tb_tarif SET jenis_kendaraan_enum = jenis_kendaraan');
        $this->db->query('ALTER TABLE tb_tarif DROP COLUMN jenis_kendaraan');
        $this->db->query('ALTER TABLE tb_tarif CHANGE jenis_kendaraan_enum jenis_kendaraan ENUM("motor","mobil","lainnya")');
        $this->db->query('ALTER TABLE tb_tarif CHANGE tarif_per_jam tarif_per_jam DECIMAL(10,0)');

        // 8. Rename tabel area_parkir menjadi tb_area_parkir
        $this->forge->renameTable('area_parkir', 'tb_area_parkir');
        
        // 9. Modifikasi tb_area_parkir
        $this->db->query('ALTER TABLE tb_area_parkir CHANGE id id_area INT(11) AUTO_INCREMENT');
        $this->db->query('ALTER TABLE tb_area_parkir CHANGE nama_area nama_area VARCHAR(50)');
        $this->db->query('ALTER TABLE tb_area_parkir CHANGE kapasitas kapasitas INT(5)');
        $this->db->query('ALTER TABLE tb_area_parkir ADD terisi INT(5) DEFAULT 0 AFTER kapasitas');

        // 10. Rename tabel log_aktivitas menjadi tb_log_aktivitas
        $this->forge->renameTable('log_aktivitas', 'tb_log_aktivitas');
        
        // 11. Modifikasi tb_log_aktivitas
        $this->db->query('ALTER TABLE tb_log_aktivitas CHANGE id id_log INT(11) AUTO_INCREMENT');
        $this->db->query('ALTER TABLE tb_log_aktivitas CHANGE waktu waktu_aktivitas DATETIME');
    }

    public function down()
    {
        // Kembalikan ke struktur awal
        $this->forge->dropTable('tb_kendaraan');
        
        $this->forge->renameTable('tb_transaksi', 'parkir');
        $this->forge->renameTable('tb_user', 'users');
        $this->forge->renameTable('tb_tarif', 'tarif');
        $this->forge->renameTable('tb_area_parkir', 'area_parkir');
        $this->forge->renameTable('tb_log_aktivitas', 'log_aktivitas');
    }
}
