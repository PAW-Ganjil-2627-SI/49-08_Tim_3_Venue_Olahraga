
<?php

namespace App\Http\Controllers;

use App\Models\Court;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourtController extends Controller
{
    // Daftar lapangan untuk user
    public function index()
    {
        $courts = Court::where('status', 'aktif')
            ->orderBy('nama')
            ->paginate(9);

        return view('lapangan.index', compact('courts'));
    }

    // Daftar lapangan untuk admin
    public function adminIndex(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $courts = Court::when($q !== '', function ($query) use ($q) {
            $query->where('nama', 'like', "%{$q}%")
                ->orWhere('jenis_olahraga', 'like', "%{$q}%");
        })->orderByDesc('id')->paginate(10)->withQueryString();

        return view('admin.lapangan.index', compact('courts', 'q'));
    }

    public function create()
    {
        return view('admin.lapangan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'jenis_olahraga' => 'required|string|max:50',
            'harga_per_jam' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string',
            'jam_buka' => 'required|date_format:H:i',
            'jam_tutup' => 'required|date_format:H:i|after:jam_buka',
            'status' => ['required', Rule::in(Court::STATUS)],
        ]);

        Court::create($data);

        return redirect()->route('admin.lapangan.index')
            ->with('success', 'Lapangan berhasil ditambahkan.');
    }

    public function edit(Court $court)
    {
        return view('admin.lapangan.edit', compact('court'));
    }

    public function update(Request $request, Court $court)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'jenis_olahraga' => 'required|string|max:50',
            'harga_per_jam' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string',
            'jam_buka' => 'required|date_format:H:i',
            'jam_tutup' => 'required|date_format:H:i|after:jam_buka',
            'status' => ['required', Rule::in(Court::STATUS)],
        ]);

        $court->update($data);

        return redirect()->route('admin.lapangan.index')
            ->with('success', 'Data lapangan berhasil diperbarui.');
    }

    public function destroy(Court $court)
    {
        if ($court->bookings()->exists()) {
            return back()->with(
                'error',
                'Lapangan tidak bisa dihapus karena sudah memiliki riwayat booking.'
            );
        }

        $court->delete();

        return redirect()->route('admin.lapangan.index')
            ->with('success', 'Lapangan berhasil dihapus.');
    }
}
