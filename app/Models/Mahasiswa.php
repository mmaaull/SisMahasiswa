<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswas';
    protected $primaryKey = 'nim';  // Specify NIM as primary key
    public $incrementing = false;    // NIM tidak auto-increment
    protected $keyType = 'string';   // NIM adalah string

    protected $fillable = [
        'nim', 
        'nama', 
        'jenis_kelamin', 
        'alamat',
        'tanggal_lahir', 
        'program_studi', 
        'angkatan',
        'email', 
        'status', 
        'agama',
    ];
}