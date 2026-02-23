<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialSeeder extends Seeder
{
    public function run()
    {
        // Insert Users
        $users = [
            [
                'username'     => 'admin',
                'password'     => password_hash('admin123', PASSWORD_DEFAULT),
                'nama_lengkap' => 'Administrator',
                'role'         => 'admin',
                'status_aktif' => 1,
            ],
            [
                'username'     => 'petugas',
                'password'     => password_hash('petugas123', PASSWORD_DEFAULT),
                'nama_lengkap' => 'Petugas Parkir',
                'role'         => 'petugas',
                'status_aktif' => 1,
            ],
            [
                'username'     => 'owner',
                'password'     => password_hash('owner123', PASSWORD_DEFAULT),
                'nama_lengkap' => 'Owner',
                'role'         => 'owner',
                'status_aktif' => 1,
            ],
        ];
        $this->db->table('tb_user')->insertBatch($users);

        // Insert Tarif
        $tarif = [
            ['jenis_kendaraan' => 'motor', 'tarif_per_jam' => 2000],
            ['jenis_kendaraan' => 'mobil', 'tarif_per_jam' => 5000],
        ];
        $this->db->table('tb_tarif')->insertBatch($tarif);

        // Insert Area Parkir
        $area = [
            ['nama_area' => 'Area A', 'kapasitas' => 50, 'terisi' => 0],
            ['nama_area' => 'Area B', 'kapasitas' => 30, 'terisi' => 0],
        ];
        $this->db->table('tb_area_parkir')->insertBatch($area);
    }
}
