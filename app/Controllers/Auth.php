<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\LogAktivitasModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    public function processLogin()
    {
        $userModel = new UserModel();
        $logModel = new LogAktivitasModel();
        
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        
        $user = $userModel->getUserByUsername($username);
        
        if ($user && password_verify($password, $user['password'])) {
            session()->set([
                'user_id'    => $user['id_user'],
                'username'   => $user['username'],
                'nama'       => $user['nama_lengkap'],
                'role'       => $user['role'],
                'logged_in'  => true,
            ]);
            
            $logModel->logActivity($user['id_user'], 'Login ke sistem');
            
            return redirect()->to('/dashboard');
        }
        
        return redirect()->back()->with('error', 'Username atau password salah!');
    }

    public function logout()
    {
        $logModel = new LogAktivitasModel();
        $logModel->logActivity(session()->get('user_id'), 'Logout dari sistem');
        
        session()->destroy();
        return redirect()->to('/auth/login')->with('success', 'Berhasil logout');
    }
}
