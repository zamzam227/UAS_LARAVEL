<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Satu iklan = satu unit kendaraan milik satu penjual.
        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('judul', 60);
            $table->enum('jenis', ['motor', 'mobil']);
            $table->unsignedSmallInteger('tahun');
            $table->decimal('harga', 15, 2);
            $table->string('kota', 40);
            $table->string('deskripsi', 500);
            $table->enum('status', ['Aktif', 'Review', 'Terjual'])->default('Review');
            $table->unsignedInteger('views')->default(0);
            $table->timestamps();

            $table->index(['jenis', 'status', 'harga'], 'idx_listing_filter');
            $table->index('kota', 'idx_listing_city');
        });

        Schema::create('listing_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('listing_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            // 'assets/img/...' (foto bawaan) atau 'listings/...' (diunggah, disk public)
            $table->string('image_path');
            $table->timestamps();
        });

        Schema::create('listing_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('listing_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamp('viewed_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('listing_views');
        Schema::dropIfExists('listing_images');
        Schema::dropIfExists('listings');
    }
};
