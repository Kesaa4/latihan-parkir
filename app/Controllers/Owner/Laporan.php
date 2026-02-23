<?php

namespace App\Controllers\Owner;

use App\Controllers\BaseController;
use App\Models\ParkirModel;

class Laporan extends BaseController
{
    protected $parkirModel;

    public function __construct()
    {
        $this->parkirModel = new ParkirModel();
    }

    public function index()
    {
        $startDate = $this->request->getGet('start_date') ?? date('Y-m-d');
        $endDate = $this->request->getGet('end_date') ?? date('Y-m-d');
        
        $data = [
            'title' => 'Laporan Pendapatan',
            'start_date' => $startDate,
            'end_date' => $endDate,
            'laporan' => $this->parkirModel->getLaporanPendapatan($startDate, $endDate),
            'riwayat' => $this->parkirModel->getRiwayat($startDate, $endDate),
        ];
        
        return view('owner/laporan', $data);
    }
}
