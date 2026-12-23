<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('kategoris', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('nama'); $t->string('tipe'); $t->string('deskripsi')->nullable(); $t->timestamps();
        });
        Schema::create('transaksis', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('kategori_id')->constrained('kategoris');
            $t->string('tipe'); $t->unsignedBigInteger('jumlah'); $t->date('tanggal');
            $t->string('keterangan')->nullable(); $t->string('jenis')->nullable(); $t->string('sumber')->nullable(); $t->timestamps();
        });
        Schema::create('anggarans', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->unsignedTinyInteger('bulan'); $t->unsignedSmallInteger('tahun');
            $t->unsignedBigInteger('total'); $t->unsignedBigInteger('batas_harian')->default(0);
            $t->timestamps(); $t->unique(['user_id', 'bulan', 'tahun']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('anggarans'); Schema::dropIfExists('transaksis'); Schema::dropIfExists('kategoris');
    }
};