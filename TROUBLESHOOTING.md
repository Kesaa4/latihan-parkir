# Troubleshooting - Sistem Parkir

## Error yang Sudah Diperbaiki

### ✅ Error: Unknown column 'id_user' in 'field list'

**Penyebab**: Migration pertama tidak berhasil mengubah kolom `user_id` menjadi `id_user` di tabel `tb_log_aktivitas`.

**Solusi**: Sudah dibuat migration tambahan `2024-02-24-000002_fix_log_aktivitas.php` yang akan otomatis dijalankan saat `php spark migrate`.

**Cara Cek**:
```bash
php spark db:table tb_log_aktivitas
```

Pastikan kolom yang muncul adalah:
- `id_log` (bukan `id`)
- `id_user` (bukan `user_id`)
- `aktivitas`
- `waktu_aktivitas` (bukan `waktu`)

---

## Error Umum dan Solusinya

### 1. Error: Unknown column '[nama_kolom]'

**Penyebab**: Nama kolom lama masih digunakan di kode.

**Solusi**:
1. Cek nama kolom yang benar di database:
```bash
php spark db:table [nama_tabel]
```

2. Update kode yang masih menggunakan nama lama.

**Mapping Kolom**:
- `id` → `id_[nama_tabel]` (contoh: `id_user`, `id_parkir`)
- `nama` → `nama_lengkap` (di tb_user)
- `biaya` → `biaya_total` (di tb_transaksi)
- `user_id` → `id_user`
- `area_parkir_id` → `id_area`
- `petugas_masuk_id` → `id_user`
- `waktu` → `waktu_aktivitas` (di tb_log_aktivitas)

### 2. Error: Table '[nama_tabel]' doesn't exist

**Penyebab**: Migration belum dijalankan atau gagal.

**Solusi**:
```bash
# Cek status migration
php spark migrate:status

# Jalankan migration
php spark migrate

# Jika masih error, rollback dan migrate ulang
php spark migrate:rollback
php spark migrate
php spark db:seed InitialSeeder
```

### 3. Error: Cannot connect to database

**Penyebab**: Konfigurasi database salah atau MySQL belum jalan.

**Solusi**:
1. Pastikan MySQL/MariaDB sudah running
2. Cek file `.env`:
```env
database.default.hostname = localhost
database.default.database = parkir_db
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
```

3. Buat database jika belum ada:
```sql
CREATE DATABASE parkir_db;
```

### 4. Error: Undefined array key '[nama_kolom]'

**Penyebab**: View masih menggunakan nama kolom lama.

**Solusi**: Update view yang error. Contoh:
- `$user['nama']` → `$user['nama_lengkap']`
- `$parkir['biaya']` → `$parkir['biaya_total']`
- `$area['terisi']` → `$area['jumlah_terisi']` (dari hasil join)

### 5. Error: Call to undefined method

**Penyebab**: Method di model tidak ada atau salah nama.

**Solusi**: Cek method yang tersedia di model:
- `ParkirModel`: `getKendaraanParkir()`, `getRiwayat()`, `getLaporanPendapatan()`
- `UserModel`: `getUserByUsername()`
- `TarifModel`: `getTarifByJenis()`
- `AreaParkirModel`: `getAreaWithUsage()`
- `LogAktivitasModel`: `logActivity()`, `getLogWithUser()`

### 6. Halaman Blank / Error 500

**Penyebab**: Error di PHP yang tidak ditampilkan.

**Solusi**:
1. Cek log error di `writable/logs/log-[tanggal].log`
2. Aktifkan error display di `.env`:
```env
CI_ENVIRONMENT = development
```

3. Clear cache:
```bash
# Hapus folder writable/cache/*
```

### 7. Login Gagal

**Penyebab**: Data user belum ada atau password salah.

**Solusi**:
1. Cek data user:
```bash
php spark db:table tb_user
```

2. Jika kosong, jalankan seeder:
```bash
php spark db:seed InitialSeeder
```

3. Login dengan kredensial default:
   - Admin: `admin` / `admin123`
   - Petugas: `petugas` / `petugas123`
   - Owner: `owner` / `owner123`

### 8. Perhitungan Biaya Salah

**Penyebab**: Logika perhitungan atau data tarif salah.

**Solusi**:
1. Cek data tarif:
```bash
php spark db:table tb_tarif
```

2. Pastikan tarif sudah diisi dengan benar
3. Cek logika di `Parkir::keluar()`:
   - Durasi = ceiling((waktu_keluar - waktu_masuk) / 3600)
   - Biaya = Durasi × Tarif per Jam

### 9. Area Parkir Tidak Muncul

**Penyebab**: Data area parkir kosong.

**Solusi**:
```bash
# Cek data area
php spark db:table tb_area_parkir

# Jika kosong, jalankan seeder
php spark db:seed InitialSeeder
```

### 10. Struk Tidak Muncul

**Penyebab**: Data transaksi tidak lengkap atau query join salah.

**Solusi**:
1. Cek data transaksi:
```bash
php spark db:table tb_transaksi
```

2. Pastikan semua field terisi (id_kendaraan, id_tarif, durasi_jam, biaya_total)

---

## Cara Cek Database

### Cek Semua Tabel
```bash
php spark db:table tb_user
php spark db:table tb_kendaraan
php spark db:table tb_tarif
php spark db:table tb_area_parkir
php spark db:table tb_transaksi
php spark db:table tb_log_aktivitas
```

### Cek Status Migration
```bash
php spark migrate:status
```

### Reset Database (HATI-HATI: Hapus Semua Data!)
```bash
php spark migrate:rollback
php spark migrate
php spark db:seed InitialSeeder
```

---

## Testing Checklist

Setelah perbaikan, test fitur-fitur berikut:

### Login & Auth
- [ ] Login sebagai admin
- [ ] Login sebagai petugas
- [ ] Login sebagai owner
- [ ] Logout

### Admin
- [ ] Tambah user baru
- [ ] Edit user
- [ ] Update tarif
- [ ] Tambah area parkir
- [ ] Lihat log aktivitas

### Petugas
- [ ] Input kendaraan masuk
- [ ] Proses kendaraan keluar
- [ ] Cetak struk
- [ ] Lihat riwayat

### Owner
- [ ] Lihat laporan
- [ ] Filter per periode

### Dashboard
- [ ] Lihat statistik
- [ ] Lihat status area parkir

---

## Kontak Support

Jika masih ada masalah setelah mengikuti panduan ini:
1. Screenshot error yang muncul
2. Cek file log di `writable/logs/`
3. Hubungi pengajar/pembimbing dengan informasi error lengkap

---

## Versi Sistem

- CodeIgniter: 4.x
- PHP: >= 7.4
- MySQL/MariaDB: >= 5.7
- Database: parkir_db

---

**Status: ✅ Sistem Sudah Diperbaiki dan Siap Digunakan**
