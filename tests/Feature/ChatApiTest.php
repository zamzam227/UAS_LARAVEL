<?php

namespace Tests\Feature;

use App\Models\Conversation;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChatApiTest extends TestCase
{
    use RefreshDatabase;

    private User $seller;
    private User $buyer;
    private Listing $listing;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seller = User::factory()->seller()->create();
        $this->buyer = User::factory()->buyer()->create();
        $this->listing = Listing::factory()->for($this->seller)->create(['harga' => 12500000]);
    }

    public function test_pembeli_memulai_chat_dengan_tawaran_dan_percakapan_dipakai_ulang(): void
    {
        $r1 = $this->actingAs($this->buyer)->postJson('/api/chat', [
            'listingId' => $this->listing->id, 'message' => 'Masih ada?', 'offer' => 11500000,
        ])->assertOk()->assertJsonPath('success', true);

        $r2 = $this->postJson('/api/chat', ['listingId' => $this->listing->id, 'message' => 'Halo lagi'])->assertOk();

        $this->assertSame($r1->json('conversationId'), $r2->json('conversationId'));
        $this->assertDatabaseCount('conversations', 1);
        $this->assertDatabaseCount('messages', 2);
        $this->assertDatabaseHas('messages', ['isi' => 'Masih ada?', 'harga_tawaran' => 11500000]);
        $this->assertSame($this->seller->id, Conversation::first()->seller_id);
    }

    public function test_validasi_pesan_dan_tawaran(): void
    {
        $this->actingAs($this->buyer);

        $this->postJson('/api/chat', ['listingId' => $this->listing->id, 'message' => '  '])->assertStatus(422);
        $this->postJson('/api/chat', ['listingId' => $this->listing->id, 'message' => 'x', 'offer' => 5000])
            ->assertStatus(422)->assertJsonPath('message', 'Tawaran harga minimal Rp 100.000.');
        $this->postJson('/api/chat', ['listingId' => $this->listing->id, 'message' => 'x', 'offer' => 'abc'])->assertStatus(422);
        $this->postJson('/api/chat', ['listingId' => $this->listing->id, 'message' => str_repeat('a', 1001)])->assertStatus(422);
        // tawaran kosong ('') dianggap tidak ada
        $this->postJson('/api/chat', ['listingId' => $this->listing->id, 'message' => 'ok', 'offer' => ''])->assertOk();
    }

    public function test_tidak_bisa_chat_iklan_sendiri_atau_iklan_tidak_aktif(): void
    {
        $this->actingAs($this->seller)->postJson('/api/chat', ['listingId' => $this->listing->id, 'message' => 'x'])
            ->assertStatus(403)->assertJsonPath('message', 'Anda tidak dapat chat dengan iklan milik sendiri.');

        $sold = Listing::factory()->for($this->seller)->sold()->create();
        $this->actingAs($this->buyer)->postJson('/api/chat', ['listingId' => $sold->id, 'message' => 'x'])->assertStatus(404);
        $this->postJson('/api/chat', ['listingId' => 99999, 'message' => 'x'])->assertStatus(404);
        $this->postJson('/api/chat', ['message' => 'tanpa iklan'])->assertStatus(422);
    }

    public function test_penjual_membalas_dan_pembeli_membaca_pesan_baru(): void
    {
        $cid = $this->actingAs($this->buyer)->postJson('/api/chat', ['listingId' => $this->listing->id, 'message' => 'Halo'])
            ->json('conversationId');

        // Penjual: ada 1 pesan belum dibaca
        $this->actingAs($this->seller)->getJson('/api/chat/unread')->assertJsonPath('unread', 1);
        $list = $this->getJson('/api/chat')->assertOk()->json('conversations.0');
        $this->assertTrue($list['asSeller']);
        $this->assertSame($this->buyer->name, $list['otherName']);
        $this->assertSame(1, $list['unread']);

        // Penjual membuka percakapan -> pesan ditandai dibaca
        $show = $this->getJson("/api/chat/$cid")->assertOk();
        $this->assertSame($this->seller->id, $show->json('me'));
        $this->assertSame('Halo', $show->json('messages.0.text'));
        $this->getJson('/api/chat/unread')->assertJsonPath('unread', 0);

        // Balas dengan tawaran balik
        $this->postJson('/api/chat', ['conversationId' => $cid, 'message' => 'Deal 12 juta', 'offer' => 12000000])->assertOk();

        $this->actingAs($this->buyer)->getJson('/api/chat/unread')->assertJsonPath('unread', 1);
        $first = $this->getJson("/api/chat/$cid")->json('messages.0.id');
        $after = $this->getJson("/api/chat/$cid?after=$first")->json('messages');
        $this->assertCount(1, $after);
        $this->assertEquals(12000000, $after[0]['offer']);

        $this->assertEquals(12000000, $this->getJson('/api/chat')->json('conversations.0.lastOffer'));
    }

    public function test_orang_luar_tidak_bisa_membaca_atau_membalas_percakapan(): void
    {
        $cid = $this->actingAs($this->buyer)->postJson('/api/chat', ['listingId' => $this->listing->id, 'message' => 'Rahasia'])
            ->json('conversationId');

        $intruder = User::factory()->buyer()->create();

        $this->actingAs($intruder)->getJson("/api/chat/$cid")->assertStatus(404)->assertJsonPath('success', false);
        $this->postJson('/api/chat', ['conversationId' => $cid, 'message' => 'nimbrung'])->assertStatus(404);
        $this->getJson('/api/chat')->assertJsonCount(0, 'conversations');
        $this->getJson('/api/chat/unread')->assertJsonPath('unread', 0);
        $this->assertDatabaseCount('messages', 1);
    }

    public function test_tamu_ditolak(): void
    {
        $this->getJson('/api/chat')->assertStatus(401)->assertJsonPath('message', 'Silakan login terlebih dahulu.');
        $this->getJson('/api/chat/unread')->assertStatus(401);
    }
}
