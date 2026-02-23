<?php

namespace App\Models;

use CodeIgniter\Model;

class LogAktivitasModel extends Model
{
    protected $table            = 'tb_log_aktivitas';
    protected $primaryKey       = 'id_log';
    protected $allowedFields    = ['id_user', 'aktivitas', 'waktu_aktivitas'];
    
    public function logActivity($userId, $aktivitas)
    {
        return $this->insert([
            'id_user'          => $userId,
            'aktivitas'        => $aktivitas,
            'waktu_aktivitas'  => date('Y-m-d H:i:s'),
        ]);
    }
    
    public function getLogWithUser()
    {
        return $this->select('tb_log_aktivitas.*, tb_user.nama_lengkap, tb_user.role')
                    ->join('tb_user', 'tb_user.id_user = tb_log_aktivitas.id_user')
                    ->orderBy('tb_log_aktivitas.waktu_aktivitas', 'DESC')
                    ->findAll();
    }
}
