<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><?= isset($area) ? 'Edit Area Parkir' : 'Tambah Area Parkir' ?></h5>
            </div>
            <div class="card-body">
                <form action="<?= isset($area) ? base_url('admin/area/update/' . $area['id_area']) : base_url('admin/area/store') ?>" method="post">
                    <div class="mb-3">
                        <label class="form-label">Nama Area</label>
                        <input type="text" name="nama_area" class="form-control" value="<?= $area['nama_area'] ?? '' ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kapasitas</label>
                        <input type="number" name="kapasitas" class="form-control" value="<?= $area['kapasitas'] ?? '' ?>" required>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="<?= base_url('admin/area') ?>" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
