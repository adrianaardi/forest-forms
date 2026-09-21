<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('borang_kelulusan_perjalanan', function (Blueprint $table) {
            $table->foreignId('forwarded_hod_id')
                ->nullable()
                ->after('supervisor_user_id')
                ->constrained('booking_users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('borang_kelulusan_perjalanan', function (Blueprint $table) {
            $table->dropConstrainedForeignId('forwarded_hod_id');
        });
    }
};
