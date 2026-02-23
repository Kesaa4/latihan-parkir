<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'tb_user';
    protected $primaryKey       = 'id_user';
    protected $allowedFields    = ['username', 'password', 'nama_lengkap', 'role', 'status_aktif'];
    
    public function getUserByUsername($username)
    {
        return $this->where('username', $username)->first();
    }
}
