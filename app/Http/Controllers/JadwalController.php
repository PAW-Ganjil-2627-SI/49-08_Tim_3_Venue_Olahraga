<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Court;
use Carbon\Carbon;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $courts = Court::where('status', 'aktif')->orderBy('nama')->get();
        $court = $courts->firstWhere('id', (int) $request->query('court_id')) ?? $courts->first();

        $tanggal = $request->query('tanggal');
        if (! $tanggal || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
            $tanggal = today()->toDateString();
        }

        $slots = [];

        if ($court) {
            $bookings = Booking::where('court_id', $court->id)
                ->whereDate('tanggal', $tanggal)
                ->where('status', '!=', 'batal')
                ->get();

            $jam = Carbon::parse($tanggal . ' ' . substr($court->jam_buka, 0, 5));
            $tutup = Carbon::parse($tanggal . ' ' . substr($court->jam_tutup, 0, 5));

            while ($jam->lt($tutup)) {
                $mulai = $jam->format('H:i:s');
                $selesai = $jam->copy()->addHour()->format('H:i:s');

                $terisi = $bookings->contains(
                    fn ($b) => $b->jam_mulai < $selesai && $b->jam_selesai > $mulai
                );

                $slots[] = [
                    'mulai' => $jam->format('H:i'),
                    'selesai' => $jam->copy()->addHour()->format('H:i'),
                    'status' => $terisi ? 'terisi' : ($jam->isPast() ? 'lewat' : 'tersedia'),
                ];

                $jam->addHour();
            }
        }

        return view('jadwal.index', compact('courts', 'court', 'tanggal', 'slots'));
    }
}
