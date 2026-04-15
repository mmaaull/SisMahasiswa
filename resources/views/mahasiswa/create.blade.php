@extends('layouts.app')
@section('title', 'Tambah Mahasiswa')

@section('content')
<div style="max-width:800px; margin:0 auto;">
    <a href="{{ route('mahasiswa.index') }}" style="color:var(--muted); text-decoration:none; font-size:0.875rem;">← Kembali ke Daftar</a>
    <h1 style="font-size:1.5rem; font-weight:700; margin-top:0.75rem; margin-bottom:2rem;">Tambah Mahasiswa Baru</h1>

    <div class="card">
        @if($errors->any())
            <div class="alert alert-error" style="margin-bottom:1.5rem;">
                @foreach($errors->all() as $err) <div>• {{ $err }}</div> @endforeach
            </div>
        @endif

    <form method="POST" action="{{ route('mahasiswa.store') }}">
        @csrf

        <div class="form-row">
            <div class="form-group">
                <label>NIM *</label>
                <input type="text" name="nim" value="{{ old('nim') }}" placeholder="Contoh: 2024001001" required>
                @error('nim') <div class="error-msg">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label>Nama Lengkap *</label>
                <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Nama lengkap" required>
                @error('nama') <div class="error-msg">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Jenis Kelamin *</label>
                <select name="jenis_kelamin" required>
                    <option value="">-- Pilih --</option>
                    <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>
                @error('jenis_kelamin') <div class="error-msg">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label>Tanggal Lahir *</label>
                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required>
                @error('tanggal_lahir') <div class="error-msg">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-group">
            <label>Alamat *</label>
            <textarea name="alamat" rows="2" placeholder="Alamat lengkap" required>{{ old('alamat') }}</textarea>
            @error('alamat') <div class="error-msg">{{ $message }}</div> @enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Program Studi *</label>
                <input type="text" name="program_studi" value="{{ old('program_studi') }}" placeholder="Contoh: Teknik Informatika" required>
                @error('program_studi') <div class="error-msg">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label>Angkatan *</label>
                <input type="number" name="angkatan" value="{{ old('angkatan') }}" placeholder="Contoh: 2024" min="2000" max="2099" required>
                @error('angkatan') <div class="error-msg">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-group">
            <label>Email *</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="email@contoh.com" required>
            @error('email') <div class="error-msg">{{ $message }}</div> @enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="">-- Pilih Status --</option>
                    @foreach(['Aktif','Cuti','Lulus','Drop Out'] as $s)
                        <option value="{{ $s }}" {{ old('status') == $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
                @error('status') <div class="error-msg">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label>Agama</label>
                <select name="agama">
                    <option value="">-- Pilih Agama --</option>
                    @foreach(['Islam','Kristen Protestan','Katolik','Hindu','Buddha','Konghucu'] as $a)
                        <option value="{{ $a }}" {{ old('agama') == $a ? 'selected' : '' }}>{{ $a }}</option>
                    @endforeach
                </select>
                @error('agama') <div class="error-msg">{{ $message }}</div> @enderror
            </div>
        </div>

        <div style="display:flex; gap:1rem; margin-top:2rem; padding-top:1.5rem; border-top:1px solid var(--border);">
            <button type="submit" class="btn btn-primary" style="flex:1;">Simpan Data</button>
            <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary" style="flex:1; text-align:center;">Batal</a>
        </div>
    </form>
</div>
@endsection