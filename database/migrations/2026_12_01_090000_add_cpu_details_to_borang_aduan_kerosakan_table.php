<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('borang_aduan_kerosakan', function (Blueprint $table) {
            if (!Schema::hasColumn('borang_aduan_kerosakan', 'no_siri')) {
                $table->string('no_siri')->nullable();
            }

            if (!Schema::hasColumn('borang_aduan_kerosakan', 'jenama')) {
                $table->string('jenama')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('borang_aduan_kerosakan', function (Blueprint $table) {
            $table->dropColumn(['no_siri', 'jenama']);
        });
    }
};
