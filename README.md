# SIDAMA — Sistem Informasi Data Mahasiswa

**Tugas UAS Pemrograman Perangkat Bergerak | NIM: C030324002**

SIDAMA adalah sistem pengelolaan data mahasiswa dengan backend Laravel 11 (web admin + REST API) dan aplikasi mobile Flutter.

## Struktur Proyek

```
uas-ppb-c030324002/
├── uas-ppb-c030324002-backend/   # Laravel 11 (Web + API)
├── uas_ppb_c030324002_mobile/    # Flutter Mobile App
└── PRD_Improved_SistemDataMahasiswa.md
```

## Akun Demo (setelah seed)

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@poliban.ac.id | password123 |
| Petugas | petugas@poliban.ac.id | password123 |
| Mobile User | mahasiswa@poliban.ac.id | password123 |

## Menjalankan Backend (Laragon)

1. Buat database MySQL: `db-uas-ppb-c030324002`
2. Salin `.env.example` ke `.env` dan sesuaikan koneksi database
3. Jalankan perintah berikut di folder `uas-ppb-c030324002-backend`:

```bash
composer install
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan serve
```

Backend web: http://localhost:8000  
API base URL: http://localhost:8000/api

## Menjalankan Mobile (Flutter)

Di folder `uas_ppb_c030324002_mobile`:

```bash
flutter pub get
flutter run
```

**Penting — sesuaikan `baseUrl` di `lib/services/api_service.dart`:**

| Platform | Base URL |
|----------|----------|
| Flutter Web / Chrome | `http://localhost:8000/api` |
| Android Emulator | `http://10.0.2.2:8000/api` |
| HP fisik (WiFi sama) | `http://<IP-komputer>:8000/api` |

## Fitur

### Web (Admin/Petugas)
- Login/logout session
- Dashboard statistik (total mahasiswa, user, gender)
- CRUD data mahasiswa + pencarian
- Manajemen pengguna (khusus admin)

### API (Sanctum Token)
- Login/logout
- CRUD mahasiswa + pagination & search
- Profil user (lihat, edit nama, ganti password)

### Mobile Flutter
- Splash screen + auto-login via token
- Daftar mahasiswa + pencarian + pull-to-refresh
- Detail mahasiswa lengkap
- Profil user (edit nama, ganti password, logout)

## Tech Stack

- Laravel 13 + MySQL + Sanctum
- Flutter (Dart 3.x) + http + shared_preferences
