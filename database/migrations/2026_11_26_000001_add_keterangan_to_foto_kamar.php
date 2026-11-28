<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('foto_kamar', function (Blueprint $table) {
            $table->string('keterangan', 50)->nullable()->after('path_foto');
        });
    }

    public function down(): void
    {
        Schema::table('foto_kamar', function (Blueprint $table) {
            $table->dropColumn('keterangan');
        });
    }
};