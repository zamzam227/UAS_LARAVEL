<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Satu percakapan = satu pembeli membahas satu iklan dengan penjualnya.
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('listing_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('buyer_id')->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('seller_id')->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamp('last_message_at')->useCurrent();
            $table->timestamps();

            $table->unique(['listing_id', 'buyer_id'], 'uq_conv_listing_buyer');
            $table->index(['buyer_id', 'last_message_at'], 'idx_conv_buyer');
            $table->index(['seller_id', 'last_message_at'], 'idx_conv_seller');
        });

        // harga_tawaran terisi jika pengirim mengajukan penawaran harga (negosiasi), selain itu NULL.
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('isi', 1000);
            $table->decimal('harga_tawaran', 15, 2)->nullable();
            $table->boolean('dibaca')->default(false);
            $table->timestamps();

            $table->index(['conversation_id', 'id'], 'idx_msg_conv');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
        Schema::dropIfExists('conversations');
    }
};
