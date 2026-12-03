<?php

namespace App\Http\Controllers;

use App\Models\Court;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourtController extends Controller
{
    // USER: daftar lapangan aktif (route: lapangan.index)
    public function daftar()
    {
        $courts = Court::where('status', 'aktif')->orderBy('nama')->get();

        return view('lapangan.index', compact('courts'));
    }

    // ADMIN: kelola lapangan (route: admin.lapangan.*)
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));

        $courts = Court::query()
            ->when($cari !== '', fn ($q) => $q->where('nama', 'like', "%{$cari}%")
                ->orWhere('jenis_olahraga', 'like', "%{$cari}%"))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.lapangan.index', compact('courts', 'cari'));
    }

    public function create()
    {
        return view('admin.lapangan.create', ['court' => new Court()]);
    }

    public function store(Request $request)
    {
        Court::create($this->validasi($request));

        return redirect()->route('admin.lapangan.index')->with('success', 'Lapangan berhasil ditambahkan.');
    }

    public function edit(Court $court)
    {
        return view('admin.lapangan.edit', compact('court'));
    }

    public function update(Request $request, Court $court)
    {
        $court->update($this->validasi($request));

        return redirect()->route('admin.lapangan.index')->with('success', 'Lapangan berhasil diperbarui.');
    }

       public function destroy(Court $court)
    {
        // Jangan hapus lapangan yang punya riwayat booking, supaya data booking & pembayaran tidak ikut hilang
        $jumlahBooking = $court->bookings()->count();
        if ($jumlahBooking > 0) {
            return back()->with('error', "Lapangan \"{$court->nama}\" tidak bisa dihapus karena punya {$jumlahBooking} riwayat booking. "
                . 'Ubah Status Booking menjadi Nonaktif agar tidak bisa dipesan lagi.');
        }

        $court->delete();

        return redirect()->route('admin.lapangan.index')->with('success', 'Lapangan berhasil dihapus.');
    }
    
    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama'            => ['required', 'string', 'max:100'],
            'jenis_olahraga'  => ['required', 'string', 'max:50'],
            'jenis_permukaan' => ['nullable', Rule::in(Court::PERMUKAAN)],
            'panjang'         => ['nullable', 'numeric', 'min:0'],
            'lebar'           => ['nullable', 'numeric', 'min:0'],
            'harga_per_jam'   => ['required', 'integer', 'min:0'],
            'jam_buka'        => ['required', 'date_format:H:i'],
            'jam_tutup'       => ['required', 'date_format:H:i', 'after:jam_buka'],
            'status'          => ['required', Rule::in(Court::STATUS)],
            'status_fisik'    => ['required', Rule::in(Court::STATUS_FISIK)],
            'deskripsi'       => ['nullable', 'string'],
        ]);
    }
}