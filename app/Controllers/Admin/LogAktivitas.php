<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LogAktivitasModel;

class LogAktivitas extends BaseController
{
    protected $logModel;

    public function __construct()
    {
        $this->logModel = new LogAktivitasModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Log Aktivitas',
            'logs' => $this->logModel->getLogWithUser(),
        ];
        return view('admin/log/index', $data);
    }
}
