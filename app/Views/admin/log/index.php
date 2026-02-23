<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h2 class="mb-4">Log Aktivitas</h2>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-sm">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Waktu</th>
                        <th>User</th>
                        <th>Role</th>
                        <th>Aktivitas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($logs as $log): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= date('d/m/Y H:i:s', strtotime($log['waktu_aktivitas'])) ?></td>
                        <td><?= $log['nama_lengkap'] ?></td>
                        <td>
                            <?php if ($log['role'] == 'admin'): ?>
                                <span class="badge bg-danger">Admin</span>
                            <?php elseif ($log['role'] == 'petugas'): ?>
                                <span class="badge bg-info">Petugas</span>
                            <?php else: ?>
                                <span class="badge bg-warning">Owner</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $log['aktivitas'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
