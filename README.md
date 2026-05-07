# SI-GIZI — Sistem Informasi Monitoring Gizi Siswa

Aplikasi web berbasis Laravel untuk memantau dan mengelola status gizi siswa di sekolah dasar. Dilengkapi dengan sistem early warning, grafik tren gizi, dan dashboard multi-role.

## 📋 Fitur Utama

### 👨‍💼 Admin
- **Dashboard** — Statistik gizi, grafik tren, distribusi status gizi, dan alert early warning
- **Manajemen Kelas & Siswa** — CRUD data master dengan pencarian dan filter
- **Pengukuran Fisik** — Input BB/TB, hitung IMT otomatis + status gizi berdasarkan standar WHO
- **Presensi Makan** — Pencatatan harian status makan siswa
- **Katalog Menu & Jadwal Makan** — Kelola menu dan jadwal makan mingguan
- **Riwayat Kesehatan** — Data alergi, penyakit, dan catatan khusus per siswa
- **Manajemen User** — Buat dan kelola akun guru & orang tua
- **Early Warning System** — Deteksi otomatis siswa dengan BB turun 2 bulan berturut-turut

### 👩‍🏫 Guru
- Input data pengukuran fisik siswa
- Input presensi makan harian
- Lihat daftar kelas dan siswa

### 👨‍👩‍👧 Orang Tua
- Dashboard anak (BB, TB, IMT, status gizi)
- Grafik pertumbuhan berat badan & tinggi badan
- Riwayat presensi makan anak

## 🛠️ Tech Stack

- **Framework:** Laravel 12.x
- **PHP:** 8.2+
- **Database:** MySQL
- **Frontend:** Bootstrap 5.3, Chart.js 4, Bootstrap Icons
- **Auth:** Laravel Breeze

## 🚀 Instalasi

### Prasyarat
- PHP >= 8.2 with extensions: pdo_mysql, mbstring, xml, bcmath
- Composer
- MySQL / MariaDB
- XAMPP / Laragon (opsional)

### Langkah Instalasi

```bash
# 1. Clone repository
git clone <repo-url> SI-GIZI
cd SI-GIZI

# 2. Install dependencies
composer install

# 3. Copy .env
cp .env.example .env  # Linux/Mac
copy .env.example .env  # Windows

# 4. Generate app key
php artisan key:generate

# 5. Setup database
# Buat database `si_gizi` di MySQL, lalu sesuaikan .env:
# DB_DATABASE=si_gizi
# DB_USERNAME=root
# DB_PASSWORD=

# 6. Jalankan migrasi + seeder
php artisan migrate:fresh --seed

# 7. Jalankan server
php artisan serve
```

Aplikasi bisa diakses di `http://localhost:8000`

## 👤 Akun Demo

| Role        | Email                | Password |
|-------------|----------------------|----------|
| Admin       | admin@sigizi.test    | password |
| Guru        | guru1@sigizi.test    | password |
| Orang Tua   | ortu1@sigizi.test    | password |

## 📁 Struktur Proyek

```
app/
├── Http/Controllers/
│   ├── DashboardController.php     # Dashboard 3 role
│   ├── SiswaController.php         # CRUD siswa
│   ├── KelasController.php         # CRUD kelas
│   ├── PengukuranFisikController.php  # Input pengukuran
│   ├── PresensiMakanController.php    # Input presensi
│   ├── KatalogMenuController.php      # CRUD katalog menu
│   ├── JadwalMakanController.php      # CRUD jadwal makan
│   ├── RiwayatKesehatanController.php # Riwayat kesehatan siswa
│   └── UserController.php            # Manajemen user
├── Http/Requests/                  # Form Request validation
├── Models/                         # Eloquent models
│   ├── Siswa.php
│   ├── PengukuranFisik.php         # hitungIMT()
│   └── StandarGizi.php             # tentukanStatusGizi()
resources/views/
├── layouts/app-main.blade.php      # Layout utama + sidebar
├── dashboard/                      # Dashboard per role
├── siswa/                          # CRUD siswa views
├── kelas/                          # CRUD kelas views
├── pengukuran/                     # Pengukuran views
├── presensi/                       # Presensi views
├── menu/                           # Katalog menu views
├── jadwal/                         # Jadwal makan views
├── users/                          # User management views
└── riwayat-kesehatan/              # Riwayat kesehatan form
```

## 📊 Standar Gizi

Aplikasi menggunakan **WHO Growth Reference (5-19 tahun)** — indeks IMT menurut Umur (IMT/U) untuk menentukan status gizi siswa secara otomatis berdasarkan Z-Score:

| Z-Score         | Status          |
|-----------------|-----------------|
| < -3 SD         | Gizi Buruk      |
| -3 SD s/d -2 SD | Gizi Kurang     |
| -2 SD s/d +1 SD | Gizi Baik       |
| +1 SD s/d +2 SD | Gizi Lebih      |
| > +2 SD         | Obesitas        |

## 📄 Lisensi

Proyek ini dibuat untuk keperluan akademik.
