<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_kursus_peribadis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_user_id')->constrained()->cascadeOnDelete();

            $table->string('tajuk')->nullable();
            $table->string('penganjur')->nullable();
            $table->string('lokasi')->nullable();
            $table->date('tarikh_mula')->nullable();
            $table->date('tarikh_tamat')->nullable();
            $table->decimal('yuran', 10, 2)->nullable(); 

            $table->text('keterangan_tugas')->nullable();
            $table->json('pegawai_turut_serta')->nullable(); // array of names/grades

            // Optional supporting documents (1 file each)
            $table->string('katalog_path')->nullable();
            $table->string('surat_jemputan_path')->nullable();
            $table->string('sebut_harga_path')->nullable();

            // Approval workflow (mirrors BookingKursusApplication)
            $table->string('status')->default('pending_supervisor');

            $table->text('catatan_penyelia')->nullable();
            $table->foreignId('forwarded_hod_id')->nullable()->constrained('booking_users')->nullOnDelete();
            $table->text('catatan_hod')->nullable();
            $table->foreignId('forwarded_hod2_id')->nullable()->constrained('booking_users')->nullOnDelete();
            $table->text('catatan_hod2')->nullable();
            $table->text('catatan_kursusadmin')->nullable();

            $table->timestamp('supervisor_reviewed_at')->nullable();
            $table->timestamp('hod_reviewed_at')->nullable();
            $table->timestamp('hod2_reviewed_at')->nullable();
            $table->timestamp('kursusadmin_reviewed_at')->nullable();

            $table->boolean('is_dalam_sarawak')->default(false);
            $table->boolean('is_kelulusan_penyelia')->default(false);
            $table->boolean('is_pengakuan_benar')->default(false);
            $table->boolean('is_bersetuju_syarat')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_kursus_peribadis');
    }
};