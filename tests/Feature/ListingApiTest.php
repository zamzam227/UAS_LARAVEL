<?php

namespace Tests\Feature;

use App\Models\Conversation;
use App\Models\Listing;
use App\Models\ListingImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ListingApiTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $override = [], int $photos = 2): array
    {
        return array_merge([
            'title' => 'Honda Vario 150', 'type' => 'motor', 'year' => 2020, 'price' => 17500000,
            'city' => 'Bandung', 'desc' => 'Kondisi terawat.',
            'images' => array_map(fn ($i) => UploadedFile::fake()->image("foto-$i.jpg", 400, 300), range(1, $photos)),
        ], $override);
    }

    public function test_katalog_publik_hanya_menampilkan_iklan_aktif(): void
    {
        Listing::factory()->create(['judul' => 'Aktif Satu']);
        Listing::factory()->review()->create(['judul' => 'Masih Review']);
        Listing::factory()->sold()->create(['judul' => 'Sudah Terjual']);

        $res = $this->getJson('/api/listings')->assertOk()->assertJsonPath('success', true);

        $this->assertSame(['Aktif Satu'], collect($res->json('listings'))->pluck('title')->all());
    }

    public function test_bentuk_json_iklan_sesuai_kebutuhan_frontend(): void
    {
        $listing = Listing::factory()->create(['harga' => 12500000]);
        ListingImage::create(['listing_id' => $listing->id, 'image_path' => 'assets/img/pcx.jpg']);
        ListingImage::create(['listing_id' => $listing->id, 'image_path' => 'listings/x.jpg']);

        $item = $this->getJson('/api/listings')->json('listings.0');

        $this->assertSame((string) $listing->id, $item['id']);
        $this->assertEquals(12500000, $item['price']);
        $this->assertSame($listing->user->name, $item['ownerName']);
        $this->assertStringEndsWith('/assets/img/pcx.jpg', $item['images'][0]);
        $this->assertStringEndsWith('/storage/listings/x.jpg', $item['images'][1]);
        $this->assertArrayNotHasKey('chatCount', $item);
    }

    public function test_penjual_bisa_memasang_iklan_dengan_foto(): void
    {
        Storage::fake('public');
        $seller = User::factory()->seller()->create();

        $res = $this->actingAs($seller)->post('/api/listings', $this->payload(), ['Accept' => 'application/json'])
            ->assertCreated()->assertJsonPath('listing.status', 'Aktif');

        $listing = Listing::firstOrFail();
        $this->assertSame($seller->id, $listing->user_id);
        $this->assertCount(2, $res->json('listing.images'));
        $this->assertSame(2, $listing->images()->count());

        foreach ($listing->images as $img) {
            Storage::disk('public')->assertExists($img->image_path);
        }
    }

    public function test_maksimal_20_foto_dan_minimal_1_foto(): void
    {
        Storage::fake('public');
        $seller = User::factory()->seller()->create();

        $this->actingAs($seller)->post('/api/listings', $this->payload([], 21), ['Accept' => 'application/json'])
            ->assertStatus(422)->assertJsonPath('success', false)->assertJsonPath('message', 'Unggah 1 sampai 20 foto.');

        $this->actingAs($seller)->post('/api/listings', $this->payload(['images' => []]), ['Accept' => 'application/json'])
            ->assertStatus(422);

        // tepat 20 foto diterima
        $this->actingAs($seller)->post('/api/listings', $this->payload([], 20), ['Accept' => 'application/json'])->assertCreated();
        $this->assertSame(20, Listing::first()->images()->count());
    }

    public function test_validasi_iklan_dan_format_file(): void
    {
        Storage::fake('public');
        $seller = User::factory()->seller()->create();
        $h = ['Accept' => 'application/json'];

        $this->actingAs($seller)->post('/api/listings', $this->payload(['price' => 1000]), $h)
            ->assertStatus(422)->assertJsonPath('message', 'Harga minimal Rp 500.000.');

        $this->actingAs($seller)->post('/api/listings', $this->payload(['type' => 'pesawat']), $h)->assertStatus(422);

        $this->actingAs($seller)->post('/api/listings', $this->payload(['images' => [UploadedFile::fake()->create('a.pdf', 10, 'application/pdf')]]), $h)
            ->assertStatus(422)->assertJsonPath('message', 'Format foto harus JPG, PNG, atau WEBP.');

        $this->assertSame(0, Listing::count());
    }

    public function test_pembeli_dan_tamu_tidak_bisa_memasang_iklan(): void
    {
        $h = ['Accept' => 'application/json'];

        $this->post('/api/listings', $this->payload(), $h)->assertStatus(401)->assertJsonPath('success', false);
        $this->actingAs(User::factory()->buyer()->create())->post('/api/listings', $this->payload(), $h)
            ->assertStatus(403)->assertJsonPath('message', 'Fitur ini khusus akun penjual.');
    }

    public function test_iklan_saya_memuat_semua_status_dan_jumlah_chat(): void
    {
        $seller = User::factory()->seller()->create();
        $a = Listing::factory()->for($seller)->create();
        Listing::factory()->for($seller)->sold()->create();
        Listing::factory()->create(); // milik penjual lain

        Conversation::create(['listing_id' => $a->id, 'buyer_id' => User::factory()->create()->id, 'seller_id' => $seller->id]);

        $items = collect($this->actingAs($seller)->getJson('/api/listings/mine')->assertOk()->json('listings'));

        $this->assertCount(2, $items);
        $this->assertSame(1, $items->firstWhere('id', (string) $a->id)['chatCount']);
    }

    public function test_tandai_terjual_bolak_balik_hanya_oleh_pemilik(): void
    {
        $seller = User::factory()->seller()->create();
        $listing = Listing::factory()->for($seller)->create();

        $this->actingAs($seller)->patchJson("/api/listings/{$listing->id}/status")->assertOk()->assertJsonPath('status', 'Terjual');
        $this->patchJson("/api/listings/{$listing->id}/status")->assertOk()->assertJsonPath('status', 'Aktif');

        $other = User::factory()->seller()->create();
        $this->actingAs($other)->patchJson("/api/listings/{$listing->id}/status")
            ->assertStatus(403)->assertJsonPath('message', 'Anda tidak berhak mengelola iklan ini.');
        $this->assertSame('Aktif', $listing->fresh()->status);

        // admin boleh
        $this->actingAs(User::factory()->admin()->create())->patchJson("/api/listings/{$listing->id}/status")->assertOk();
    }

    public function test_hapus_iklan_menghapus_foto_dan_chat_tetapi_tidak_menyentuh_foto_bawaan(): void
    {
        Storage::fake('public');
        $seller = User::factory()->seller()->create();
        $this->actingAs($seller)->post('/api/listings', $this->payload(), ['Accept' => 'application/json'])->assertCreated();

        $listing = Listing::firstOrFail();
        $paths = $listing->images->pluck('image_path')->all();
        ListingImage::create(['listing_id' => $listing->id, 'image_path' => 'assets/img/bundled.jpg']);
        Conversation::create(['listing_id' => $listing->id, 'buyer_id' => User::factory()->create()->id, 'seller_id' => $seller->id]);

        $this->actingAs(User::factory()->seller()->create())->deleteJson("/api/listings/{$listing->id}")->assertStatus(403);

        $this->actingAs($seller)->deleteJson("/api/listings/{$listing->id}")->assertOk();

        $this->assertSame(0, Listing::count());
        $this->assertDatabaseCount('listing_images', 0);
        $this->assertDatabaseCount('conversations', 0);
        foreach ($paths as $p) {
            Storage::disk('public')->assertMissing($p);
        }
    }

    public function test_membuka_detail_menambah_views_hanya_untuk_iklan_aktif(): void
    {
        $active = Listing::factory()->create(['views' => 5]);
        $sold = Listing::factory()->sold()->create(['views' => 5]);

        $this->postJson("/api/listings/{$active->id}/view")->assertOk()->assertJsonPath('listing.views', 6);
        $this->postJson("/api/listings/{$active->id}/view")->assertOk()->assertJsonPath('listing.views', 7);
        $this->assertDatabaseCount('listing_views', 2);

        $this->postJson("/api/listings/{$sold->id}/view")->assertStatus(404)->assertJsonPath('success', false);
        $this->assertSame(5, $sold->fresh()->views);

        $this->postJson('/api/listings/99999/view')->assertStatus(404)->assertJsonPath('message', 'Data tidak ditemukan.');
    }
}
