<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Aman dijalankan pada database yang kolom alamat-nya belum ada.
        if (Schema::hasTable('abouts') && ! Schema::hasColumn('abouts', 'alamat')) {
            Schema::table('abouts', function (Blueprint $table) {
                $table->string('alamat', 255)->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('abouts') && Schema::hasColumn('abouts', 'alamat')) {
            Schema::table('abouts', function (Blueprint $table) {
                $table->dropColumn('alamat');
            });
        }
    }
};
