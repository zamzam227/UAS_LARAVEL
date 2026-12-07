<?php

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/** Memastikan database lama (sebelum fitur "terjual") tetap aman saat di-migrate. */
class SoldAtMigrationTest extends TestCase
{
    use DatabaseMigrations;

    public function test_migrasi_mengisi_sold_at_dari_updated_at_untuk_iklan_terjual_lama(): void
    {
        // Kembali ke kondisi sebelum kolom sold_at ada
        $this->artisan('migrate:rollback', ['--step' => 1])->assertSuccessful();
        $this->assertFalse(Schema::hasColumn('listings', 'sold_at'));

        $seller = User::factory()->seller()->create();
        $base = [
            'user_id' => $seller->id, 'judul' => 'X', 'jenis' => 'motor', 'tahun' => 2020, 'harga' => 10000000,
            'kota' => 'Bandung', 'deskripsi' => 'd', 'views' => 0,
            'created_at' => '2026-09-01 08:00:00', 'updated_at' => '2026-10-05 10:00:00',
        ];
        $soldId = DB::table('listings')->insertGetId($base + ['status' => 'Terjual']);
        $activeId = DB::table('listings')->insertGetId($base + ['status' => 'Aktif']);

        $this->artisan('migrate')->assertSuccessful();
        $this->assertTrue(Schema::hasColumn('listings', 'sold_at'));

        $this->assertSame('2026-10-05 10:00:00', Listing::find($soldId)->sold_at->format('Y-m-d H:i:s'));
        $this->assertNull(Listing::find($activeId)->sold_at);
    }
}
