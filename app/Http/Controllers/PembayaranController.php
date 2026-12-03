<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    // Form upload bukti bayar untuk satu booking
    public function create(Request $request, Booking $booking)
    {
        abort_unless((int) $booking->pelanggan_id === (int) $request->user()->id, 403);

        $booking->load('court');
        $payment = $this->tagihan($booking);

        if ($booking->status === 'batal') {
            return redirect()->route('booking.show', $booking)->with('error', 'Booking ini sudah dibatalkan.');
        }

        if ($payment->status === 'lunas') {
            return redirect()->route('booking.show', $booking)->with('success', 'Booking ini sudah lunas.');
        }

        return view('pembayaran.create', compact('booking', 'payment'));
    }

    public function store(Request $request, Booking $booking)
    {
        abort_unless((int) $booking->pelanggan_id === (int) $request->user()->id, 403);

        $request->validate([
            'bukti' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ], [
            'bukti.required' => 'Bukti pembayaran wajib diunggah.',
            'bukti.mimes' => 'Bukti harus berupa JPG, PNG, atau PDF.',
            'bukti.max' => 'Ukuran file maksimal 2 MB.',
        ]);

        $payment = $this->tagihan($booking);

        if ($booking->status === 'batal' || $payment->status === 'lunas') {
            return redirect()->route('booking.show', $booking)->with('error', 'Pembayaran untuk booking ini tidak bisa diubah.');
        }

        // Hapus bukti lama kalau upload ulang
        if ($payment->bukti) {
            Storage::disk('public')->delete($payment->bukti);
        }

        $payment->update([
            'bukti' => $request->file('bukti')->store('bukti', 'public'),
            'status' => 'menunggu_verifikasi',
        ]);

        return redirect()->route('booking.show', $booking)
            ->with('success', 'Bukti pembayaran terkirim. Tunggu verifikasi admin.');
    }

    // Ambil tagihan booking; kalau belum ada (data lama), buat otomatis
    private function tagihan(Booking $booking)
    {
        return $booking->payment ?? $booking->payment()->create([
            'jumlah' => $booking->total_harga,
            'status' => 'belum_bayar',
        ]);
    }
}