# Struktur Database Aplikasi Parkir

## Skema Database

Aplikasi ini menggunakan 6 tabel utama sesuai dengan ERD yang telah ditentukan:

### 1. tb_kendaraan
Menyimpan data master kendaraan yang terdaftar.

| Field | Type | Keterangan |
|-------|------|------------|
| id_kendaraan | INT(11) PK | ID kendaraan (auto increment) |
| plat_nomor | VARCHAR(15) | Nomor plat kendaraan |
| jenis_kendaraan | VARCHAR(20) | Jenis kendaraan (motor/mobil/lainnya) |
| warna | VARCHAR(20) | Warna kendaraan |
| pemilik | VARCHAR(100) | Nama pemilik kendaraan |
| id_user | INT(11) FK | ID user yang mendaftarkan |

### 2. tb_transaksi
Menyimpan data transaksi parkir (masuk dan keluar).

| Field | Type | Keterangan |
|-------|------|------------|
| id_parkir | INT(11) PK | ID transaksi parkir (auto increment) |
| id_kendaraan | INT(11) FK | ID kendaraan |
| waktu_masuk | DATETIME | Waktu kendaraan masuk |
| waktu_keluar | DATETIME | Waktu kendaraan keluar |
| id_tarif | INT(11) FK | ID tarif yang digunakan |
| durasi_jam | INT(5) | Durasi parkir dalam jam |
| biaya_total | DECIMAL(10,0) | Total biaya parkir |
| status | ENUM('masuk','keluar') | Status parkir |
| id_user | INT(11) FK | ID petugas yang melayani |
| id_area | INT(11) FK | ID area parkir |

### 3. tb_tarif
Menyimpan data tarif parkir per jenis kendaraan.

| Field | Type | Keterangan |
|-------|------|------------|
| id_tarif | INT(11) PK | ID tarif (auto increment) |
| jenis_kendaraan | ENUM('motor','mobil','lainnya') | Jenis kendaraan |
| tarif_per_jam | DECIMAL(10,0) | Tarif per jam |

### 4. tb_user
Menyimpan data pengguna sistem.

| Field | Type | Keterangan |
|-------|------|------------|
| id_user | INT(11) PK | ID user (auto increment) |
| nama_lengkap | VARCHAR(50) | Nama lengkap user |
| username | VARCHAR(50) | Username untuk login |
| password | VARCHAR(100) | Password (hashed) |
| role | ENUM('admin','petugas','owner') | Role user |
| status_aktif | TINYINT(1) | Status aktif user (1=aktif, 0=nonaktif) |

### 5. tb_area_parkir
Menyimpan data area parkir.

| Field | Type | Keterangan |
|-------|------|------------|
| id_area | INT(11) PK | ID area (auto increment) |
| nama_area | VARCHAR(50) | Nama area parkir |
| kapasitas | INT(5) | Kapasitas maksimal |
| terisi | INT(5) | Jumlah slot terisi |

### 6. tb_log_aktivitas
Menyimpan log aktivitas pengguna.

| Field | Type | Keterangan |
|-------|------|------------|
| id_log | INT(11) PK | ID log (auto increment) |
| id_user | INT(11) FK | ID user yang melakukan aktivitas |
| aktivitas | VARCHAR(100) | Deskripsi aktivitas |
| waktu_aktivitas | DATETIME | Waktu aktivitas dilakukan |

## Relasi Antar Tabel

1. **tb_kendaraan** → **tb_user**: Many to One (id_user)
2. **tb_transaksi** → **tb_kendaraan**: Many to One (id_kendaraan)
3. **tb_transaksi** → **tb_tarif**: Many to One (id_tarif)
4. **tb_transaksi** → **tb_user**: Many to One (id_user)
5. **tb_transaksi** → **tb_area_parkir**: Many to One (id_area)
6. **tb_log_aktivitas** → **tb_user**: Many to One (id_user)

## Hak Akses Fitur

| Fitur | Admin | Petugas | Owner |
|-------|-------|---------|-------|
| Login | ✓ | ✓ | ✓ |
| Logout | ✓ | ✓ | ✓ |
| CRUD User | ✓ | - | - |
| CRUD Tarif Parkir | ✓ | - | - |
| CRUD Area Parkir | ✓ | - | - |
| CRUD Kendaraan | ✓ | - | - |
| Akses Log Aktivitas | ✓ | - | - |
| Cetak struk parkir | - | ✓ | - |
| Transaksi | - | ✓ | - |
| Rekap transaksi sesuai waktu | - | - | ✓ |

## Cara Migrasi Database

1. Jalankan migrasi untuk membuat struktur database baru:
```bash
php spark migrate
```

2. Jalankan seeder untuk mengisi data awal:
```bash
php spark db:seed InitialSeeder
```

## Data Login Default

Setelah menjalankan seeder, gunakan kredensial berikut:

- **Admin**: username: `admin`, password: `admin123`
- **Petugas**: username: `petugas`, password: `petugas123`
- **Owner**: username: `owner`, password: `owner123`

## Catatan Penting

- Struktur database ini dirancang sederhana namun lengkap untuk ujian SMK
- Semua relasi menggunakan foreign key untuk menjaga integritas data
- Password disimpan dalam bentuk hash menggunakan `password_hash()`
- Sistem menggunakan role-based access control (RBAC) untuk membatasi akses fitur
