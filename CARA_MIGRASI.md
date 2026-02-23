# Panduan Migrasi Database

## Langkah-langkah Migrasi

### 1. Backup Database Lama (Opsional)
Jika Anda sudah memiliki data, backup terlebih dahulu:
```bash
# Untuk MySQL/MariaDB
mysqldump -u [username] -p [nama_database] > backup_parkir.sql
```

### 2. Reset Database (Jika Diperlukan)
Jika ingin memulai dari awal:
```bash
php spark migrate:rollback
```

### 3. Jalankan Migrasi Baru
```bash
php spark migrate
```

Perintah ini akan:
- Membuat tabel `tb_kendaraan` (baru)
- Mengubah nama tabel `parkir` menjadi `tb_transaksi`
- Mengubah nama tabel `users` menjadi `tb_user`
- Mengubah nama tabel `tarif` menjadi `tb_tarif`
- Mengubah nama tabel `area_parkir` menjadi `tb_area_parkir`
- Mengubah nama tabel `log_aktivitas` menjadi `tb_log_aktivitas`
- Menyesuaikan struktur kolom sesuai ERD

### 4. Isi Data Awal
```bash
php spark db:seed InitialSeeder
```

Ini akan mengisi:
- 3 user (admin, petugas, owner)
- 2 tarif (motor: Rp 2.000/jam, mobil: Rp 5.000/jam)
- 2 area parkir (Area A: 50 slot, Area B: 30 slot)

### 5. Verifikasi
Cek apakah tabel sudah terbuat dengan benar:
```bash
php spark db:table tb_kendaraan
php spark db:table tb_transaksi
php spark db:table tb_user
php spark db:table tb_tarif
php spark db:table tb_area_parkir
php spark db:table tb_log_aktivitas
```

## Troubleshooting

### Error: Table already exists
Jika tabel sudah ada, rollback dulu:
```bash
php spark migrate:rollback
php spark migrate
```

### Error: Foreign key constraint
Pastikan urutan migrasi benar. Hapus semua tabel dan mulai dari awal:
```bash
php spark migrate:refresh
```

### Error: Cannot rename table
Pastikan tidak ada koneksi aktif ke database. Tutup semua aplikasi yang mengakses database.

## Perubahan Utama

### Nama Tabel
- `parkir` → `tb_transaksi`
- `users` → `tb_user`
- `tarif` → `tb_tarif`
- `area_parkir` → `tb_area_parkir`
- `log_aktivitas` → `tb_log_aktivitas`
- Tabel baru: `tb_kendaraan`

### Nama Kolom
**tb_transaksi:**
- `id` → `id_parkir`
- `biaya` → `biaya_total`
- `status`: 'parkir'/'keluar' → 'masuk'/'keluar'
- `area_parkir_id` → `id_area`
- `petugas_masuk_id` → `id_user`
- Kolom baru: `id_kendaraan`, `id_tarif`, `durasi_jam`
- Kolom dihapus: `plat_nomor`, `jenis_kendaraan`, `petugas_keluar_id`

**tb_user:**
- `id` → `id_user`
- `nama` → `nama_lengkap`
- Kolom baru: `status_aktif`
- Kolom dihapus: `created_at`

**tb_tarif:**
- `id` → `id_tarif`

**tb_area_parkir:**
- `id` → `id_area`
- Kolom baru: `terisi`

**tb_log_aktivitas:**
- `id` → `id_log`
- `user_id` → `id_user`
- `waktu` → `waktu_aktivitas`

## Catatan
- Semua model sudah disesuaikan dengan nama tabel dan kolom baru
- Tidak ada perubahan pada logika bisnis, hanya struktur database
- Sistem tetap berfungsi seperti sebelumnya
