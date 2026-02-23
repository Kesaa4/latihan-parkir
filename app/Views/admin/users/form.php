<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><?= isset($user) ? 'Edit User' : 'Tambah User' ?></h5>
            </div>
            <div class="card-body">
                <form action="<?= isset($user) ? base_url('admin/users/update/' . $user['id_user']) : base_url('admin/users/store') ?>" method="post">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" value="<?= $user['username'] ?? '' ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password <?= isset($user) ? '(Kosongkan jika tidak diubah)' : '' ?></label>
                        <input type="password" name="password" class="form-control" <?= !isset($user) ? 'required' : '' ?>>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="<?= $user['nama_lengkap'] ?? '' ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select" required>
                            <option value="">-- Pilih Role --</option>
                            <option value="admin" <?= isset($user) && $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                            <option value="petugas" <?= isset($user) && $user['role'] == 'petugas' ? 'selected' : '' ?>>Petugas</option>
                            <option value="owner" <?= isset($user) && $user['role'] == 'owner' ? 'selected' : '' ?>>Owner</option>
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="<?= base_url('admin/users') ?>" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
