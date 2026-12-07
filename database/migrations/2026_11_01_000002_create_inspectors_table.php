<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inspectors', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 80);
            $table->string('kota', 40);
            $table->enum('spesialis', ['motor', 'mobil', 'motor & mobil'])->default('motor & mobil');
            $table->unsignedTinyInteger('pengalaman_tahun')->default(1);
            $table->decimal('tarif_motor', 12, 2)->nullable();
            $table->decimal('tarif_mobil', 12, 2)->nullable();
            $table->decimal('rating', 2, 1)->default(0);
            $table->unsignedInteger('jumlah_inspeksi')->default(0);
            $table->string('kontak', 30);
            $table->string('bio', 255)->nullable();
            $table->enum('status', ['Tersedia', 'Sibuk', 'Nonaktif'])->default('Tersedia');
            $table->timestamps();

            $table->index('status', 'idx_inspector_status');
            $table->index('kota', 'idx_inspector_city');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inspectors');
    }
};
