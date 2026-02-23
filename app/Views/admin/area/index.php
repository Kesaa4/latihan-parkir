<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Kelola Area Parkir</h2>
    <a href="<?= base_url('admin/area/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Area
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Area</th>
                        <th>Kapasitas</th>
                        <th>Terisi</th>
                        <th>Tersedia</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($area as $a): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><strong><?= $a['nama_area'] ?></strong></td>
                        <td><?= $a['kapasitas'] ?></td>
                        <td><?= $a['jumlah_terisi'] ?></td>
                        <td><?= $a['kapasitas'] - $a['jumlah_terisi'] ?></td>
                        <td>
                            <a href="<?= base_url('admin/area/edit/' . $a['id_area']) ?>" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="<?= base_url('admin/area/delete/' . $a['id_area']) ?>" 
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Yakin hapus area ini?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
