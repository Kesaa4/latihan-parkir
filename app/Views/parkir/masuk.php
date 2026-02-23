<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-box-arrow-in-right"></i> Form Kendaraan Masuk</h5>
            </div>
            <div class="card-body">
                <form action="<?= base_url('parkir/simpanMasuk') ?>" method="post">
                    <div class="mb-3">
                        <label for="plat_nomor" class="form-label">Plat Nomor</label>
                        <input type="text" 
                               class="form-control" 
                               id="plat_nomor" 
                               name="plat_nomor" 
                               placeholder="B 1234 XYZ" 
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="jenis_kendaraan" class="form-label">Jenis Kendaraan</label>
                        <select class="form-select" id="jenis_kendaraan" name="jenis_kendaraan" required>
                            <option value="">-- Pilih Jenis Kendaraan --</option>
                            <option value="motor">Motor</option>
                            <option value="mobil">Mobil</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="warna" class="form-label">Warna (Opsional)</label>
                        <input type="text" 
                               class="form-control" 
                               id="warna" 
                               name="warna" 
                               placeholder="Hitam, Putih, dll">
                    </div>
                    
                    <div class="mb-3">
                        <label for="pemilik" class="form-label">Nama Pemilik (Opsional)</label>
                        <input type="text" 
                               class="form-control" 
                               id="pemilik" 
                               name="pemilik" 
                               placeholder="Nama pemilik kendaraan">
                    </div>

                    <div class="mb-3">
                        <label for="area_parkir_id" class="form-label">Area Parkir</label>
                        <select class="form-select" id="area_parkir_id" name="area_parkir_id" required>
                            <option value="">-- Pilih Area Parkir --</option>
                            <?php foreach ($area as $a): ?>
                                <?php 
                                    $tersedia = $a['kapasitas'] - $a['jumlah_terisi'];
                                    $disabled = $tersedia <= 0 ? 'disabled' : '';
                                ?>
                                <option value="<?= $a['id_area'] ?>" <?= $disabled ?>>
                                    <?= $a['nama_area'] ?> (Tersedia: <?= $tersedia ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?= base_url('parkir') ?>" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-save"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
