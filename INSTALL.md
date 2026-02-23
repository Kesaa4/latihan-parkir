# Panduan Instalasi Sistem Parkir

## Persyaratan
- PHP 8.1 atau lebih tinggi
- MySQL/MariaDB
- Composer

## Langkah Instalasi

### 1. Clone atau Download Project
```bash
cd /path/to/project
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Konfigurasi Database
Edit file `.env` dan sesuaikan konfigurasi database:
```
database.default.hostname = localhost
database.default.database = parkir_db
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
```

### 4. Buat Database
Buat database baru dengan nama `parkir_db` (atau sesuai konfigurasi di `.env`)

### 5. Jalankan Migration
```bash
php spark migrate
```

### 6. Jalankan Seeder (Data Awal)
```bash
php spark db:seed InitialSeeder
```

### 7. Jalankan Server
```bash
php spark serve
```

Akses aplikasi di: `http://localhost:8080`

## Akun Default

Setelah menjalankan seeder, Anda dapat login dengan akun berikut:

| Username | Password    | Role    |
|----------|-------------|---------|
| admin    | admin123    | Admin   |
| petugas  | petugas123  | Petugas |
| owner    | owner123    | Owner   |

## Fitur Berdasarkan Role

### Admin
- Login/Logout
- CRUD User
- CRUD Tarif Parkir
- CRUD Area Parkir
- CRUD Kendaraan (Input masuk/keluar)
- Akses Log Aktivitas

### Petugas
- Login/Logout
- Cetak Struk Parkir
- Transaksi (Input kendaraan masuk/keluar)

### Owner
- Login/Logout
- Rekap Transaksi sesuai waktu yang diminta (Laporan)

## Troubleshooting

Jika ada error saat migration, pastikan:
1. Database sudah dibuat
2. Konfigurasi `.env` sudah benar
3. PHP extension `mysqli` sudah aktif
4. Jalankan migration dengan urutan yang benar (sudah otomatis berdasarkan timestamp)
