# SIMANIKA - Sistem Manajemen & Monitoring Kerja Praktek

Platform berbasis web untuk manajemen, pelaporan, dan monitoring tugas Kerja Praktek (KP) mahasiswa. Proyek ini dibangun menggunakan **Laravel 12**, **Filament v4**, dan **Vite**.

---

## Panduan Instalasi (Installation Guide)

Ikuti langkah-langkah di bawah ini untuk menjalankan proyek ini di lingkungan lokal (*development*) Anda.

### 1. Kloning Repositori
Clone repositori proyek ini ke komputer lokal Anda:
```bash
git clone <url-repositori-anda>
cd <nama-folder-proyek>
```

### 2. Instal Dependensi Backend (Composer)
Instal semua package PHP yang terdaftar di `composer.json` (termasuk Filament, DomPDF, MediaLibrary, dan Shield):
```bash
composer install
```

### 3. Instal Dependensi Frontend (NPM)
Instal package JavaScript untuk kompilasi aset menggunakan Vite:
```bash
npm install
```

### 4. Konfigurasi Lingkungan (.env)
Salin file `.env.example` menjadi `.env`:
```bash
cp .env.example .env
```
Buka file `.env` yang baru dibuat dan sesuaikan konfigurasi basis data Anda:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_anda
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Generate Application Key
Buat key enkripsi baru untuk aplikasi Laravel Anda:
```bash
php artisan key:generate
```

### 6. Jalankan Migrasi dan Database Seeding
Jalankan migrasi untuk membuat seluruh tabel basis data yang diperlukan:
```bash
php artisan migrate
```

### 7. Setup Filament Shield (Role & Permission)
Proyek ini menggunakan `filament-shield`. Jalankan perintah berikut untuk menginisialisasi *role* (seperti Admin, Dosen, Mahasiswa) dan *permission* bawaan:
```bash
php artisan shield:install
```
*Ikuti instruksi di terminal untuk membuat user Admin/Super Admin pertama Anda.*

### 8. Tautkan Media Storage
Proyek ini menggunakan `spatie/laravel-medialibrary`. Tautkan folder *storage* aplikasi agar file yang diunggah dapat diakses publik:
```bash
php artisan storage:link
```

---

## Cara Menjalankan Aplikasi

Aplikasi ini menggunakan integrasi server backend dan build tool frontend (Vite). Anda dapat menjalankannya secara bersamaan menggunakan perintah pintasan perintah berikut:

```bash
composer dev
```
*Perintah di atas akan otomatis menjalankan `php artisan serve`, `npm run dev`, `php artisan queue:listen`, dan `php artisan pail` sekaligus secara paralel.*

Aplikasi Anda kini dapat diakses melalui browser di alamat:
- **Aplikasi Utama:** `http://127.0.0.1:8000`
- **Dashboard Filament Admin:** `http://127.0.0`
