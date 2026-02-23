<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h2 class="mb-4">Kelola Tarif Parkir</h2>

<div class="row">
    <?php foreach ($tarif as $t): ?>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5><?= ucfirst($t['jenis_kendaraan']) ?></h5>
            </div>
            <div class="card-body">
                <form action="<?= base_url('admin/tarif/update/' . $t['id_tarif']) ?>" method="post">
                    <div class="mb-3">
                        <label class="form-label">Tarif Per Jam</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="tarif_per_jam" class="form-control" value="<?= $t['tarif_per_jam'] ?>" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save"></i> Update Tarif
                    </button>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?= $this->endSection() ?>
