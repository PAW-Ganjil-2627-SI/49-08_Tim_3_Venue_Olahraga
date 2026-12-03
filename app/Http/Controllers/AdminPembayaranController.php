<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminPembayaranController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $payments = Payment::with(['booking.pelanggan', 'booking.court'])
            ->when(in_array($status, Payment::STATUS, true), fn ($q) => $q->where('status', $status))
            ->orderByRaw("CASE WHEN status = 'menunggu_verifikasi' THEN 0 ELSE 1 END")
            ->orderByDesc('updated_at')
            ->paginate(15)
            ->withQueryString();

        // Ringkasan pendapatan (hanya pembayaran lunas)
        $awalBulan = now()->startOfMonth();
        $ringkasan = [
            'bulan_ini' => Payment::where('status', 'lunas')->where('updated_at', '>=', $awalBulan)->sum('jumlah'),
            'total' => Payment::where('status', 'lunas')->sum('jumlah'),
            'menunggu' => Payment::where('status', 'menunggu_verifikasi')->count(),
        ];

        // Pendapatan 6 bulan terakhir, dikelompokkan per bulan
        $perBulan = Payment::where('status', 'lunas')
            ->where('updated_at', '>=', now()->subMonths(5)->startOfMonth())
            ->get()
            ->groupBy(fn ($p) => $p->updated_at->format('Y-m'))
            ->map(fn ($grup) => $grup->sum('jumlah'))
            ->sortKeys();

        return view('admin.pembayaran.index', compact('payments', 'status', 'ringkasan', 'perBulan'));
    }

    public function verifikasi(Payment $payment)
    {
        $payment->update(['status' => 'lunas']);
        $payment->booking->update(['status' => 'confirmed']);

        return back()->with('success', 'Pembayaran diverifikasi. Booking otomatis dikonfirmasi.');
    }

    public function tolak(Payment $payment)
    {
        if ($payment->bukti) {
            Storage::disk('public')->delete($payment->bukti);
        }

        $payment->update(['status' => 'belum_bayar', 'bukti' => null]);

        return back()->with('success', 'Bukti pembayaran ditolak. Pelanggan perlu mengunggah ulang.');
    }
}