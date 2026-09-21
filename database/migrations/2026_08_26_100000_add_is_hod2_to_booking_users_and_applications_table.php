<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('booking_users', function (Blueprint $table) {
            if (!Schema::hasColumn('booking_users', 'is_hod2')) {
                $table->boolean('is_hod2')->default(false)->after('is_hod');
            }
        });

        Schema::table('booking_kursus_applications', function (Blueprint $table) {
            if (!Schema::hasColumn('booking_kursus_applications', 'forwarded_hod2_id')) {
                $table->foreignId('forwarded_hod2_id')->nullable()
                    ->constrained('booking_users')->nullOnDelete();
            }
            if (!Schema::hasColumn('booking_kursus_applications', 'catatan_hod2')) {
                $table->text('catatan_hod2')->nullable();
            }
            if (!Schema::hasColumn('booking_kursus_applications', 'hod2_reviewed_at')) {
                $table->timestamp('hod2_reviewed_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('booking_kursus_applications', function (Blueprint $table) {
            $table->dropConstrainedForeignId('forwarded_hod2_id');
            $table->dropColumn(['catatan_hod2', 'hod2_reviewed_at']);
        });

        Schema::table('booking_users', function (Blueprint $table) {
            $table->dropColumn('is_hod2');
        });
    }
};
