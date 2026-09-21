<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('booking_kursus_applications', function (Blueprint $table) {
            if (!Schema::hasColumn('booking_kursus_applications', 'catatan_penyelia')) {
                $table->text('catatan_penyelia')->nullable()->after('status');
            }

            $table->foreignId('forwarded_hod_id')->nullable()
                ->constrained('booking_users')->nullOnDelete();
            $table->text('catatan_hod')->nullable();
            $table->text('catatan_kursusadmin')->nullable();
            $table->timestamp('supervisor_reviewed_at')->nullable();
            $table->timestamp('hod_reviewed_at')->nullable();
            $table->timestamp('kursusadmin_reviewed_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('booking_kursus_applications', function (Blueprint $table) {
            $table->dropConstrainedForeignId('forwarded_hod_id');
            $table->dropColumn([
                'catatan_hod',
                'catatan_kursusadmin',
                'supervisor_reviewed_at',
                'hod_reviewed_at',
                'kursusadmin_reviewed_at',
            ]);
        });
    }
};
