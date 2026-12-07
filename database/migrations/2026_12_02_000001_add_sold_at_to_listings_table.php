<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kapan unit ditandai terjual (NULL selama belum terjual).
        Schema::table('listings', function (Blueprint $table) {
            $table->timestamp('sold_at')->nullable()->after('views');
            $table->index(['user_id', 'status', 'sold_at'], 'idx_listing_sales');
        });

        // Iklan lama yang sudah berstatus Terjual: pakai waktu update terakhir sebagai perkiraan.
        DB::table('listings')
            ->where('status', 'Terjual')
            ->whereNull('sold_at')
            ->update(['sold_at' => DB::raw('updated_at')]);
    }

    public function down(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->dropIndex('idx_listing_sales');
            $table->dropColumn('sold_at');
        });
    }
};
