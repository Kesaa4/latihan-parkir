<?php

namespace App\Controllers;

use App\Models\ParkirModel;
use App\Models\AreaParkirModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $parkirModel = new ParkirModel();
        $areaModel = new AreaParkirModel();
        
        $data = [
            'title' => 'Dashboard',
            'total_parkir' => $parkirModel->where('status', 'masuk')->countAllResults(),
            'total_keluar_hari_ini' => $parkirModel->where('status', 'keluar')
                                                   ->where('DATE(waktu_keluar)', date('Y-m-d'))
                                                   ->countAllResults(),
            'pendapatan_hari_ini' => $parkirModel->selectSum('biaya_total')
                                                 ->where('status', 'keluar')
                                                 ->where('DATE(waktu_keluar)', date('Y-m-d'))
                                                 ->first()['biaya_total'] ?? 0,
            'area_parkir' => $areaModel->getAreaWithUsage(),
        ];
        
        return view('dashboard/index', $data);
    }
}
