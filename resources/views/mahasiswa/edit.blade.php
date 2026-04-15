@extends('layouts.app')
@section('title', 'Edit Data Mahasiswa')

@section('content')
<div style="max-width:800px; margin:0 auto;">
    <a href="{{ route('mahasiswa.index') }}" style="color:var(--muted); text-decoration:none; font-size:0.875rem;">← Kembali ke Daftar</a>
    <h1 style="font-size:1.5rem; font-weight:700; margin-top:0.75rem; margin-bottom:2rem;">Edit Data Mahasiswa</h1>

    <div class="card">
        @if ($errors->any())
            <div class="alert alert-error" style="margin-bottom:1.5rem;">
                @foreach ($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('mahasiswa.update', $mahasiswa->nim) }}">
            @csrf @method('PUT')

            <div class="form-row">
                <div class="form-group">
                    <label>NIM (Tidak dapat diubah)</label>
                    <input type="text" value="{{ $mahasiswa->nim }}" disabled style="background:#f8fafc; cursor:not-allowed;">
                </div>
                <div class="form-group">
                    <label>Nama Lengkap *</label>
                    <input type="text" name="nama" value="{{ old('nama', $mahasiswa->nama) }}" placeholder="Nama lengkap" required>
                    @error('nama')<div class="error-msg">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" value="{{ old('email', $mahasiswa->email) }}" placeholder="Email" required>
                    @error('email')<div class="error-msg">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Alamat</label>
                    <input type="text" name="alamat" value="{{ old('alamat', $mahasiswa->alamat ?? '') }}" placeholder="Alamat">
                    @error('alamat')<div class="error-msg">{{ $message }}</div>@enderror
                </div>
            </div>

            <div style="display:flex; gap:1rem; margin-top:2rem; padding-top:1.5rem; border-top:1px solid var(--border);">
                <button type="submit" class="btn btn-primary" style="flex:1;">Simpan Perubahan</button>
                <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary" style="flex:1; text-align:center;">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection