# 🎯 QUICK START CHEAT SHEET

## Alur Kerja Aplikasi

```
Browser (Port 8000)
      ↓
Laravel Web Controller (MahasiswaWebController)
      ↓
HTTP Request ke API (localhost:8000/api/mahasiswa)
      ↓
API Controller (Api/MahasiswaController)
      ↓
Database MySQL (tugas_api)
```

---

## 3 TERMINAL TAB YANG PERLU BERJALAN

| Tab | Command | Port | Fungsi |
|-----|---------|------|--------|
| 1 | `npm run dev` | 5173 | Asset compilation (CSS/JS) |
| 2 | `php artisan serve` | 8000 | Web server & API |
| 3 | Optional | - | Untuk command lain |

---

## Command Penting (Copy-Paste)

### 1️⃣ FIRST TIME SETUP
```bash
cd c:\xampp\htdocs\API\tugas-api
copy .env.example .env
php artisan key:generate
composer install
npm install
```

### 2️⃣ DATABASE SETUP (1x saja atau kalau reset)
```bash
php artisan migrate
# atau untuk fresh start:
php artisan migrate:fresh
# dengan dummy data:
php artisan migrate:fresh --seed
```

### 3️⃣ RUN APPLICATION (SETIAP KALI)
**Terminal 1:**
```bash
npm run dev
```

**Terminal 2:**
```bash
php artisan serve
```

**Akses:** http://localhost:8000

---

## Endpoints yang Ada

### 🌐 Web Routes (Browser)
- `GET  /` → Redirect ke /mahasiswa
- `GET  /mahasiswa` → List semua mahasiswa
- `GET  /mahasiswa/create` → Form tambah
- `POST /mahasiswa` → Save ke API
- `GET  /mahasiswa/{nim}` → Detail
- `GET  /mahasiswa/{nim}/edit` → Form edit
- `PUT  /mahasiswa/{nim}` → Update ke API
- `DELETE /mahasiswa/{nim}` → Hapus dari API

### ⚡ API Routes
- `GET  /api/mahasiswa` → JSON list
- `POST /api/mahasiswa` → Create
- `GET  /api/mahasiswa/{nim}` → Show
- `PUT  /api/mahasiswa/{nim}` → Update
- `DELETE /api/mahasiswa/{nim}` → Delete

---

## File Penting & Lokasi

```
app/Http/Controllers/
├── MahasiswaWebController.php    ← Handle web requests
└── Api/MahasiswaController.php   ← Handle API requests

app/Models/
└── Mahasiswa.php                 ← Database model

routes/
├── web.php                       ← Web routes
└── api.php                       ← API routes

resources/views/
├── layouts/app.blade.php         ← Base layout
└── mahasiswa/
    ├── index.blade.php           ← List
    ├── create.blade.php          ← Add form
    ├── edit.blade.php            ← Edit form
    └── show.blade.php            ← Detail

database/
├── migrations/                   ← Database structure
└── seeders/                      ← Dummy data
```

---

## Error & Solusi Cepat

| Error | Solusi |
|-------|--------|
| "Connection refused" | Cek: MySQL running? |
| "Database not found" | Buat database: `CREATE DATABASE tugas_api;` |
| "SQLSTATE[HY000]" | Reset: `php artisan migrate:fresh` |
| "Assets not loading" | Cek Tab 1 (npm run dev) masih jalan? |
| "Port 8000 taken" | `php artisan serve --port=8001` |
| "Port 5173 taken" | `npm run dev -- --port 5174` |

---

## Debug Checklist ✓

- [ ] MySQL running?
- [ ] Tab 1 (`npm run dev`) running?
- [ ] Tab 2 (`php artisan serve`) running?
- [ ] Database `tugas_api` exists?
- [ ] Migrations done? (`php artisan migrate`)
- [ ] Browser: http://localhost:8000 works?
- [ ] Browser console (F12) - no errors?

---

## Tips & Tricks

### Lihat Database Live
```bash
php artisan tinker
>>> Mahasiswa::all();
```

### Lihat Semua Routes
```bash
php artisan route:list
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:cache
```

### Check DB Connection
```bash
php artisan tinker
>>> DB::connection()->getPdo();
```

### Reset Semua (Hati-hati!)
```bash
php artisan migrate:fresh --seed
```

---

## Request/Response Format (API)

### Create/Update Request
```json
{
  "nim": "12345678",
  "nama": "John Doe",
  "jenis_kelamin": "L",
  "alamat": "Jl. Merdeka",
  "tanggal_lahir": "2005-01-15",
  "program_studi": "Teknik Informatika",
  "angkatan": 2024,
  "email": "john@example.com",
  "status": "Aktif",
  "agama": "Islam"
}
```

### Success Response
```json
{
  "success": true,
  "message": "Data mahasiswa berhasil ditambahkan",
  "data": {
    "nim": "12345678",
    "nama": "John Doe",
    ...
  }
}
```

---

## Fitur Database Attributes

Setiap mahasiswa punya:
- `nim` - Nomor Induk Mahasiswa (PK)
- `nama` - Nama lengkap
- `jenis_kelamin` - L/P
- `alamat` - Alamat tinggal
- `tanggal_lahir` - Format YYYY-MM-DD
- `program_studi` - Nama program
- `angkatan` - 4 digit tahun
- `email` - Email unik
- `status` - Aktif/Cuti/Lulus/Drop Out
- `agama` - Pilihan agama
- `created_at` - Waktu dibuat
- `updated_at` - Waktu diupdate

---

**Last Updated:** April 15, 2026
**Project:** Tugas API - Mahasiswa Management
**Tech Stack:** Laravel 11 + Vite + MySQL + Tailwind

Selamat! 🎉
