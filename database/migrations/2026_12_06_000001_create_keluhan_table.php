<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Keluhan = tujuan utama (root goal) dalam bahasa awam. Tiap keluhan punya daftar dugaan penyebab.
        Schema::create('keluhan', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 5)->unique();
            $table->string('nama', 150);
            $table->string('deskripsi', 255)->nullable();
            $table->text('kata_kunci')->nullable();
            $table->unsignedTinyInteger('urutan');
            $table->timestamps();
        });

        Schema::create('keluhan_gangguan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('keluhan_id')->constrained('keluhan')->cascadeOnDelete();
            $table->foreignId('gangguan_id')->constrained('gangguan')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['keluhan_id', 'gangguan_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keluhan_gangguan');
        Schema::dropIfExists('keluhan');
    }
};
