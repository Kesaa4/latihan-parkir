<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TarifModel;
use App\Models\LogAktivitasModel;

class Tarif extends BaseController
{
    protected $tarifModel;
    protected $logModel;

    public function __construct()
    {
        $this->tarifModel = new TarifModel();
        $this->logModel = new LogAktivitasModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Kelola Tarif',
            'tarif' => $this->tarifModel->findAll(),
        ];
        return view('admin/tarif/index', $data);
    }

    public function update($id)
    {
        $tarif = $this->request->getPost('tarif_per_jam');
        $this->tarifModel->update($id, ['tarif_per_jam' => $tarif]);
        
        $this->logModel->logActivity(session()->get('user_id'), 'Mengupdate tarif ID: ' . $id . ' menjadi Rp ' . number_format($tarif));
        
        return redirect()->to('/admin/tarif')->with('success', 'Tarif berhasil diupdate');
    }
}
