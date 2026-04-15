# 🚀 PANDUAN LENGKAP MENJALANKAN APLIKASI - STEP BY STEP

## ⚠️ MASALAH: Resources Tidak Bisa Dibuka

**Root Cause:** Database tidak tersetting, database belum di-migrate, atau Vite belum berjalan.

---

## 📌 PRASYARAT (Pastikan Sudah Ada)

- ✅ XAMPP running (Apache + MySQL)
- ✅ PHP 8.1+ (`php -v`)
- ✅ Composer installed (`composer -v`)
- ✅ Node.js & NPM (`node -v`, `npm -v`)

---

## 🔥 LANGKAH PERTAMA - Setup & Konfigurasi

### STEP 1: Buka Folder Project
```bash
cd c:\xampp\htdocs\API\tugas-api
```

### STEP 2: Setup File Konfigurasi (.env)
```bash
# Jika belum ada .env file:
copy .env.example .env

# Generate encryption key
php artisan key:generate
```

### STEP 3: Edit File `.env` - Konfigurasi Database

**Buka file `.env` dengan editor, cari dan sesuaikan bagian database:**

```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tugas_api
DB_USERNAME=root
DB_PASSWORD=
```

> **Pastikan:**
> - DB_HOST = `127.0.0.1` (localhost) ✅
> - DB_PORT = `3306` (default MySQL) ✅
> - DB_USERNAME = `root` (default XAMPP) ✅
> - DB_PASSWORD = kosong (jika XAMPP default) ✅

---

## 🗄️ LANGKAH KEDUA - Setup Database

### STEP 4: Buat Database Baru di MySQL

**Option A - Pakai phpMyAdmin (Mudah):**
1. Buka http://localhost/phpmyadmin
2. Klik "New" di sidebar kiri
3. Database name: `tugas_api`
4. Collation: `utf8mb4_unicode_ci`
5. Klik "Create"

**Option B - Pakai Command MySQL:**
```bash
mysql -u root -p
CREATE DATABASE tugas_api CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

### STEP 5: Jalankan Database Migrations

Terminal baru, jalankan:
```bash
php artisan migrate
```

**Expected Output:**
```
Migrating: 2014_10_12_000000_create_users_table
Migrated:  2014_10_12_000000_create_users_table
Migrating: 2014_10_12_100000_create_password_reset_tokens_table
Migrated:  2014_10_12_100000_create_password_reset_tokens_table
Migrating: 2026_04_15_034608_create_mahasiswas_table
Migrated:  2026_04_15_034608_create_mahasiswas_table
...
```

### STEP 6: (Optional) Seed Dummy Data
```bash
php artisan db:seed --class=MahasiswaSeeder
```

---

## 📦 LANGKAH KETIGA - Install Dependencies

### STEP 7: Install PHP Dependencies
```bash
composer install
```

### STEP 8: Install JavaScript Dependencies
```bash
npm install
```

---

## 🎨 LANGKAH KEEMPAT - Jalankan Project

**Sekarang buka 2 terminal /tab berbeda** untuk menjalankan:

### TERMINAL 1 - Vite Asset Server (Development Assets)
```bash
npm run dev
```

**Output akan terlihat:**
```
  VITE v5.0.0  ready in 156 ms

  ➜  Local:   http://localhost:5173/
  ➜  press h to show help
```
**❌ JANGAN TUTUP TERMINAL INI!**

---

### TERMINAL 2 - Laravel PHP Server (Application Server)
```bash
php artisan serve
```

**Output akan terlihat:**
```
   INFO  Server running on [http://127.0.0.1:8000].

  Press Ctrl+C to quit
```

---

## ✅ AKSES APLIKASI

**Buka Browser dan masuk ke:**
```
http://localhost:8000
```

Sekarang Anda akan melihat halaman Login dengan design yang bagus! 🎉

---

## 📋 Fitur Yang Tersedia

1. **📊 Lihat Data Mahasiswa** - http://localhost:8000/mahasiswa
2. **➕ Tambah Mahasiswa** - http://localhost:8000/mahasiswa/create
3. **✏️ Edit Data** - Klik tombol Edit di tabel
4. **🗑️ Hapus Data** - Klik tombol Hapus di tabel
5. **🔍 Cari Nama** - Search box di halaman daftar

---

## ⚠️ TROUBLESHOOTING COMMON ERRORS

### ❌ Error: "SQLSTATE[HY000]: General error: 1030"
**Solusi:**
```bash
php artisan migrate:fresh
# atau kalau ada seeder:
php artisan migrate:fresh --seed
```

### ❌ Error: "Connection refused" / "No such file or directory"
**Pastikan:**
- ✅ MySQL sudah running di XAMPP
- ✅ Database sudah dibuat
- ✅ File `.env` DB_HOST benar

Cek connection:
```bash
php artisan tinker
>>> DB::connection()->getPdo();
# Jika berhasil, tidak ada error
```

### ❌ Error: "npm: command not found"
**Solusi:** Install Node.js dari https://nodejs.org/

### ❌ Error: "Call to undefined class Http"
**Solusi:**
```bash
composer require guzzlehttp/guzzle
```

### ❌ Port 8000 sudah terpakai
**Ganti port:**
```bash
php artisan serve --port=8001
```

### ❌ Port 5173 sudah terpakai
**Ganti port:**
```bash
npm run dev -- --port 5174
```

### ❌ Assets tidak loading (CSS/JS kosong)
**Cek:**
1. Terminal Vite masih berjalan? (Terminal 1)
2. Buka browser console (F12), cek error
3. Coba hard refresh: `Ctrl + Shift + R`

---

## 📊 STRUKTUR API YG DIGUNAKAN

Controller menggunakan API endpoints:

| Method | Endpoint | Fungsi |
|--------|----------|--------|
| GET | `/api/mahasiswa` | List semua + search |
| POST | `/api/mahasiswa` | Tambah mahasiswa |
| GET | `/api/mahasiswa/{nim}` | Detail mahasiswa |
| PUT | `/api/mahasiswa/{nim}` | Update mahasiswa |
| DELETE | `/api/mahasiswa/{nim}` | Hapus mahasiswa |

API ini sudah ada di `routes/api.php` dan di-handle oleh `App\Http\Controllers\Api\MahasiswaController`

---

## 🎯 RINGKAS PERINTAH UNTUK DIJALANKAN

```bash
# 1. Masuk folder
cd c:\xampp\htdocs\API\tugas-api

# 2. Setup env (jika belum)
copy .env.example .env
php artisan key:generate

# 3. Edit .env - sesuaikan database

# 4. Buat database di phpMyAdmin atau MySQL CLI:
CREATE DATABASE tugas_api CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# 5. Migrate database
php artisan migrate

# 6. Install dependencies
composer install
npm install

# 7. Jalankan (2 TERMINAL BERBEDA):
# Terminal 1:
npm run dev

# Terminal 2:
php artisan serve

# 8. Buka http://localhost:8000
```

---

## ✨ Selesai!

Sekarang aplikasi Anda siap digunakan. Jika ada error, lihat section **TROUBLESHOOTING** di atas. 🎉

---

**Need Help?**
- Cek file `.env` - pastikan database config benar
- Cek apakah semua terminal berjalan
- Lihat error message di terminal - biasanya jelas penjelasannya
- Cek file storage/logs/laravel.log untuk detail error
