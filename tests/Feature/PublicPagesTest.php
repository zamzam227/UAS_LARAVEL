<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Inspector;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_beranda_hanya_menampilkan_inspektor_tersedia(): void
    {
        Inspector::factory()->create(['nama' => 'Inspektor Siap']);
        Inspector::factory()->status('Sibuk')->create(['nama' => 'Inspektor Sibuk']);
        Inspector::factory()->status('Nonaktif')->create(['nama' => 'Inspektor Off']);

        $this->get('/')->assertOk()
            ->assertSee('Inspektor Siap')->assertDontSee('Inspektor Sibuk')->assertDontSee('Inspektor Off');
    }

    public function test_form_kontak_menyimpan_pesan(): void
    {
        $this->postJson('/api/contact', ['name' => 'Rina', 'email' => 'rina@x.test', 'message' => 'Halo admin'])
            ->assertOk()->assertJsonPath('message', 'Pesan berhasil dikirim.');

        $this->assertDatabaseHas('contact_messages', ['nama' => 'Rina', 'status' => 'Belum Dibaca']);
        $this->assertSame(1, ContactMessage::count());

        $this->postJson('/api/contact', ['name' => '', 'email' => 'bukan-email', 'message' => ''])
            ->assertStatus(422)->assertJsonPath('success', false);
    }

    public function test_seeder_menghasilkan_data_demo_yang_konsisten(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class); // aman dijalankan dua kali

        $this->assertDatabaseCount('users', 3);
        $this->assertDatabaseCount('listings', 14);
        $this->assertDatabaseCount('inspectors', 6);
        $this->assertDatabaseCount('conversations', 3);
        $this->assertDatabaseCount('messages', 6);

        // login akun demo memakai password Demo1234
        $this->post('/login', ['email' => 'pembeli@jbgarage.test', 'password' => 'Demo1234'])->assertRedirect('/');
        $this->getJson('/api/listings')->assertJsonCount(12, 'listings');
        $this->getJson('/api/chat/unread')->assertJsonPath('unread', 1);
    }
}
