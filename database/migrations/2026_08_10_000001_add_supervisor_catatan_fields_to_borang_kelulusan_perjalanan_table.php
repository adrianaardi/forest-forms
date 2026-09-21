<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('borang_kelulusan_perjalanan', function (Blueprint $table) {
            if (!Schema::hasColumn('borang_kelulusan_perjalanan', 'supervisor_catatan_b210')) {
                $table->string('supervisor_catatan_b210')->nullable()->after('supervisor_status');
            }

            if (!Schema::hasColumn('borang_kelulusan_perjalanan', 'supervisor_catatan_p17')) {
                $table->string('supervisor_catatan_p17')->nullable()->after('supervisor_catatan_b210');
            }

            if (!Schema::hasColumn('borang_kelulusan_perjalanan', 'supervisor_catatan_l')) {
                $table->string('supervisor_catatan_l')->nullable()->after('supervisor_catatan_p17');
            }
        });
    }

    public function down(): void
    {
        Schema::table('borang_kelulusan_perjalanan', function (Blueprint $table) {
            if (Schema::hasColumn('borang_kelulusan_perjalanan', 'supervisor_catatan_l')) {
                $table->dropColumn('supervisor_catatan_l');
            }

            if (Schema::hasColumn('borang_kelulusan_perjalanan', 'supervisor_catatan_p17')) {
                $table->dropColumn('supervisor_catatan_p17');
            }

            if (Schema::hasColumn('borang_kelulusan_perjalanan', 'supervisor_catatan_b210')) {
                $table->dropColumn('supervisor_catatan_b210');
            }
        });
    }
};
