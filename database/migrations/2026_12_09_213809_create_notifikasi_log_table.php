<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifikasi_log', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wajib_pajak_id')->constrained('wajib_pajak')->cascadeOnDelete();
            $table->foreignId('masa_pajak_id')->nullable()->constrained('masa_pajak')->nullOnDelete();
            $table->string('jenis');
            $table->string('nomor_tujuan');
            $table->text('pesan');
            $table->string('status_kirim');
            $table->text('response_api')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi_log');
    }
};