<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mahasiswas', function (Blueprint $table) {
            $table->id();
            $table->string('nim')->unique();
            $table->string('nama');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->text('alamat');
            $table->date('tanggal_lahir');
            $table->string('program_studi');
            $table->year('angkatan');
            $table->string('email')->unique();
            $table->timestamps(); // otomatis membuat created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mahasiswas');
    }
};