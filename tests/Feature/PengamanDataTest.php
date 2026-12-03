<?php

namespace Tests\Feature;

use App\Models\Alat;
use App\Models\Court;
use App\Models\Pelanggan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PengamanDataTest extends TestCase
{
    use RefreshDatabase;
    protected $seed = true;

    private function admin() { return Pelanggan::where('role', 'admin')->first(); }

    public function test_lapangan_yang_punya_booking_tidak_bisa_dihapus(): void
    {
        $futsal = Court::where('nama', 'Lapangan Futsal A')->first();   // punya booking dari seeder
        $basket = Court::where('nama', 'Lapangan Basket')->first();     // belum punya booking

        $this->actingAs($this->admin())->delete("/admin/lapangan/{$futsal->id}")->assertSessionHas('error');
        $this->assertModelExists($futsal);

        $this->actingAs($this->admin())->delete("/admin/lapangan/{$basket->id}")->assertSessionHas('success');
        $this->assertModelMissing($basket);
    }

    public function test_alat_yang_pernah_disewa_tidak_bisa_dihapus(): void
    {
        $raket = Alat::where('nama_alat', 'Raket Badminton Yonex')->first(); // dipakai di booking seeder
        $bola = Alat::where('nama_alat', 'Bola Futsal Molten')->first();      // belum pernah disewa

        $this->actingAs($this->admin())->delete("/admin/alat/{$raket->id}")->assertSessionHas('error');
        $this->assertModelExists($raket);

        $this->actingAs($this->admin())->delete("/admin/alat/{$bola->id}")->assertSessionHas('success');
        $this->assertModelMissing($bola);
    }

    public function test_pelanggan_yang_punya_booking_tidak_bisa_dihapus(): void
    {
        $user = Pelanggan::where('email', 'user@venue.test')->first();
        $baru = Pelanggan::create(['nama' => 'Tanpa Booking', 'email' => 'baru@venue.test', 'password' => 'rahasia123', 'role' => 'user', 'level_member' => 'Basic']);

        $this->actingAs($this->admin())->delete("/admin/pelanggan/{$user->id}")->assertSessionHas('error');
        $this->assertModelExists($user);

        $this->actingAs($this->admin())->delete("/admin/pelanggan/{$baru->id}")->assertSessionHas('success');
        $this->assertModelMissing($baru);
    }

    public function test_pesan_error_tampil_di_halaman(): void
    {
        $futsal = Court::where('nama', 'Lapangan Futsal A')->first();

        $this->actingAs($this->admin())
            ->from('/admin/lapangan')
            ->followingRedirects()
            ->delete("/admin/lapangan/{$futsal->id}")
            ->assertSee('tidak bisa dihapus');
    }
}