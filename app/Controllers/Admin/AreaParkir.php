<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AreaParkirModel;
use App\Models\LogAktivitasModel;

class AreaParkir extends BaseController
{
    protected $areaModel;
    protected $logModel;

    public function __construct()
    {
        $this->areaModel = new AreaParkirModel();
        $this->logModel = new LogAktivitasModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Kelola Area Parkir',
            'area' => $this->areaModel->getAreaWithUsage(),
        ];
        return view('admin/area/index', $data);
    }

    public function create()
    {
        $data = ['title' => 'Tambah Area Parkir'];
        return view('admin/area/form', $data);
    }

    public function store()
    {
        $this->areaModel->insert([
            'nama_area' => $this->request->getPost('nama_area'),
            'kapasitas' => $this->request->getPost('kapasitas'),
            'terisi'    => 0,
        ]);

        $this->logModel->logActivity(session()->get('user_id'), 'Menambah area parkir: ' . $this->request->getPost('nama_area'));
        
        return redirect()->to('/admin/area')->with('success', 'Area parkir berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Area Parkir',
            'area' => $this->areaModel->find($id),
        ];
        return view('admin/area/form', $data);
    }

    public function update($id)
    {
        $this->areaModel->update($id, [
            'nama_area' => $this->request->getPost('nama_area'),
            'kapasitas' => $this->request->getPost('kapasitas'),
        ]);

        $this->logModel->logActivity(session()->get('user_id'), 'Mengupdate area parkir ID: ' . $id);
        
        return redirect()->to('/admin/area')->with('success', 'Area parkir berhasil diupdate');
    }

    public function delete($id)
    {
        $this->areaModel->delete($id);
        $this->logModel->logActivity(session()->get('user_id'), 'Menghapus area parkir ID: ' . $id);
        
        return redirect()->to('/admin/area')->with('success', 'Area parkir berhasil dihapus');
    }
}
