<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('borang_kelulusan_perjalanan', function (Blueprint $table) {
            if (!Schema::hasColumn('borang_kelulusan_perjalanan', 'tarikh_kembali')) {
                $table->date('tarikh_kembali')->nullable()->after('tarikh_perjalanan');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('borang_kelulusan_perjalanan', function (Blueprint $table) {
            if (Schema::hasColumn('borang_kelulusan_perjalanan', 'tarikh_kembali')) {
                $table->dropColumn('tarikh_kembali');
            }
        });
    }
};
