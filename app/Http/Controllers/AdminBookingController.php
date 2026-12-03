<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminBookingController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $tanggal = $request->query('tanggal');

        $bookings = Booking::with(['pelanggan', 'court', 'payment'])
            ->when(in_array($status, Booking::STATUS, true), fn ($q) => $q->where('status', $status))
            ->when($tanggal, fn ($q) => $q->whereDate('tanggal', $tanggal))
            ->orderByDesc('tanggal')
            ->orderByDesc('jam_mulai')
            ->paginate(15)
            ->withQueryString();

        return view('admin.booking.index', compact('bookings', 'status', 'tanggal'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['confirmed', 'batal'])],
        ]);

        $booking->update(['status' => $data['status']]);

        return back()->with('success', 'Status booking berhasil diubah menjadi ' . $data['status'] . '.');
    }
}