<?php

namespace App\Controllers;

use App\Models\ParkirModel;
use App\Models\AreaParkirModel;
use App\Models\LogAktivitasModel;

class Parkir extends BaseController
{
    protected $parkirModel;
    protected $areaModel;
    protected $logModel;

    public function __construct()
    {
        $this->parkirModel = new ParkirModel();
        $this->areaModel = new AreaParkirModel();
        $this->logModel = new LogAktivitasModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Daftar Parkir',
            'kendaraan_parkir' => $this->parkirModel->getKendaraanParkir(),
        ];
        return view('parkir/index', $data);
    }

    public function masuk()
    {
        $data = [
            'title' => 'Kendaraan Masuk',
            'area' => $this->areaModel->getAreaWithUsage(),
        ];
        return view('parkir/masuk', $data);
    }

    public function simpanMasuk()
    {
        // Cek atau buat kendaraan baru
        $kendaraanModel = new \App\Models\KendaraanModel();
        $platNomor = $this->request->getPost('plat_nomor');
        $jenisKendaraan = $this->request->getPost('jenis_kendaraan');
        
        $kendaraan = $kendaraanModel->where('plat_nomor', $platNomor)->first();
        
        if (!$kendaraan) {
            // Buat kendaraan baru
            $idKendaraan = $kendaraanModel->insert([
                'plat_nomor' => $platNomor,
                'jenis_kendaraan' => $jenisKendaraan,
                'warna' => $this->request->getPost('warna') ?? '-',
                'pemilik' => $this->request->getPost('pemilik') ?? '-',
                'id_user' => session()->get('user_id'),
            ]);
        } else {
            $idKendaraan = $kendaraan['id_kendaraan'];
        }
        
        // Ambil tarif
        $tarifModel = new \App\Models\TarifModel();
        $tarif = $tarifModel->where('jenis_kendaraan', $jenisKendaraan)->first();
        
        $data = [
            'id_kendaraan'  => $idKendaraan,
            'waktu_masuk'   => date('Y-m-d H:i:s'),
            'id_tarif'      => $tarif['id_tarif'] ?? null,
            'status'        => 'masuk',
            'id_user'       => session()->get('user_id'),
            'id_area'       => $this->request->getPost('area_parkir_id'),
        ];

        $this->parkirModel->insert($data);
        $this->logModel->logActivity(session()->get('user_id'), 'Input kendaraan masuk: ' . $platNomor);
        
        return redirect()->to('/parkir')->with('success', 'Kendaraan berhasil masuk parkir');
    }

    public function keluar($id)
    {
        $transaksi = $this->parkirModel->select('tb_transaksi.*, tb_kendaraan.plat_nomor, tb_kendaraan.jenis_kendaraan, tb_tarif.tarif_per_jam')
                                       ->join('tb_kendaraan', 'tb_kendaraan.id_kendaraan = tb_transaksi.id_kendaraan')
                                       ->join('tb_tarif', 'tb_tarif.id_tarif = tb_transaksi.id_tarif', 'left')
                                       ->find($id);
        
        if (!$transaksi) {
            return redirect()->to('/parkir')->with('error', 'Data tidak ditemukan');
        }

        $waktu_keluar = date('Y-m-d H:i:s');
        
        // Hitung durasi dalam jam (pembulatan ke atas)
        $waktu_masuk = strtotime($transaksi['waktu_masuk']);
        $waktu_keluar_ts = strtotime($waktu_keluar);
        $durasi_jam = ceil(($waktu_keluar_ts - $waktu_masuk) / 3600);
        
        // Hitung biaya
        $biaya_total = $durasi_jam * ($transaksi['tarif_per_jam'] ?? 0);

        $this->parkirModel->update($id, [
            'waktu_keluar'  => $waktu_keluar,
            'durasi_jam'    => $durasi_jam,
            'biaya_total'   => $biaya_total,
            'status'        => 'keluar',
        ]);

        $this->logModel->logActivity(session()->get('user_id'), 'Proses kendaraan keluar: ' . $transaksi['plat_nomor'] . ' - Biaya: Rp ' . number_format($biaya_total));
        
        return redirect()->to('/parkir/struk/' . $id);
    }

    public function riwayat()
    {
        $data = [
            'title' => 'Riwayat Parkir',
            'riwayat' => $this->parkirModel->getRiwayat(),
        ];
        return view('parkir/riwayat', $data);
    }
    
    public function cetakStruk($id)
    {
        $data = [
            'title' => 'Struk Parkir',
            'parkir' => $this->parkirModel->select('tb_transaksi.*, tb_kendaraan.plat_nomor, tb_kendaraan.jenis_kendaraan, tb_area_parkir.nama_area, tb_user.nama_lengkap as petugas')
                                          ->join('tb_kendaraan', 'tb_kendaraan.id_kendaraan = tb_transaksi.id_kendaraan')
                                          ->join('tb_area_parkir', 'tb_area_parkir.id_area = tb_transaksi.id_area', 'left')
                                          ->join('tb_user', 'tb_user.id_user = tb_transaksi.id_user', 'left')
                                          ->find($id),
        ];
        return view('parkir/struk', $data);
    }
}
