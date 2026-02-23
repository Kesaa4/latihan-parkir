<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\LogAktivitasModel;

class Users extends BaseController
{
    protected $userModel;
    protected $logModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->logModel = new LogAktivitasModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Kelola User',
            'users' => $this->userModel->findAll(),
        ];
        return view('admin/users/index', $data);
    }

    public function create()
    {
        $data = ['title' => 'Tambah User'];
        return view('admin/users/form', $data);
    }

    public function store()
    {
        $this->userModel->insert([
            'username'     => $this->request->getPost('username'),
            'password'     => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'nama_lengkap' => $this->request->getPost('nama'),
            'role'         => $this->request->getPost('role'),
            'status_aktif' => 1,
        ]);

        $this->logModel->logActivity(session()->get('user_id'), 'Menambah user: ' . $this->request->getPost('username'));
        
        return redirect()->to('/admin/users')->with('success', 'User berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit User',
            'user' => $this->userModel->find($id),
        ];
        return view('admin/users/form', $data);
    }

    public function update($id)
    {
        $data = [
            'username'     => $this->request->getPost('username'),
            'nama_lengkap' => $this->request->getPost('nama'),
            'role'         => $this->request->getPost('role'),
        ];

        if ($this->request->getPost('password')) {
            $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        $this->userModel->update($id, $data);
        $this->logModel->logActivity(session()->get('user_id'), 'Mengupdate user ID: ' . $id);
        
        return redirect()->to('/admin/users')->with('success', 'User berhasil diupdate');
    }

    public function delete($id)
    {
        $this->userModel->delete($id);
        $this->logModel->logActivity(session()->get('user_id'), 'Menghapus user ID: ' . $id);
        
        return redirect()->to('/admin/users')->with('success', 'User berhasil dihapus');
    }
}
