<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Court;
use App\Models\Payment;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        $stats = null;
        $terbaru = collect();
        $bookingSaya = collect();

        if ($user->isAdmin()) {
            $stats = [
                'total' => Pelanggan::count(),
                'admin' => Pelanggan::where('role', 'admin')->count(),
                'level' => Pelanggan::selectRaw('level_member, COUNT(*) as total')
                    ->groupBy('level_member')
                    ->pluck('total', 'level_member'),
                'lapangan_aktif' => Court::where('status', 'aktif')->count(),
                'booking_hari_ini' => Booking::whereDate('tanggal', today())->where('status', '!=', 'batal')->count(),
                'menunggu_verifikasi' => Payment::where('status', 'menunggu_verifikasi')->count(),
                'pendapatan_bulan_ini' => Payment::where('status', 'lunas')
                    ->where('updated_at', '>=', now()->startOfMonth())
                    ->sum('jumlah'),
            ];
            $terbaru = Pelanggan::orderByDesc('id')->take(5)->get();
        } else {
            $bookingSaya = $user->bookings()
                ->with(['court', 'payment'])
                ->orderByDesc('tanggal')
                ->orderByDesc('jam_mulai')
                ->take(3)
                ->get();
        }

        return view('dashboard', compact('user', 'stats', 'terbaru', 'bookingSaya'));
    }
}