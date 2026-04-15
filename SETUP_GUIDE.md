# Setup Guide & Cara Menjalankan Project

## 📋 Daftar Masalah Yang Ditemukan

1. ❌ Controller `MahasiswaWebController` belum dibuat
2. ❌ Views untuk Mahasiswa belum dibuat
3. ❌ Asset compilation (Vite) belum berjalan
4. ❌ Database belum ter-setup

---

## ✅ STEP BY STEP - Cara Menjalankan Project

### STEP 1: Pastikan Dependencies Terinstall
```bash
cd c:\xampp\htdocs\API\tugas-api

# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install
```

### STEP 2: Buat File .env (Konfigurasi Database)
```bash
# Copy file contoh
copy .env.example .env

# Generate APP_KEY
php artisan key:generate
```

**Edit file `.env` dan sesuaikan database:**
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tugas_api
DB_USERNAME=root
DB_PASSWORD=
```

### STEP 3: Buat Database & Jalankan Migrations
```bash
# Buat database baru di MySQL
# Buka phpMyAdmin atau command mysql, buat database:
# CREATE DATABASE tugas_api;

# Jalankan migrations
php artisan migrate

# (Optional) Seed dummy data
php artisan db:seed
```

### STEP 4: Kompilasi Assets Dengan Vite
Buka **terminal baru** dan jalankan:
```bash
npm run dev
```
Terminal akan terlihat seperti ini (jangan tutup):
```
  VITE v5.0.0  ready in 156 ms

  ➜  Local:   http://localhost:5173/
```

### STEP 5: Jalankan Laravel Development Server
Buka **terminal lain** dan jalankan:
```bash
php artisan serve
```
Server berjalan di: `http://localhost:8000`

### STEP 6: Akses Aplikasi
Buka browser dan pergi ke: **http://localhost:8000**

---

## 📁 Struktur Files Yang Perlu Dibuat

### 1. Controller: `app/Http/Controllers/MahasiswaWebController.php`
```php
<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaWebController extends Controller
{
    public function index()
    {
        $mahasiswas = Mahasiswa::all();
        return view('mahasiswa.index', compact('mahasiswas'));
    }

    public function create()
    {
        return view('mahasiswa.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim' => 'required|unique:mahasiswas',
            'nama' => 'required',
            'email' => 'required|email',
        ]);

        Mahasiswa::create($validated);
        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil ditambah');
    }

    public function show($nim)
    {
        $mahasiswa = Mahasiswa::findOrFail($nim);
        return view('mahasiswa.show', compact('mahasiswa'));
    }

    public function edit($nim)
    {
        $mahasiswa = Mahasiswa::findOrFail($nim);
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    public function update(Request $request, $nim)
    {
        $mahasiswa = Mahasiswa::findOrFail($nim);
        
        $validated = $request->validate([
            'nama' => 'required',
            'email' => 'required|email',
        ]);

        $mahasiswa->update($validated);
        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil diubah');
    }

    public function destroy($nim)
    {
        Mahasiswa::findOrFail($nim)->delete();
        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil dihapus');
    }
}
```

### 2. Views - Buat folder `resources/views/mahasiswa/`

#### `resources/views/mahasiswa/index.blade.php`
```blade
```

#### `resources/views/mahasiswa/create.blade.php`
```blade
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-lg">
    <h1 class="text-3xl font-bold mb-6">Tambah Mahasiswa</h1>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('mahasiswa.store') }}" class="space-y-4">
        @csrf

        <div>
            <label for="nim" class="block font-semibold">NIM</label>
            <input type="text" id="nim" name="nim" class="w-full border px-3 py-2 rounded" value="{{ old('nim') }}" required>
            @error('nim')<span class="text-red-500">{{ $message }}</span>@enderror
        </div>

        <div>
            <label for="nama" class="block font-semibold">Nama</label>
            <input type="text" id="nama" name="nama" class="w-full border px-3 py-2 rounded" value="{{ old('nama') }}" required>
            @error('nama')<span class="text-red-500">{{ $message }}</span>@enderror
        </div>

        <div>
            <label for="email" class="block font-semibold">Email</label>
            <input type="email" id="email" name="email" class="w-full border px-3 py-2 rounded" value="{{ old('email') }}" required>
            @error('email')<span class="text-red-500">{{ $message }}</span>@enderror
        </div>

        <div class="flex gap-2">
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Simpan</button>
            <a href="{{ route('mahasiswa.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Batal</a>
        </div>
    </form>
</div>
@endsection
```

