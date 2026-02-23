<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h2 class="mb-4">Laporan Pendapatan</h2>

<div class="card mb-4">
    <div class="card-body">
        <form method="get" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" name="start_date" class="form-control" value="<?= $start_date ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Tanggal Akhir</label>
                <input type="date" name="end_date" class="form-control" value="<?= $end_date ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">&nbsp;</label>
                <button type="submit" class="btn btn-primary d-block">
                    <i class="bi bi-search"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Ringkasan Pendapatan</h5>
            </div>
            <div class="card-body">
                <?php if (empty($laporan)): ?>
                    <div class="alert alert-info">Tidak ada data untuk periode ini.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Jumlah Transaksi</th>
                                    <th>Total Pendapatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $total_transaksi = 0;
                                $total_pendapatan = 0;
                                foreach ($laporan as $lap): 
                                    $total_transaksi += $lap['jumlah'];
                                    $total_pendapatan += $lap['total'];
                                ?>
                                <tr>
                                    <td><?= date('d/m/Y', strtotime($lap['tanggal'])) ?></td>
                                    <td><?= $lap['jumlah'] ?></td>
                                    <td>Rp <?= number_format($lap['total'], 0, ',', '.') ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td><strong>TOTAL</strong></td>
                                    <td><strong><?= $total_transaksi ?></strong></td>
                                    <td><strong class="text-success">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Detail Transaksi</h5>
    </div>
    <div class="card-body">
        <?php if (empty($riwayat)): ?>
            <div class="alert alert-info">Tidak ada transaksi untuk periode ini.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover table-sm">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Plat Nomor</th>
                            <th>Jenis</th>
                            <th>Area</th>
                            <th>Durasi</th>
                            <th>Biaya</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach ($riwayat as $r): 
                            $durasi = $r['durasi_jam'] ?? 0;
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($r['waktu_keluar'])) ?></td>
                            <td><?= $r['plat_nomor'] ?></td>
                            <td>
                                <?php if ($r['jenis_kendaraan'] == 'motor'): ?>
                                    <span class="badge bg-info">Motor</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Mobil</span>
                                <?php endif; ?>
                            </td>
                            <td><?= $r['nama_area'] ?? '-' ?></td>
                            <td><?= $durasi ?> jam</td>
                            <td>Rp <?= number_format($r['biaya_total'], 0, ',', '.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
