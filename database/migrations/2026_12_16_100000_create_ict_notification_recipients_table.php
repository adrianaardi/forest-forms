<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ict_notification_recipients', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('emel')->unique();      // one row per email address
            $table->json('kategori');              // one or more kategori_masalah values, e.g. ["ERMS","CPU"]
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ict_notification_recipients');
    }
};
