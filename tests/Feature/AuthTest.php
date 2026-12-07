<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_login_dan_register_tampil(): void
    {
        $this->get('/login')->assertOk()->assertSee('Masuk ke JB GARAGE');
        $this->get('/register')->assertOk()->assertSee('Buat Akun JB GARAGE');
    }

    public function test_registrasi_berhasil_menyimpan_user_dengan_password_ter_hash(): void
    {
        $this->post('/register', [
            'name' => 'Budi Santoso', 'email' => 'Budi@Example.com', 'role' => 'penjual',
            'password' => 'Rahasia123', 'password_confirmation' => 'Rahasia123', 'setuju' => '1',
        ])->assertRedirect('/login');

        $user = User::where('email', 'budi@example.com')->firstOrFail();
        $this->assertSame('penjual', $user->role);
        $this->assertNotSame('Rahasia123', $user->password);
        $this->assertTrue(password_verify('Rahasia123', $user->password));
    }

    public function test_registrasi_menolak_data_tidak_valid(): void
    {
        User::factory()->create(['email' => 'ada@example.com']);

        $this->from('/register')->post('/register', [
            'name' => 'Bu', 'email' => 'ada@example.com', 'role' => 'admin',
            'password' => 'abc', 'password_confirmation' => 'xyz',
        ])->assertRedirect('/register')
          ->assertSessionHasErrors(['name', 'email', 'role', 'password', 'setuju']);

        $this->assertSame(1, User::count());
    }

    public function test_login_logout_dan_redirect_ke_halaman_tujuan(): void
    {
        $user = User::factory()->seller()->create(['email' => 'penjual@x.test']);

        // Tamu membuka halaman terlindungi -> diarahkan ke login, lalu kembali setelah login
        $this->get('/jual')->assertRedirect('/login');
        $this->post('/login', ['email' => 'PENJUAL@x.test', 'password' => 'Demo1234'])->assertRedirect('/jual');
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_login_salah_ditolak(): void
    {
        User::factory()->create(['email' => 'a@x.test']);

        $this->from('/login')->post('/login', ['email' => 'a@x.test', 'password' => 'salah'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['email' => 'Email atau password salah.']);
        $this->assertGuest();
    }

    public function test_user_yang_sudah_login_tidak_bisa_membuka_halaman_login(): void
    {
        $this->actingAs(User::factory()->create())->get('/login')->assertRedirect('/');
    }

    public function test_pembeli_tidak_bisa_membuka_halaman_penjual(): void
    {
        $this->actingAs(User::factory()->buyer()->create());

        $this->get('/dashboard')->assertRedirect('/')->assertSessionHas('error');
        $this->get('/jual')->assertRedirect('/');
    }

    public function test_penjual_bisa_membuka_dashboard_dan_jual(): void
    {
        $this->actingAs(User::factory()->seller()->create());

        $this->get('/dashboard')->assertOk()->assertSee('Dashboard Penjual');
        $this->get('/jual')->assertOk()->assertSee('Pasang Iklan Kendaraan');
        $this->get('/chat')->assertOk();
    }

    public function test_navbar_menampilkan_menu_sesuai_peran(): void
    {
        $this->get('/')->assertSee('Masuk')->assertDontSee('Dashboard Penjual');
        $this->actingAs(User::factory()->buyer()->create())->get('/')->assertDontSee('Dashboard Penjual')->assertSee('Keluar');
        $this->actingAs(User::factory()->seller()->create())->get('/')->assertSee('Dashboard Penjual');
    }
}
