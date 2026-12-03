<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Booking;
use App\Models\Court;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    // Riwayat booking milik user yang login
    public function index(Request $request)
    {
        $bookings = $request->user()->bookings()
            ->with(['court', 'payment'])
            ->orderByDesc('tanggal')
            ->orderByDesc('jam_mulai')
            ->paginate(10);

        return view('booking.index', compact('bookings'));
    }

    public function create(Request $request)
    {
        $courts = Court::where('status', 'aktif')->orderBy('nama')->get();
        $alats = Alat::where('kondisi', '!=', 'Rusak Berat')->where('stok', '>', 0)->orderBy('nama_alat')->get();

        $pilih = [
            'court_id' => $request->query('court_id'),
            'tanggal' => $request->query('tanggal', today()->toDateString()),
            'jam_mulai' => $request->query('jam_mulai'),
        ];

        return view('booking.create', compact('courts', 'alats', 'pilih'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'court_id' => ['required', Rule::exists('courts', 'id')->where('status', 'aktif')],
            'tanggal' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'durasi' => ['required', 'integer', 'min:1', 'max:5'],
            'alat' => ['nullable', 'array'],
            'alat.*' => ['nullable', 'integer', 'min:0'],
        ], [
            'court_id.exists' => 'Lapangan tidak tersedia.',
            'tanggal.after_or_equal' => 'Tanggal tidak boleh sebelum hari ini.',
        ]);

        $court = Court::findOrFail($data['court_id']);
        $mulai = Carbon::parse($data['tanggal'] . ' ' . $data['jam_mulai']);
        $selesai = $mulai->copy()->addHours((int) $data['durasi']);

        // 1. Harus di dalam jam operasional lapangan
        $buka = substr($court->jam_buka, 0, 5);
        $tutup = substr($court->jam_tutup, 0, 5);
        if ($mulai->format('H:i') < $buka || ! $selesai->isSameDay($mulai) || $selesai->format('H:i') > $tutup) {
            return back()->withInput()->withErrors([
                'jam_mulai' => "Lapangan ini hanya buka pukul {$buka} - {$tutup}.",
            ]);
        }

        // 2. Tidak boleh jam yang sudah lewat
        if ($mulai->isPast()) {
            return back()->withInput()->withErrors(['jam_mulai' => 'Jam mulai sudah lewat.']);
        }

        $jamMulai = $mulai->format('H:i:s');
        $jamSelesai = $selesai->format('H:i:s');

        // 3. Tidak boleh bentrok dengan booking lain di lapangan yang sama
        if (Booking::bentrok($court->id, $data['tanggal'], $jamMulai, $jamSelesai)->exists()) {
            return back()->withInput()->withErrors([
                'jam_mulai' => 'Jam tersebut sudah dibooking. Cek halaman Jadwal untuk melihat jam yang kosong.',
            ]);
        }

        // 4. Cek stok alat yang ikut disewa
        $alatDipilih = collect($data['alat'] ?? [])->map(fn ($j) => (int) $j)->filter(fn ($j) => $j > 0);
        $daftarAlat = Alat::whereIn('id', $alatDipilih->keys())->get()->keyBy('id');
        $rincianAlat = [];

        foreach ($alatDipilih as $alatId => $jumlah) {
            $alat = $daftarAlat->get($alatId);
            if (! $alat) {
                continue;
            }

            $sisa = $alat->sisaStok($data['tanggal'], $jamMulai, $jamSelesai);
            if ($jumlah > $sisa) {
                return back()->withInput()->withErrors([
                    "alat.$alatId" => "Stok {$alat->nama_alat} pada jam itu hanya tersisa {$sisa}.",
                ]);
            }

            $rincianAlat[$alatId] = [
                'jumlah' => $jumlah,
                'harga_satuan' => (int) $alat->tarif_sewa,
                'subtotal' => $jumlah * (int) $alat->tarif_sewa,
            ];
        }

        $hargaLapangan = (int) $data['durasi'] * (int) $court->harga_per_jam;
        $total = $hargaLapangan + array_sum(array_column($rincianAlat, 'subtotal'));

        // 5. Simpan booking + alat + tagihan pembayaran sekaligus
        $booking = DB::transaction(function () use ($request, $court, $data, $jamMulai, $jamSelesai, $total, $rincianAlat) {
            $booking = Booking::create([
                'pelanggan_id' => $request->user()->id,
                'court_id' => $court->id,
                'tanggal' => $data['tanggal'],
                'jam_mulai' => $jamMulai,
                'jam_selesai' => $jamSelesai,
                'total_harga' => $total,
                'status' => 'pending',
            ]);

            $booking->alats()->attach($rincianAlat);

            $booking->payment()->create([
                'jumlah' => $total,
                'status' => 'belum_bayar',
            ]);

            return $booking;
        });

        return redirect()->route('booking.show', $booking)
            ->with('success', 'Booking berhasil dibuat. Silakan lakukan pembayaran.');
    }

    public function show(Request $request, Booking $booking)
    {
        $this->pastikanPemilik($request, $booking);

        $booking->load(['court', 'payment', 'alats']);

        return view('booking.show', compact('booking'));
    }

    public function batal(Request $request, Booking $booking)
    {
        $this->pastikanPemilik($request, $booking);

        if (! $booking->bisaDibatalkan()) {
            return back()->with('error', 'Booking ini tidak bisa dibatalkan.');
        }

        $booking->update(['status' => 'batal']);

        return redirect()->route('booking.index')->with('success', 'Booking berhasil dibatalkan.');
    }

    private function pastikanPemilik(Request $request, Booking $booking): void
    {
        abort_unless(
            (int) $booking->pelanggan_id === (int) $request->user()->id || $request->user()->isAdmin(),
            403
        );
    }
}