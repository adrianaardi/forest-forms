<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('booking_users', function (Blueprint $table) {
            if (!Schema::hasColumn('booking_users', 'is_kursusadmin')) {
                $table->boolean('is_kursusadmin')->default(false)->after('is_accountant');
            }
        });
    }

    public function down(): void
    {
        Schema::table('booking_users', function (Blueprint $table) {
            if (Schema::hasColumn('booking_users', 'is_kursusadmin')) {
                $table->dropColumn('is_kursusadmin');
            }
        });
    }
};
