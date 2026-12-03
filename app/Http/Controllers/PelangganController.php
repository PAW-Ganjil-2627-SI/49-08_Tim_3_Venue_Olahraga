<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $level = $request->query('level');

        $pelangganList = Pelanggan::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('nama', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('no_telepon', 'like', "%{$q}%");
                });
            })
            ->when(in_array($level, Pelanggan::LEVELS, true), fn ($query) => $query->where('level_member', $level))
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pelanggan.index', compact('pelangganList', 'q', 'level'));
    }

    public function create()
    {
        return view('admin.pelanggan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        Pelanggan::create($data);

        return redirect()->route('admin.pelanggan.index')->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function show(Pelanggan $pelanggan)
    {
        return view('admin.pelanggan.show', compact('pelanggan'));
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('admin.pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $data = $request->validate($this->rules($pelanggan));

        if (empty($data['password'])) {
            unset($data['password']);
        }

        // Admin tidak boleh menurunkan role akunnya sendiri
        if ($pelanggan->is($request->user())) {
            $data['role'] = $pelanggan->role;
        }

        $pelanggan->update($data);

        return redirect()->route('admin.pelanggan.index')->with('success', 'Data pelanggan berhasil diperbarui.');
    }

       public function destroy(Request $request, Pelanggan $pelanggan)
    {
        if ($pelanggan->is($request->user())) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang dipakai login.');
        }

        // Jangan hapus pelanggan yang punya riwayat booking, supaya data booking & pembayaran tidak ikut hilang
        $jumlahBooking = $pelanggan->bookings()->count();
        if ($jumlahBooking > 0) {
            return back()->with('error', "Pelanggan \"{$pelanggan->nama}\" tidak bisa dihapus karena punya {$jumlahBooking} riwayat booking.");
        }

        $pelanggan->delete();

        return redirect()->route('admin.pelanggan.index')->with('success', 'Pelanggan berhasil dihapus.');
    }

    private function rules(?Pelanggan $pelanggan = null): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', Rule::unique('pelanggan', 'email')->ignore($pelanggan?->id)],
            'password' => [$pelanggan ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
            'no_telepon' => ['nullable', 'string', 'max:15'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'level_member' => ['required', Rule::in(Pelanggan::LEVELS)],
            'role' => ['required', Rule::in(Pelanggan::ROLES)],
        ];
    }
}