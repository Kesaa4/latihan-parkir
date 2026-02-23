# Panduan Lengkap Sistem Parkir

## Langkah-langkah Instalasi dan Migrasi

### 1. Persiapan Awal

Pastikan sudah terinstall:
- PHP >= 7.4
- MySQL/MariaDB
- Composer
- Web server (Apache/Nginx) atau gunakan built-in PHP server

### 2. Konfigurasi Database

Edit file `.env` di root project:

```env
database.default.hostname = localhost
database.default.database = parkir_db
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
database.default.DBPrefix = 
```

### 3. Install Dependencies

```bash
composer install
```

### 4. Jalankan Migrasi Database

```bash
php spark migrate
```

Perintah ini akan:
- Membuat tabel `tb_kendaraan`
- Membuat tabel `tb_transaksi`
- Membuat tabel `tb_user`
- Membuat tabel `tb_tarif`
- Membuat tabel `tb_area_parkir`
- Membuat tabel `tb_log_aktivitas`

### 5. Isi Data Awal (Seeder)

```bash
php spark db:seed InitialSeeder
```

Ini akan mengisi:
- 3 user (admin, petugas, owner)
- 2 tarif (motor: Rp 2.000/jam, mobil: Rp 5.000/jam)
- 2 area parkir (Area A: 50 slot, Area B: 30 slot)

### 6. Jalankan Aplikasi

```bash
php spark serve
```

Buka browser: `http://localhost:8080`

## Login Default

| Role | Username | Password |
|------|----------|----------|
| Admin | admin | admin123 |
| Petugas | petugas | petugas123 |
| Owner | owner | owner123 |

## Troubleshooting

### Error: Unknown column

Jika muncul error "Unknown column", berarti ada nama kolom lama yang masih digunakan. Solusi:

1. Rollback semua migration:
```bash
php spark migrate:rollback
```

2. Jalankan ulang migration:
```bash
php spark migrate
```

3. Isi data awal:
```bash
php spark db:seed InitialSeeder
```

### Error: Table already exists

Jika tabel sudah ada dari instalasi sebelumnya:

```bash
php spark migrate:refresh
php spark db:seed InitialSeeder
```

**PERINGATAN**: Perintah ini akan menghapus semua data!

### Error: Cannot connect to database

Cek konfigurasi di file `.env`:
- Pastikan hostname benar (biasanya `localhost`)
- Pastikan username dan password MySQL benar
- Pastikan database sudah dibuat

Buat database manual jika belum ada:
```sql
CREATE DATABASE parkir_db;
```

### Error: Composer not found

Install Composer terlebih dahulu:
- Windows: Download dari https://getcomposer.org/
- Linux/Mac: 
```bash
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

## Struktur Database Baru

### Perubahan Nama Tabel

| Tabel Lama | Tabel Baru |
|------------|------------|
| parkir | tb_transaksi |
| users | tb_user |
| tarif | tb_tarif |
| area_parkir | tb_area_parkir |
| log_aktivitas | tb_log_aktivitas |
| - | tb_kendaraan (baru) |

### Perubahan Nama Kolom

**tb_transaksi:**
- `id` → `id_parkir`
- `biaya` → `biaya_total`
- `status`: 'parkir' → 'masuk', 'keluar' tetap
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

## Fitur Sistem

### 1. Admin
- Kelola User (CRUD)
- Kelola Tarif Parkir
- Kelola Area Parkir (CRUD)
- Kelola Kendaraan (CRUD)
- Lihat Log Aktivitas

### 2. Petugas
- Input Kendaraan Masuk
- Proses Kendaraan Keluar
- Cetak Struk Parkir
- Lihat Riwayat Parkir

### 3. Owner
- Lihat Laporan Pendapatan
- Filter Laporan per Periode
- Lihat Detail Transaksi

## Alur Penggunaan

### Kendaraan Masuk (Petugas)

1. Login sebagai petugas
2. Klik menu "Parkir" → "Kendaraan Masuk"
3. Isi form:
   - Plat Nomor (wajib)
   - Jenis Kendaraan (wajib)
   - Warna (opsional)
   - Nama Pemilik (opsional)
   - Area Parkir (wajib)
4. Klik "Simpan"
5. Sistem akan:
   - Cek apakah kendaraan sudah terdaftar
   - Jika belum, buat data kendaraan baru
   - Buat transaksi baru dengan status "masuk"
   - Catat waktu masuk
   - Update jumlah terisi di area parkir

### Kendaraan Keluar (Petugas)

1. Klik menu "Parkir"
2. Pada daftar kendaraan yang parkir, klik tombol "Keluar"
3. Sistem akan:
   - Hitung durasi parkir (pembulatan ke atas)
   - Ambil tarif sesuai jenis kendaraan
   - Hitung biaya total (durasi × tarif)
   - Update status menjadi "keluar"
   - Catat waktu keluar
   - Update jumlah terisi di area parkir
4. Struk parkir akan otomatis muncul dan siap dicetak

### Kelola Tarif (Admin)

1. Login sebagai admin
2. Klik menu "Admin" → "Tarif Parkir"
3. Edit tarif per jam untuk setiap jenis kendaraan
4. Klik "Update Tarif"

### Kelola Area Parkir (Admin)

1. Login sebagai admin
2. Klik menu "Admin" → "Area Parkir"
3. Untuk tambah area baru:
   - Klik "Tambah Area"
   - Isi nama area dan kapasitas
   - Klik "Simpan"
4. Untuk edit area:
   - Klik tombol edit (pensil)
   - Ubah data
   - Klik "Simpan"

### Kelola User (Admin)

1. Login sebagai admin
2. Klik menu "Admin" → "Kelola User"
3. Untuk tambah user:
   - Klik "Tambah User"
   - Isi username, password, nama, dan role
   - Klik "Simpan"
4. Untuk edit user:
   - Klik tombol edit
   - Ubah data (password opsional)
   - Klik "Simpan"

### Lihat Laporan (Owner)

1. Login sebagai owner
2. Klik menu "Laporan"
3. Pilih tanggal mulai dan tanggal akhir
4. Klik "Filter"
5. Sistem akan menampilkan:
   - Ringkasan pendapatan per hari
   - Total transaksi
   - Total pendapatan
   - Detail transaksi

## Tips untuk Ujian SMK

1. **Pahami Alur Data**:
   - Kendaraan → Transaksi → Tarif → Biaya
   - User → Log Aktivitas
   - Area Parkir → Kapasitas

2. **Struktur MVC**:
   - Model: Interaksi dengan database
   - View: Tampilan HTML
   - Controller: Logika bisnis

3. **File Penting**:
   - Routes: `app/Config/Routes.php`
   - Models: `app/Models/`
   - Controllers: `app/Controllers/`
   - Views: `app/Views/`
   - Migrations: `app/Database/Migrations/`

4. **Debugging**:
   - Cek error di browser console
   - Lihat log di `writable/logs/`
   - Gunakan `var_dump()` atau `dd()` untuk debug

5. **Testing**:
   - Test semua fitur sesuai role
   - Cek perhitungan biaya parkir
   - Pastikan log aktivitas tercatat

## Kontak

Jika ada pertanyaan atau kendala, hubungi pengajar atau pembimbing ujian.

---

**Selamat mengerjakan ujian! Semoga sukses!** 🚀
