<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h2 class="mb-4">Riwayat Parkir</h2>

<div class="card shadow-sm">
    <div class="card-body">
        <?php if (empty($riwayat)): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Belum ada riwayat parkir.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover table-striped table-sm">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Plat Nomor</th>
                            <th>Jenis</th>
                            <th>Area</th>
                            <th>Masuk</th>
                            <th>Keluar</th>
                            <th>Durasi</th>
                            <th>Biaya</th>
                            <th>Petugas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1; 
                        $total_pendapatan = 0;
                        foreach ($riwayat as $r): 
                            $masuk = strtotime($r['waktu_masuk']);
                            $keluar = strtotime($r['waktu_keluar']);
                            $durasi = $r['durasi_jam'] ?? ceil(($keluar - $masuk) / 3600);
                            $total_pendapatan += $r['biaya_total'];
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><strong><?= esc($r['plat_nomor']) ?></strong></td>
                            <td>
                                <?php if ($r['jenis_kendaraan'] == 'motor'): ?>
                                    <span class="badge bg-info">Motor</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Mobil</span>
                                <?php endif; ?>
                            </td>
                            <td><?= $r['nama_area'] ?? '-' ?></td>
                            <td><?= date('d/m H:i', $masuk) ?></td>
                            <td><?= date('d/m H:i', $keluar) ?></td>
                            <td><?= $durasi ?> jam</td>
                            <td><strong>Rp <?= number_format($r['biaya_total'], 0, ',', '.') ?></strong></td>
                            <td><small><?= $r['petugas'] ?? '-' ?></small></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="7" class="text-end"><strong>Total Pendapatan:</strong></td>
                            <td colspan="2"><strong class="text-success">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
