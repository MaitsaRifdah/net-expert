<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // akhir = true: penyebab/diagnosis akhir. akhir = false: kesimpulan antara yang dipakai sebagai syarat aturan lain.
        Schema::table('gangguan', function (Blueprint $table) {
            $table->boolean('akhir')->default(true)->after('solusi');
        });

        // Syarat aturan berupa kesimpulan antara (aturan berantai).
        Schema::create('aturan_syarat_gangguan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aturan_id')->constrained('aturan')->cascadeOnDelete();
            $table->foreignId('gangguan_id')->constrained('gangguan')->cascadeOnDelete();
            $table->unique(['aturan_id', 'gangguan_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aturan_syarat_gangguan');
        Schema::table('gangguan', fn (Blueprint $t) => $t->dropColumn('akhir'));
    }
};
