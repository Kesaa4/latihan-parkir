# Sistem Parkir - Aplikasi Ujian SMK

Aplikasi manajemen parkir sederhana yang dibuat dengan CodeIgniter 4. Sistem ini dirancang khusus untuk ujian SMK dengan kode yang mudah dipahami dan struktur database yang jelas.

## Fitur Utama

### 1. Manajemen User (Admin)
- Tambah, edit, hapus user
- Atur role: Admin, Petugas, Owner
- Aktifkan/nonaktifkan user

### 2. Manajemen Tarif (Admin)
- Atur tarif parkir per jenis kendaraan
- Motor, Mobil, dan Lainnya

### 3. Manajemen Area Parkir (Admin)
- Tambah, edit, hapus area parkir
- Atur kapasitas per area
- Monitor slot terisi

### 4. Manajemen Kendaraan (Admin)
- Daftar kendaraan yang sering parkir
- Data: plat nomor, jenis, warna, pemilik

### 5. Transaksi Parkir (Petugas)
- Input kendaraan masuk
- Proses kendaraan keluar
- Hitung biaya otomatis
- Cetak struk parkir

### 6. Laporan (Owner)
- Rekap transaksi per periode
- Total pendapatan
- Jumlah kendaraan

### 7. Log Aktivitas (Admin)
- Catat semua aktivitas user
- Audit trail sistem

## Struktur Database

Sistem menggunakan 6 tabel utama:
1. `tb_kendaraan` - Data master kendaraan
2. `tb_transaksi` - Transaksi parkir masuk/keluar
3. `tb_tarif` - Tarif parkir per jenis kendaraan
4. `tb_user` - Data pengguna sistem
5. `tb_area_parkir` - Area parkir dan kapasitas
6. `tb_log_aktivitas` - Log aktivitas pengguna

Detail struktur database ada di file `STRUKTUR_DATABASE.md`

## Instalasi

### 1. Persiapan
```bash
# Clone atau copy project
# Pastikan PHP >= 7.4 dan MySQL/MariaDB sudah terinstall
```

### 2. Konfigurasi Database
Edit file `.env`:
```
database.default.hostname = localhost
database.default.database = parkir_db
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
```

### 3. Install Dependencies
```bash
composer install
```

### 4. Migrasi Database
```bash
php spark migrate
```

### 5. Isi Data Awal
```bash
php spark db:seed InitialSeeder
```

### 6. Jalankan Aplikasi
```bash
php spark serve
```

Buka browser: `http://localhost:8080`

## Login Default

Setelah seeder dijalankan:

| Role | Username | Password |
|------|----------|----------|
| Admin | admin | admin123 |
| Petugas | petugas | petugas123 |
| Owner | owner | owner123 |

## Hak Akses

| Fitur | Admin | Petugas | Owner |
|-------|:-----:|:-------:|:-----:|
| Login/Logout | ✓ | ✓ | ✓ |
| CRUD User | ✓ | - | - |
| CRUD Tarif | ✓ | - | - |
| CRUD Area Parkir | ✓ | - | - |
| CRUD Kendaraan | ✓ | - | - |
| Log Aktivitas | ✓ | - | - |
| Transaksi Parkir | - | ✓ | - |
| Cetak Struk | - | ✓ | - |
| Laporan Pendapatan | - | - | ✓ |

## Alur Kerja Sistem

### Kendaraan Masuk
1. Petugas login
2. Pilih menu "Parkir Masuk"
3. Input data kendaraan (plat nomor, jenis, area)
4. Sistem catat waktu masuk
5. Status: "masuk"

### Kendaraan Keluar
1. Petugas pilih kendaraan yang akan keluar
2. Sistem hitung durasi parkir
3. Sistem hitung biaya berdasarkan tarif
4. Cetak struk
5. Status berubah: "keluar"

### Perhitungan Biaya
```
Durasi (jam) = (Waktu Keluar - Waktu Masuk) / 3600
Biaya = Durasi × Tarif per Jam
```
Pembulatan ke atas (ceiling)

## Teknologi

- **Framework**: CodeIgniter 4
- **Database**: MySQL/MariaDB
- **Frontend**: Bootstrap 5
- **PHP**: >= 7.4

## File Penting

- `STRUKTUR_DATABASE.md` - Dokumentasi struktur database
- `CARA_MIGRASI.md` - Panduan migrasi database
- `README_SISTEM.md` - Dokumentasi sistem (file ini)

## Tips untuk Ujian SMK

1. **Pahami Alur**: Login → Dashboard → Fitur sesuai role
2. **Struktur MVC**: 
   - Model: `app/Models/`
   - View: `app/Views/`
   - Controller: `app/Controllers/`
3. **Database**: Lihat file migration di `app/Database/Migrations/`
4. **Routing**: Cek `app/Config/Routes.php`
5. **Authentication**: Filter di `app/Filters/AuthFilter.php`

## Troubleshooting

### Error 404
- Cek routing di `app/Config/Routes.php`
- Pastikan controller dan method ada

### Database Error
- Cek koneksi di `.env`
- Pastikan migrasi sudah dijalankan

### Login Gagal
- Cek data user di database
- Pastikan password di-hash dengan `password_hash()`

### Akses Ditolak
- Cek role user
- Lihat AuthFilter untuk aturan akses

## Pengembangan Lebih Lanjut

Fitur yang bisa ditambahkan:
- Export laporan ke PDF/Excel
- Notifikasi area parkir penuh
- Booking parkir online
- Integrasi payment gateway
- Dashboard statistik real-time
- QR Code untuk struk parkir

## Lisensi

Aplikasi ini dibuat untuk keperluan edukasi dan ujian SMK.

## Kontak

Jika ada pertanyaan, silakan hubungi pengajar atau pembimbing ujian.
