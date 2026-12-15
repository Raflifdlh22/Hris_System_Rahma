# HRIS & Attendance Management System (Hris_System_Rahma)

Aplikasi **Human Resource Information System (HRIS)** sederhana berbasis Laravel untuk mengelola data karyawan, absensi pegawai, dan pengajuan cuti dengan pembagian akses berdasarkan role.

> Proyek ini disiapkan sebagai portofolio. Jangan gunakan kredensial demo di lingkungan produksi.

## Fitur Utama

- **Autentikasi & profil pengguna** (Laravel Breeze)
- **Role-based access control** (Spatie Permission): Admin, HRD, Manager, Pegawai
- **Manajemen user & karyawan** (Admin)
- **Absensi pegawai** dengan pencatatan jam masuk, status (hadir/terlambat), lokasi (latitude/longitude), dan foto bukti
- **Monitoring absensi** harian/bulanan (Admin/Manager)
- **Pengajuan cuti** oleh pegawai
- **Approval cuti** oleh manager (setujui/tolak)
- **Export laporan PDF** (absensi & cuti)

## Tech Stack

- **Backend:** PHP 8.2+, Laravel 12
- **Auth scaffolding:** Laravel Breeze
- **Role/Permission:** spatie/laravel-permission
- **PDF export:** barryvdh/laravel-dompdf
- **Frontend tooling:** Vite, Tailwind CSS, Alpine.js
- **Database:** MySQL (default konfigurasi contoh), juga kompatibel dengan database lain yang didukung Laravel

## Struktur Role (ringkas)

- **Admin:** kelola user/karyawan, lihat data cuti, monitoring absensi, export laporan PDF
- **HRD:** kelola data karyawan, lihat data cuti
- **Manager:** approval cuti, monitoring absensi, export laporan PDF
- **Pegawai:** absen, ajukan & lihat cuti sendiri

## Prasyarat

Pastikan sudah terpasang:

- PHP >= 8.2
- Composer
- Node.js & npm
- MySQL/MariaDB (atau database lain sesuai konfigurasi)

## Instalasi Lokal

1. **Clone repository**
   ```bash
   git clone <url-repo-anda>
   cd Hris_app
   ```

2. **Install dependency PHP**
   ```bash
   composer install
   ```

3. **Install dependency frontend**
   ```bash
   npm install
   ```

4. **Siapkan file environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Atur konfigurasi database di `.env`**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=hris_app
   DB_USERNAME=your_db_username
   DB_PASSWORD=your_db_password
   ```

6. **Jalankan migrasi dan seeder**
   ```bash
   php artisan migrate --seed
   ```

7. **Build aset frontend (Vite)**
   ```bash
   npm run build
   ```
   Untuk mode pengembangan:
   ```bash
   npm run dev
   ```

8. **Jalankan aplikasi**
   ```bash
   php artisan serve
   ```
   Buka: `http://localhost:8000`

## Kredensial Demo (Seeder)

Seeder default (`DatabaseSeeder`) membuat akun demo berikut:

| Role    | Email              | Password  |
|---------|--------------------|-----------|
| Admin   | admin@gmail.com    | password  |
| Manager | manager@gmail.com  | password  |
| Pegawai | pegawai@gmail.com  | password  |

> **Catatan:** kredensial ini hanya untuk demo lokal/pengujian. Ganti password dan data akun sebelum deployment.

## Perintah Berguna

```bash
php artisan route:list      # melihat daftar route
php artisan test            # menjalankan test
php artisan migrate:fresh --seed
```

## Catatan Keamanan Sebelum Publish/Deploy

- Jangan pernah commit file `.env` atau secret/credential nyata.
- Gunakan `.env.example` hanya sebagai template nilai dummy.
- Ganti semua password demo setelah instalasi.
- Folder `vendor/`, `node_modules/`, dan `public/build/` tidak perlu di-commit (sudah diatur di `.gitignore`).

## Lisensi

Project ini dibuat untuk tujuan pembelajaran/portofolio.