#### `resources/views/mahasiswa/edit.blade.php`
```blade
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-lg">
    <h1 class="text-3xl font-bold mb-6">Edit Mahasiswa</h1>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('mahasiswa.update', $mahasiswa->nim) }}" class="space-y-4">
        @csrf @method('PUT')

        <div>
            <label class="block font-semibold">NIM</label>
            <input type="text" class="w-full border px-3 py-2 rounded" value="{{ $mahasiswa->nim }}" disabled>
        </div>

        <div>
            <label for="nama" class="block font-semibold">Nama</label>
            <input type="text" id="nama" name="nama" class="w-full border px-3 py-2 rounded" value="{{ old('nama', $mahasiswa->nama) }}" required>
            @error('nama')<span class="text-red-500">{{ $message }}</span>@enderror
        </div>

        <div>
            <label for="email" class="block font-semibold">Email</label>
            <input type="email" id="email" name="email" class="w-full border px-3 py-2 rounded" value="{{ old('email', $mahasiswa->email) }}" required>
            @error('email')<span class="text-red-500">{{ $message }}</span>@enderror
        </div>

        <div class="flex gap-2">
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
            <a href="{{ route('mahasiswa.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Batal</a>
        </div>
    </form>
</div>
@endsection
```

#### `resources/views/mahasiswa/show.blade.php`
```blade
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-lg">
    <h1 class="text-3xl font-bold mb-6">Detail Mahasiswa</h1>

    <div class="bg-white border rounded p-6">
        <p class="mb-4"><strong>NIM:</strong> {{ $mahasiswa->nim }}</p>
        <p class="mb-4"><strong>Nama:</strong> {{ $mahasiswa->nama }}</p>
        <p class="mb-4"><strong>Email:</strong> {{ $mahasiswa->email }}</p>

        <div class="flex gap-2">
            <a href="{{ route('mahasiswa.edit', $mahasiswa->nim) }}" class="bg-yellow-500 text-white px-4 py-2 rounded">Edit</a>
            <a href="{{ route('mahasiswa.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Kembali</a>
        </div>
    </div>
</div>
@endsection
```

### 3. Base Layout: `resources/views/layouts/app.blade.php`
```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas API</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <nav class="bg-blue-600 text-white px-6 py-4">
        <h2 class="text-2xl font-bold">Tugas API</h2>
    </nav>
    
    <main>
        @yield('content')
    </main>

    <footer class="bg-gray-800 text-white text-center py-4 mt-10">
        <p>&copy; 2026 Tugas API. All rights reserved.</p>
    </footer>
</body>
</html>
```

---

## 🚀 COMMAND RINGKAS UNTUK DIJALANKAN

**Terminal 1 - Asset Compilation:**
```bash
npm run dev
```

**Terminal 2 - Laravel Server:**
```bash
php artisan serve
```

**Terminal 3 - (Optional) Watch Database:**
```bash
php artisan tinker
```

---

## ⚠️ TROUBLESHOOTING

**Error: "Call to undefined method..."**
→ Pastikan controller sudah dibuat di `app/Http/Controllers/`

**Error: "View not found"**
→ Buat folder `resources/views/mahasiswa/` dan file .blade.php nya

**Error: "CSRF token mismatch"**
→ Normal, itu cara Laravel protect form. Jangan khawatir - sudah ada di code

**Port 5173 atau 8000 sudah digunakan?**
```bash
# Change port
npm run dev -- --port 5174
php artisan serve --port 8001
```

---

## 📊 Database Schema (Sudah ada di migrations)

Table: `mahasiswas`
```
- nim (PK)
- nama
- email
- status
- agama
- created_at
- updated_at
```

---

Semua done! Ikuti steps di atas dan application siap digunakan! 🎉
