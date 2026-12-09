<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('masa_pajak', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wajib_pajak_id')->constrained('wajib_pajak')->cascadeOnDelete();
            $table->integer('bulan');
            $table->integer('tahun');
            $table->date('jadwal_bayar');
            $table->date('jadwal_lapor');
            $table->string('status_bayar')->default('belum');
            $table->string('status_lapor')->default('belum');
            $table->string('token_bayar', 64)->unique();
            $table->string('token_lapor', 64)->unique();
            $table->timestamps();
            $table->unique(['wajib_pajak_id', 'bulan', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('masa_pajak');
    }
};