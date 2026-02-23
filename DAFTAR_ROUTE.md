# Daftar Route Aplikasi Parkir

## Public Routes (Tanpa Login)

| Method | URL | Controller | Keterangan |
|--------|-----|------------|------------|
| GET | `/` | Auth::login | Redirect ke login |
| GET | `/auth/login` | Auth::login | Halaman login |
| POST | `/auth/processLogin` | Auth::processLogin | Proses login |
| GET | `/auth/logout` | Auth::logout | Logout |

## Dashboard (Semua Role)

| Method | URL | Controller | Keterangan |
|--------|-----|------------|------------|
| GET | `/dashboard` | Dashboard::index | Halaman dashboard |

## Parkir Routes (Admin & Petugas)

| Method | URL | Controller | Keterangan |
|--------|-----|------------|------------|
| GET | `/parkir` | Parkir::index | Daftar kendaraan parkir |
| GET | `/parkir/masuk` | Parkir::masuk | Form kendaraan masuk |
| POST | `/parkir/simpanMasuk` | Parkir::simpanMasuk | Simpan kendaraan masuk |
| GET | `/parkir/keluar/{id}` | Parkir::keluar | Proses kendaraan keluar |
| GET | `/parkir/riwayat` | Parkir::riwayat | Riwayat parkir |
| GET | `/parkir/struk/{id}` | Parkir::cetakStruk | Cetak struk parkir |
| GET | `/parkir/cetak/{id}` | Parkir::cetakStruk | Cetak struk parkir (alias) |

## Admin Routes - Users (Admin Only)

| Method | URL | Controller | Keterangan |
|--------|-----|------------|------------|
| GET | `/admin/users` | Admin\Users::index | Daftar user |
| GET | `/admin/users/create` | Admin\Users::create | Form tambah user |
| POST | `/admin/users/store` | Admin\Users::store | Simpan user baru |
| GET | `/admin/users/edit/{id}` | Admin\Users::edit | Form edit user |
| POST | `/admin/users/update/{id}` | Admin\Users::update | Update user |
| GET | `/admin/users/delete/{id}` | Admin\Users::delete | Hapus user |

## Admin Routes - Tarif (Admin Only)

| Method | URL | Controller | Keterangan |
|--------|-----|------------|------------|
| GET | `/admin/tarif` | Admin\Tarif::index | Daftar tarif |
| POST | `/admin/tarif/update/{id}` | Admin\Tarif::update | Update tarif |

## Admin Routes - Area Parkir (Admin Only)

| Method | URL | Controller | Keterangan |
|--------|-----|------------|------------|
| GET | `/admin/area` | Admin\AreaParkir::index | Daftar area parkir |
| GET | `/admin/area/create` | Admin\AreaParkir::create | Form tambah area |
| POST | `/admin/area/store` | Admin\AreaParkir::store | Simpan area baru |
| GET | `/admin/area/edit/{id}` | Admin\AreaParkir::edit | Form edit area |
| POST | `/admin/area/update/{id}` | Admin\AreaParkir::update | Update area |
| GET | `/admin/area/delete/{id}` | Admin\AreaParkir::delete | Hapus area |

## Admin Routes - Log Aktivitas (Admin Only)

| Method | URL | Controller | Keterangan |
|--------|-----|------------|------------|
| GET | `/admin/log` | Admin\LogAktivitas::index | Daftar log aktivitas |

## Owner Routes (Owner Only)

| Method | URL | Controller | Keterangan |
|--------|-----|------------|------------|
| GET | `/owner/laporan` | Owner\Laporan::index | Laporan pendapatan |

## Contoh Penggunaan

### 1. Login
```
URL: http://localhost:8080/auth/login
Method: GET
```

### 2. Proses Login
```
URL: http://localhost:8080/auth/processLogin
Method: POST
Data: username, password
```

### 3. Dashboard
```
URL: http://localhost:8080/dashboard
Method: GET
Auth: Required (semua role)
```

### 4. Input Kendaraan Masuk
```
URL: http://localhost:8080/parkir/masuk
Method: GET
Auth: Required (admin, petugas)
```

### 5. Simpan Kendaraan Masuk
```
URL: http://localhost:8080/parkir/simpanMasuk
Method: POST
Auth: Required (admin, petugas)
Data: plat_nomor, jenis_kendaraan, warna, pemilik, area_parkir_id
```

### 6. Proses Kendaraan Keluar
```
URL: http://localhost:8080/parkir/keluar/1
Method: GET
Auth: Required (admin, petugas)
```

### 7. Cetak Struk
```
URL: http://localhost:8080/parkir/struk/1
Method: GET
Auth: Required (admin, petugas)
```

### 8. Kelola User (Admin)
```
URL: http://localhost:8080/admin/users
Method: GET
Auth: Required (admin only)
```

### 9. Update Tarif (Admin)
```
URL: http://localhost:8080/admin/tarif
Method: GET
Auth: Required (admin only)
```

### 10. Laporan Pendapatan (Owner)
```
URL: http://localhost:8080/owner/laporan
Method: GET
Auth: Required (owner only)
Query: start_date, end_date (optional)
```

## Filter & Middleware

### Auth Filter
Semua route kecuali `/auth/*` memerlukan login.

### Role-Based Access
- **Admin**: Akses penuh ke semua fitur
- **Petugas**: Akses ke parkir dan dashboard
- **Owner**: Akses ke laporan dan dashboard

## Error Routes

| Error | Redirect | Keterangan |
|-------|----------|------------|
| 404 | - | Page not found |
| Unauthorized | `/auth/login` | Belum login |
| Forbidden | `/dashboard` | Akses ditolak (role tidak sesuai) |

## Testing Routes

Untuk test route, gunakan command:
```bash
php spark routes
```

Output akan menampilkan semua route yang terdaftar.

## Troubleshooting

### Error: 404 - Route not found

**Penyebab**: Route belum didefinisikan atau salah penulisan URL.

**Solusi**:
1. Cek file `app/Config/Routes.php`
2. Pastikan URL sesuai dengan yang didefinisikan
3. Cek method (GET/POST)
4. Jalankan `php spark routes` untuk melihat semua route

### Error: Redirect ke login terus

**Penyebab**: Session belum tersimpan atau filter auth bermasalah.

**Solusi**:
1. Cek apakah login berhasil
2. Cek session di browser (F12 > Application > Cookies)
3. Clear cache browser

### Error: Akses ditolak

**Penyebab**: Role user tidak sesuai dengan yang diizinkan di route.

**Solusi**:
1. Cek role user di database
2. Pastikan route filter sesuai dengan role user
3. Login dengan user yang memiliki akses

---

**Catatan**: Semua route sudah dikonfigurasi dengan benar dan siap digunakan.
