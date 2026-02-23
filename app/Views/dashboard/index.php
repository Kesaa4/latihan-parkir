<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h2 class="mb-4">Dashboard</h2>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Kendaraan Parkir</h6>
                        <h2 class="mb-0"><?= $total_parkir ?></h2>
                    </div>
                    <i class="bi bi-car-front-fill" style="font-size: 3rem; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Keluar Hari Ini</h6>
                        <h2 class="mb-0"><?= $total_keluar_hari_ini ?></h2>
                    </div>
                    <i class="bi bi-box-arrow-right" style="font-size: 3rem; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Pendapatan Hari Ini</h6>
                        <h2 class="mb-0">Rp <?= number_format($pendapatan_hari_ini, 0, ',', '.') ?></h2>
                    </div>
                    <i class="bi bi-cash-stack" style="font-size: 3rem; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-pin-map"></i> Status Area Parkir</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Area</th>
                                <th>Kapasitas</th>
                                <th>Terisi</th>
                                <th>Tersedia</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($area_parkir as $area): ?>
                            <?php 
                                $tersedia = $area['kapasitas'] - $area['jumlah_terisi'];
                                $persentase = ($area['jumlah_terisi'] / $area['kapasitas']) * 100;
                            ?>
                            <tr>
                                <td><strong><?= $area['nama_area'] ?></strong></td>
                                <td><?= $area['kapasitas'] ?></td>
                                <td><?= $area['jumlah_terisi'] ?></td>
                                <td><?= $tersedia ?></td>
                                <td>
                                    <div class="progress" style="height: 25px;">
                                        <div class="progress-bar <?= $persentase >= 80 ? 'bg-danger' : ($persentase >= 50 ? 'bg-warning' : 'bg-success') ?>" 
                                             style="width: <?= $persentase ?>%">
                                            <?= round($persentase) ?>%
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
