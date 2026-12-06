<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Operator syarat aturan: AND (semua gejala terbukti) atau ATAU (satu gejala cukup).
        Schema::table('aturan', function (Blueprint $table) {
            $table->string('operator', 4)->default('AND')->after('gangguan_id');
        });

        // Pertanyaan berbahasa awam beserta cara memeriksanya.
        Schema::table('gejala', function (Blueprint $table) {
            $table->text('pertanyaan')->nullable()->after('kata_kunci');
            $table->text('cara_cek')->nullable()->after('pertanyaan');
        });
    }

    public function down(): void
    {
        Schema::table('aturan', fn (Blueprint $t) => $t->dropColumn('operator'));
        Schema::table('gejala', fn (Blueprint $t) => $t->dropColumn(['pertanyaan', 'cara_cek']));
    }
};
