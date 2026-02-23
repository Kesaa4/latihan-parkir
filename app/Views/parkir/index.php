<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Kendaraan yang Sedang Parkir</h2>
    <a href="<?= base_url('parkir/masuk') ?>" class="btn btn-success">
        <i class="bi bi-plus-circle"></i> Kendaraan Masuk
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <?php if (empty($kendaraan_parkir)): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Tidak ada kendaraan yang parkir saat ini.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Plat Nomor</th>
                            <th>Jenis</th>
                            <th>Area</th>
                            <th>Waktu Masuk</th>
                            <th>Petugas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($kendaraan_parkir as $k): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><strong><?= esc($k['plat_nomor']) ?></strong></td>
                            <td>
                                <?php if ($k['jenis_kendaraan'] == 'motor'): ?>
                                    <span class="badge bg-info"><i class="bi bi-bicycle"></i> Motor</span>
                                <?php else: ?>
                                    <span class="badge bg-success"><i class="bi bi-car-front-fill"></i> Mobil</span>
                                <?php endif; ?>
                            </td>
                            <td><?= $k['nama_area'] ?? '-' ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($k['waktu_masuk'])) ?></td>
                            <td><?= $k['petugas'] ?? '-' ?></td>
                            <td>
                                <a href="<?= base_url('parkir/keluar/' . $k['id_parkir']) ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Proses kendaraan keluar?')">
                                    <i class="bi bi-box-arrow-right"></i> Keluar
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
