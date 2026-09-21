<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('booking_kursus_applications', function (Blueprint $table) {
            $table->text('keterangan_tugas')->nullable()->after('status');
            $table->boolean('is_kelulusan_penyelia')->default(false)->after('keterangan_tugas');
            $table->boolean('is_pengakuan_benar')->default(false)->after('is_kelulusan_penyelia');
            $table->boolean('is_bersetuju_syarat')->default(false)->after('is_pengakuan_benar');
        });
    }

    public function down(): void
    {
        Schema::table('booking_kursus_applications', function (Blueprint $table) {
            $table->dropColumn([
                'keterangan_tugas',
                'is_kelulusan_penyelia',
                'is_pengakuan_benar',
                'is_bersetuju_syarat',
            ]);
        });
    }
};
