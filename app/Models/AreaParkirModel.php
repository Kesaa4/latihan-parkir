<?php

namespace App\Models;

use CodeIgniter\Model;

class AreaParkirModel extends Model
{
    protected $table            = 'tb_area_parkir';
    protected $primaryKey       = 'id_area';
    protected $allowedFields    = ['nama_area', 'kapasitas', 'terisi'];
    
    public function getAreaWithUsage()
    {
        return $this->select('tb_area_parkir.*, COUNT(tb_transaksi.id_parkir) as jumlah_terisi')
                    ->join('tb_transaksi', 'tb_transaksi.id_area = tb_area_parkir.id_area AND tb_transaksi.status = "masuk"', 'left')
                    ->groupBy('tb_area_parkir.id_area')
                    ->findAll();
    }
}
