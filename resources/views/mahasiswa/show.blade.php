@extends('layouts.app')

@section('content')
<div style="max-width:700px; margin:0 auto;">
    <div style="margin-bottom:2rem;">
        <a href="{{ route('mahasiswa.index') }}" style="color:var(--primary); text-decoration:none; font-weight:500; font-size:0.95rem;">← Kembali ke Daftar</a>
    </div>

    <div class="card">
        <div style="margin-bottom:2rem; border-bottom:2px solid var(--border); padding-bottom:2rem;">
            <h1 style="font-size:1.8rem; font-weight:700; margin-bottom:0.5rem;">Detail Mahasiswa</h1>
            <p style="color:var(--muted); font-size:0.95rem;">Informasi lengkap data mahasiswa</p>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:2rem; margin-bottom:2rem;">
            <div>
                <p style="font-size:0.8rem; font-weight:600; color:var(--muted); text-transform:uppercase; letter-spacing:0.04em; margin-bottom:6px;">Nomor Induk (NIM)</p>
                <p style="font-size:1.25rem; font-weight:700; color:var(--primary);">{{ $mahasiswa->nim }}</p>
            </div>
            <div>
                <p style="font-size:0.8rem; font-weight:600; color:var(--muted); text-transform:uppercase; letter-spacing:0.04em; margin-bottom:6px;">Status</p>
                <p style="font-size:1rem; font-weight:600; color:var(--success);">{{ $mahasiswa->status ? $mahasiswa->status : '-' }}</p>
            </div>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:2rem; margin-bottom:2rem;">
            <div>
                <p style="font-size:0.8rem; font-weight:600; color:var(--muted); text-transform:uppercase; letter-spacing:0.04em; margin-bottom:6px;">Nama Lengkap</p>
                <p style="font-size:1rem; font-weight:600;">{{ $mahasiswa->nama }}</p>
            </div>
            <div>
                <p style="font-size:0.8rem; font-weight:600; color:var(--muted); text-transform:uppercase; letter-spacing:0.04em; margin-bottom:6px;">Agama</p>
                <p style="font-size:1rem; font-weight:600;">{{ $mahasiswa->agama ? $mahasiswa->agama : '-' }}</p>
            </div>
        </div>

        <div style="margin-bottom:2rem;">
            <p style="font-size:0.8rem; font-weight:600; color:var(--muted); text-transform:uppercase; letter-spacing:0.04em; margin-bottom:6px;">Email</p>
            <a href="mailto:{{ $mahasiswa->email }}" style="color:var(--primary); text-decoration:none; font-weight:500; font-size:1rem;">{{ $mahasiswa->email }}</a>
        </div>

        <div style="margin-bottom:2rem;">
            <p style="font-size:0.8rem; font-weight:600; color:var(--muted); text-transform:uppercase; letter-spacing:0.04em; margin-bottom:6px;">Alamat</p>
            <p style="font-size:0.95rem; line-height:1.6; color:var(--text);">{{ $mahasiswa->alamat ? $mahasiswa->alamat : '-' }}</p>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:2rem; margin-bottom:2rem;">
            <div>
                <p style="font-size:0.8rem; font-weight:600; color:var(--muted); text-transform:uppercase; letter-spacing:0.04em; margin-bottom:6px;">Program Studi</p>
                <p style="font-size:0.95rem; font-weight:600;">{{ $mahasiswa->program_studi ? $mahasiswa->program_studi : '-' }}</p>
            </div>
            <div>
                <p style="font-size:0.8rem; font-weight:600; color:var(--muted); text-transform:uppercase; letter-spacing:0.04em; margin-bottom:6px;">Angkatan</p>
                <p style="font-size:0.95rem; font-weight:600;">{{ $mahasiswa->angkatan ? $mahasiswa->angkatan : '-' }}</p>
            </div>
            <div>
                <p style="font-size:0.8rem; font-weight:600; color:var(--muted); text-transform:uppercase; letter-spacing:0.04em; margin-bottom:6px;">Jenis Kelamin</p>
                <p style="font-size:0.95rem; font-weight:600;">{{ $mahasiswa->jenis_kelamin == 'L' ? 'Laki-laki' : ($mahasiswa->jenis_kelamin == 'P' ? 'Perempuan' : '-') }}</p>
            </div>
        </div>

        <div style="border-top:2px solid var(--border); padding-top:2rem; display:flex; gap:1rem;">
            <a href="{{ route('mahasiswa.edit', $mahasiswa->nim) }}" class="btn btn-warning" style="flex:1; text-align:center; padding:12px 20px;">Edit Data</a>
            <form method="POST" action="{{ route('mahasiswa.destroy', $mahasiswa->nim) }}" style="flex:1;">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger" style="width:100%; padding:12px 20px;" onclick="return confirm('Apakah Anda yakin ingin menghapus data mahasiswa ini? Tindakan ini tidak dapat dibatalkan.')">Hapus Data</button>
            </form>
        </div>
    </div>
</div>
@endsection
