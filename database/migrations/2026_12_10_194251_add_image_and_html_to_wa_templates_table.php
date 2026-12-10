<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wa_templates', function (Blueprint $table) {
            $table->text('image_data')->nullable();
            $table->string('image_mime')->nullable();
            $table->string('image_name')->nullable();
            $table->text('content_html')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('wa_templates', function (Blueprint $table) {
            $table->dropColumn(['image_data', 'image_mime', 'image_name', 'content_html']);
        });
    }
};