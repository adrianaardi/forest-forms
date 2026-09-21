<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('booking_kursuses', function (Blueprint $table) {
            $table->string('kod_kursus')->nullable()->after('id');
            $table->string('poster_path')->nullable()->after('ringkasan');
            
            $table->text('sinopsis')->nullable()->after('ringkasan');
            $table->json('objektif')->nullable()->after('sinopsis');
            $table->text('syarat_tambahan')->nullable()->after('objektif');
            
            $table->date('tarikh_buka_permohonan')->nullable()->after('tarikh_tamat');
            $table->date('tarikh_tutup_permohonan')->nullable()->after('tarikh_buka_permohonan');
                        
            $table->string('anjuran_bahagian')->nullable()->after('penganjur');
            $table->string('anjuran_jabatan')->nullable()->after('anjuran_bahagian');
            $table->string('anjuran_kementerian')->nullable()->after('anjuran_jabatan');

            // JSON columns for contacts and course agenda
            $table->json('coordinators')->nullable()->after('anjuran_kementerian');
            $table->json('modules')->nullable()->after('coordinators');
        });
    }

    public function down(): void
    {
        Schema::table('booking_kursuses', function (Blueprint $table) {
            $table->dropColumn([
                'kod_kursus',
                'poster_path',
                'qr_code_path',
                'sinopsis',
                'objektif',
                'syarat_tambahan',
                'tarikh_buka_permohonan',
                'tarikh_tutup_permohonan',
                'anjuran_bahagian',
                'anjuran_jabatan',
                'anjuran_kementerian',
                'coordinators',
                'modules',
            ]);
        });
    }
};