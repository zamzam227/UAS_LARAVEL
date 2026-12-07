<?php

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SalesApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_menandai_terjual_mencatat_tanggal_dan_mengaktifkan_kembali_menghapusnya(): void
    {
        $seller = User::factory()->seller()->create();
        $listing = Listing::factory()->for($seller)->create();
        $this->assertNull($listing->sold_at);

        $res = $this->actingAs($seller)->patchJson("/api/listings/{$listing->id}/status")
            ->assertOk()->assertJsonPath('status', 'Terjual');

        $this->assertNotNull($res->json('soldAt'));
        $this->assertNotNull($listing->fresh()->sold_at);

        $this->patchJson("/api/listings/{$listing->id}/status")->assertOk()->assertJsonPath('soldAt', null);
        $this->assertNull($listing->fresh()->sold_at);
    }

    public function test_rekap_stok_per_jenis_dan_nilai_penjualan(): void
    {
        $seller = User::factory()->seller()->create();

        Listing::factory()->for($seller)->count(2)->create(['jenis' => 'motor', 'harga' => 10000000]);
        Listing::factory()->for($seller)->review()->create(['jenis' => 'motor']);
        Listing::factory()->for($seller)->sold()->create(['jenis' => 'motor', 'harga' => 12000000, 'judul' => 'Motor Laku']);
        Listing::factory()->for($seller)->sold()->create(['jenis' => 'mobil', 'harga' => 100000000, 'judul' => 'Mobil Laku']);
        Listing::factory()->for($seller)->create(['jenis' => 'mobil']);

        $res = $this->actingAs($seller)->getJson('/api/sales')->assertOk()->assertJsonPath('success', true);

        $this->assertSame(['tersedia' => 2, 'review' => 1, 'terjual' => 1], collect($res->json('summary.stock.motor'))->only(['tersedia', 'review', 'terjual'])->all());
        $this->assertSame(['tersedia' => 1, 'review' => 0, 'terjual' => 1], collect($res->json('summary.stock.mobil'))->only(['tersedia', 'review', 'terjual'])->all());
        $this->assertEquals(12000000, $res->json('summary.stock.motor.nilaiTerjual'));
        $this->assertEquals(100000000, $res->json('summary.stock.mobil.nilaiTerjual'));

        $this->assertSame(3, $res->json('summary.totalTersedia'));
        $this->assertSame(2, $res->json('summary.totalTerjual'));
        $this->assertEquals(112000000, $res->json('summary.totalNilaiTerjual'));
        $this->assertSame(2, $res->json('summary.terjualBulanIni'));
        $this->assertEqualsCanonicalizing(['Motor Laku', 'Mobil Laku'], collect($res->json('sold'))->pluck('title')->all());
    }

    public function test_riwayat_terjual_urut_terbaru_dan_hanya_bulan_ini_dihitung_sebagai_bulan_ini(): void
    {
        $seller = User::factory()->seller()->create();

        Listing::factory()->for($seller)->sold()->create(['judul' => 'Lama', 'sold_at' => now()->subMonths(2)]);
        Listing::factory()->for($seller)->sold()->create(['judul' => 'Baru', 'sold_at' => now()->subHour()]);
        Listing::factory()->for($seller)->sold()->create(['judul' => 'Kemarin', 'sold_at' => now()->subMinutes(30)->startOfDay()->subDay()]);

        $res = $this->actingAs($seller)->getJson('/api/sales')->assertOk();

        $this->assertSame('Baru', $res->json('sold.0.title'));
        $this->assertSame('Lama', $res->json('sold.2.title'));
        $this->assertNotNull($res->json('sold.0.soldAt'));
        $this->assertLessThanOrEqual(2, $res->json('summary.terjualBulanIni'));
        $this->assertGreaterThanOrEqual(1, $res->json('summary.terjualBulanIni'));
    }

    public function test_data_penjual_lain_tidak_ikut_terhitung(): void
    {
        $me = User::factory()->seller()->create();
        $other = User::factory()->seller()->create();

        Listing::factory()->for($other)->sold()->count(3)->create();
        Listing::factory()->for($other)->count(2)->create();

        $res = $this->actingAs($me)->getJson('/api/sales')->assertOk();

        $this->assertSame(0, $res->json('summary.totalTerjual'));
        $this->assertSame(0, $res->json('summary.totalTersedia'));
        $this->assertSame([], $res->json('sold'));
    }

    public function test_hanya_penjual_yang_boleh_melihat_rekap(): void
    {
        $this->getJson('/api/sales')->assertStatus(401)->assertJsonPath('success', false);

        $this->actingAs(User::factory()->buyer()->create())->getJson('/api/sales')
            ->assertStatus(403)->assertJsonPath('message', 'Fitur ini khusus akun penjual.');
    }

    public function test_dashboard_memuat_tab_terjual_dan_stok(): void
    {
        $this->actingAs(User::factory()->seller()->create())->get('/dashboard')
            ->assertOk()->assertSee('Terjual &amp; Stok', false)->assertSee('Riwayat Unit Terjual')->assertSee('Unit Terjual');
    }
}
