<?php

namespace Tests\Feature;

use App\Models\Alat;
use App\Models\Booking;
use App\Models\Court;
use App\Models\Pelanggan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TransaksiTest extends TestCase
{
    use RefreshDatabase;
    protected $seed = true;

    private function user() { return Pelanggan::where('role', 'user')->first(); }
    private function admin() { return Pelanggan::where('role', 'admin')->first(); }

    public function test_halaman_user_dan_admin_terbuka(): void
    {
        $b = Booking::first();
        foreach (['/', '/jadwal', '/booking', '/booking/create', "/booking/{$b->id}", '/pembayaran/' . Booking::where('status', 'pending')->first()->id] as $url) {
            $this->actingAs($this->user())->get($url)->assertOk();
        }
        foreach (['/', '/admin/booking', '/admin/pembayaran', "/booking/{$b->id}"] as $url) {
            $this->actingAs($this->admin())->get($url)->assertOk();
        }
        $this->actingAs($this->admin())->get('/')->assertSee('Booking Hari Ini')->assertSee('Kelola Booking');
        $this->actingAs($this->user())->get('/')->assertSee('Booking Terakhir Saya')->assertDontSee('Segera Hadir');
    }

    public function test_jadwal_menandai_slot_terisi(): void
    {
        $court = Court::where('nama', 'Lapangan Badminton 1')->first();
        $this->actingAs($this->user())
            ->get('/jadwal?court_id=' . $court->id . '&tanggal=' . today()->addDay()->toDateString())
            ->assertOk()->assertSee('16:00 - 17:00')->assertSee('Terisi');
    }

    public function test_booking_baru_dengan_alat_dan_total_benar(): void
    {
        $court = Court::where('nama', 'Lapangan Basket')->first();
        $rompi = Alat::where('nama_alat', 'Rompi Latihan Orange')->first();

        $this->actingAs($this->user())->post('/booking', [
            'court_id' => $court->id, 'tanggal' => today()->addDays(3)->toDateString(),
            'jam_mulai' => '10:00', 'durasi' => 2, 'alat' => [$rompi->id => 4],
        ])->assertSessionHasNoErrors();

        $b = Booking::latest('id')->first();
        $this->assertSame(2 * 100000 + 4 * 5000, (int) $b->total_harga);
        $this->assertSame('belum_bayar', $b->payment->status);
    }

    public function test_tolak_jam_bentrok_luar_jam_dan_stok_kurang(): void
    {
        $u = $this->user();
        $badminton = Court::where('nama', 'Lapangan Badminton 1')->first();
        $futsal = Court::where('nama', 'Lapangan Futsal A')->first();
        $raket = Alat::where('nama_alat', 'Raket Badminton Yonex')->first();
        $besok = today()->addDay()->toDateString();

        $this->actingAs($u)->post('/booking', ['court_id' => $badminton->id, 'tanggal' => $besok, 'jam_mulai' => '15:00', 'durasi' => 2])
            ->assertSessionHasErrors('jam_mulai');
        $this->actingAs($u)->post('/booking', ['court_id' => $badminton->id, 'tanggal' => $besok, 'jam_mulai' => '21:00', 'durasi' => 2])
            ->assertSessionHasErrors('jam_mulai');
        $this->actingAs($u)->post('/booking', ['court_id' => $futsal->id, 'tanggal' => $besok, 'jam_mulai' => '16:00', 'durasi' => 1, 'alat' => [$raket->id => 9]])
            ->assertSessionHasErrors("alat.{$raket->id}");
        $this->actingAs($u)->post('/booking', ['court_id' => $badminton->id, 'tanggal' => $besok, 'jam_mulai' => '17:00', 'durasi' => 1])
            ->assertSessionHasNoErrors();
    }

    public function test_alur_pembayaran_dan_hak_akses(): void
    {
        Storage::fake('public');
        $b = Booking::where('status', 'pending')->first();
        $lain = Pelanggan::create(['nama' => 'Orang Lain', 'email' => 'lain@venue.test', 'password' => 'rahasia123', 'role' => 'user', 'level_member' => 'Basic']);

        $this->actingAs($lain)->get("/booking/{$b->id}")->assertForbidden();
        $this->actingAs($this->user())->get('/admin/pembayaran')->assertForbidden();

        $this->actingAs($this->user())->post("/pembayaran/{$b->id}", ['bukti' => UploadedFile::fake()->image('bukti.jpg')]);
        $p = $b->payment->fresh();
        $this->assertSame('menunggu_verifikasi', $p->status);

        $this->actingAs($this->admin())->patch("/admin/pembayaran/{$p->id}/verifikasi");
        $this->assertSame('lunas', $p->fresh()->status);
        $this->assertSame('confirmed', $b->fresh()->status);
    }
}