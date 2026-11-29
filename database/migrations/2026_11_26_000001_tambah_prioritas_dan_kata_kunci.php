<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Prioritas penanganan: angka kecil = penyebab lebih mendasar (dipilih lebih dulu saat konflik).
        Schema::table('gangguan', function (Blueprint $table) {
            $table->unsignedSmallInteger('prioritas')->default(50)->after('solusi');
        });

        // Kata kunci (dipisah koma) untuk mengenali gejala dari cerita bebas pengguna awam.
        Schema::table('gejala', function (Blueprint $table) {
            $table->text('kata_kunci')->nullable()->after('nama');
        });
    }

    public function down(): void
    {
        Schema::table('gangguan', fn (Blueprint $t) => $t->dropColumn('prioritas'));
        Schema::table('gejala', fn (Blueprint $t) => $t->dropColumn('kata_kunci'));
    }
};
