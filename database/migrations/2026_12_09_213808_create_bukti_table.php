<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bukti', function (Blueprint $table) {
            $table->id();
            $table->foreignId('masa_pajak_id')->constrained('masa_pajak')->cascadeOnDelete();
            $table->string('jenis');
            $table->string('file_path');
            $table->date('tanggal_transaksi')->nullable();
            $table->decimal('nominal', 15, 2)->nullable();
            $table->string('status')->default('menunggu');
            $table->text('catatan_admin')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bukti');
    }
};