@extends('layouts.app')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem; flex-wrap:wrap; gap:1rem;">
    <div>
        <h1 style="font-size:2rem; font-weight:700; margin-bottom:0.5rem;">Data Mahasiswa</h1>
        <p style="color:var(--muted); font-size:0.95rem;">
            @if($nama || $nim)
                Hasil pencarian: <strong>{{ count($mahasiswas) }} data</strong>
                @if($nama)
                    <span style="color:var(--primary);">(Nama: {{ $nama }})</span>
                @endif
                @if($nim)
                    <span style="color:var(--primary);">(NIM: {{ $nim }})</span>
                @endif
            @else
                Total <strong>{{ count($mahasiswas) }}</strong> mahasiswa
            @endif
        </p>
    </div>
    <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary" style="padding:10px 20px;">Tambah Data Baru</a>
</div>

<div class="card" style="margin-bottom:1.5rem; background:#fafbfc; border:1px solid var(--border);">
    <h3 style="font-size:1rem; font-weight:600; margin-bottom:1rem; color:var(--text);">Pencarian Data</h3>
    <form method="GET" action="{{ route('mahasiswa.index') }}" style="display:grid; grid-template-columns:1fr 1fr auto auto; gap:1rem; align-items:flex-end;">
        <div style="display:flex; flex-direction:column;">
            <label style="font-size:0.8rem; font-weight:600; color:var(--muted); margin-bottom:6px; text-transform:uppercase; letter-spacing:0.04em;">Cari Nama</label>
            <input type="text" name="nama" placeholder="Masukkan nama mahasiswa..." value="{{ $nama }}" style="padding:10px 14px; border:1.5px solid var(--border); border-radius:6px; font-size:0.9rem; outline:none; transition:border-color 0.2s;" onfocus="this.style.borderColor='var(--primary)'" onblur="this.style.borderColor='var(--border)';">
        </div>
        <div style="display:flex; flex-direction:column;">
            <label style="font-size:0.8rem; font-weight:600; color:var(--muted); margin-bottom:6px; text-transform:uppercase; letter-spacing:0.04em;">Cari NIM</label>
            <input type="text" name="nim" placeholder="Masukkan nomor induk..." value="{{ $nim }}" style="padding:10px 14px; border:1.5px solid var(--border); border-radius:6px; font-size:0.9rem; outline:none; transition:border-color 0.2s;" onfocus="this.style.borderColor='var(--primary)'" onblur="this.style.borderColor='var(--border)';">
        </div>
        <button type="submit" class="btn btn-primary" style="padding:10px 18px;">Cari</button>
        @if($nama || $nim)
            <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary" style="padding:10px 18px; text-align:center;">Reset</a>
        @endif
    </form>
</div>

<div class="card">
    @if(count($mahasiswas) === 0)
        <div style="text-align:center; padding:4rem 2rem; color:var(--muted);">
            <div style="font-size:3.5rem; margin-bottom:1rem; opacity:0.5;">∅</div>
            @if($nama || $nim)
                <h3 style="font-size:1.1rem; font-weight:600; margin-bottom:0.5rem;">Data Tidak Ditemukan</h3>
                <p style="font-size:0.9rem; margin-bottom:1.5rem;">Coba gunakan kata kunci lain atau <a href="{{ route('mahasiswa.index') }}" style="color:var(--primary); text-decoration:underline; font-weight:600;">hapus filter pencarian</a></p>
            @else
                <h3 style="font-size:1.1rem; font-weight:600; margin-bottom:0.5rem;">Belum Ada Data</h3>
                <p style="font-size:0.9rem; margin-bottom:1.5rem;">Mulai dengan menambahkan data mahasiswa baru.</p>
                <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary">Tambah Data Pertama</a>
            @endif
        </div>
    @else
    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; font-size:0.9rem;">
            <thead>
                <tr style="border-bottom:2px solid var(--border); background:#f8fafc;">
                    <th style="padding:14px 16px; text-align:left; color:var(--muted); font-size:0.8rem; text-transform:uppercase; letter-spacing:0.04em; font-weight:600;">No</th>
                    <th style="padding:14px 16px; text-align:left; color:var(--muted); font-size:0.8rem; text-transform:uppercase; letter-spacing:0.04em; font-weight:600;">NIM</th>
                    <th style="padding:14px 16px; text-align:left; color:var(--muted); font-size:0.8rem; text-transform:uppercase; letter-spacing:0.04em; font-weight:600;">Nama</th>
                    <th style="padding:14px 16px; text-align:left; color:var(--muted); font-size:0.8rem; text-transform:uppercase; letter-spacing:0.04em; font-weight:600;">Email</th>
                    <th style="padding:14px 16px; text-align:center; color:var(--muted); font-size:0.8rem; text-transform:uppercase; letter-spacing:0.04em; font-weight:600;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($mahasiswas as $i => $mhs)
                <tr style="border-bottom:1px solid var(--border); transition:background 0.15s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background=''">
                    <td style="padding:14px 16px; color:var(--muted); font-weight:500;">{{ $i + 1 }}</td>
                    <td style="padding:14px 16px; font-weight:600; color:var(--primary); font-size:0.95rem;">{{ $mhs->nim }}</td>
                    <td style="padding:14px 16px; font-weight:500; color:var(--text);">{{ $mhs->nama }}</td>
                    <td style="padding:14px 16px; color:var(--muted); font-size:0.9rem;">{{ $mhs->email }}</td>
                    <td style="padding:14px 16px; text-align:center;">
                        <a href="{{ route('mahasiswa.show', $mhs->nim) }}" class="btn btn-info" style="padding:6px 12px; font-size:0.8rem;">Lihat</a>
                        <a href="{{ route('mahasiswa.edit', $mhs->nim) }}" class="btn btn-warning" style="padding:6px 12px; font-size:0.8rem;">Edit</a>
                        <form method="POST" action="{{ route('mahasiswa.destroy', $mhs->nim) }}" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="padding:6px 12px; font-size:0.8rem;" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div style="margin-top:1.5rem; padding-top:1.5rem; border-top:1px solid var(--border); text-align:right; color:var(--muted); font-size:0.85rem;">
        Menampilkan {{ count($mahasiswas) }} dari {{ count($mahasiswas) }} data
    </div>
    @endif
</div>
@endsection
