<?php

namespace App\Models;

use CodeIgniter\Model;

class ParkirModel extends Model
{
    protected $table            = 'tb_transaksi';
    protected $primaryKey       = 'id_parkir';
    protected $allowedFields    = ['id_kendaraan', 'waktu_masuk', 'waktu_keluar', 'id_tarif', 'durasi_jam', 'biaya_total', 'status', 'id_user', 'id_area'];

    public function getKendaraanParkir()
    {
        return $this->select('tb_transaksi.*, tb_kendaraan.plat_nomor, tb_kendaraan.jenis_kendaraan, tb_area_parkir.nama_area, tb_user.nama_lengkap as petugas')
                    ->join('tb_kendaraan', 'tb_kendaraan.id_kendaraan = tb_transaksi.id_kendaraan', 'left')
                    ->join('tb_area_parkir', 'tb_area_parkir.id_area = tb_transaksi.id_area', 'left')
                    ->join('tb_user', 'tb_user.id_user = tb_transaksi.id_user', 'left')
                    ->where('tb_transaksi.status', 'masuk')
                    ->findAll();
    }

    public function getRiwayat($startDate = null, $endDate = null)
    {
        $builder = $this->select('tb_transaksi.*, tb_kendaraan.plat_nomor, tb_kendaraan.jenis_kendaraan, tb_area_parkir.nama_area, tb_user.nama_lengkap as petugas')
                        ->join('tb_kendaraan', 'tb_kendaraan.id_kendaraan = tb_transaksi.id_kendaraan', 'left')
                        ->join('tb_area_parkir', 'tb_area_parkir.id_area = tb_transaksi.id_area', 'left')
                        ->join('tb_user', 'tb_user.id_user = tb_transaksi.id_user', 'left')
                        ->where('tb_transaksi.status', 'keluar');
        
        if ($startDate && $endDate) {
            $builder->where('DATE(tb_transaksi.waktu_keluar) >=', $startDate)
                    ->where('DATE(tb_transaksi.waktu_keluar) <=', $endDate);
        }
        
        return $builder->orderBy('tb_transaksi.waktu_keluar', 'DESC')->findAll();
    }

    public function hitungBiaya($waktu_masuk, $waktu_keluar, $jenis_kendaraan)
    {
        $tarifModel = new \App\Models\TarifModel();
        $tarif = $tarifModel->getTarifByJenis($jenis_kendaraan);
        
        $masuk = strtotime($waktu_masuk);
        $keluar = strtotime($waktu_keluar);
        $durasi = ceil(($keluar - $masuk) / 3600);
        
        return $durasi * ($tarif['tarif_per_jam'] ?? 0);
    }
    
    public function getLaporanPendapatan($startDate, $endDate)
    {
        return $this->select('DATE(waktu_keluar) as tanggal, COUNT(*) as jumlah, SUM(biaya_total) as total')
                    ->where('status', 'keluar')
                    ->where('DATE(waktu_keluar) >=', $startDate)
                    ->where('DATE(waktu_keluar) <=', $endDate)
                    ->groupBy('DATE(waktu_keluar)')
                    ->findAll();
    }
}
