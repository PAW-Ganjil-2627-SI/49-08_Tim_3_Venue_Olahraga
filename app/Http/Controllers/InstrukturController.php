<?php

namespace App\Http\Controllers;

use App\Models\Instruktur;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InstrukturController extends Controller
{
    // READ + pencarian
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('q', ''));

        $daftar = Instruktur::query()
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('nama_instruktur', 'like', "%{$cari}%")
                      ->orWhere('nomor_lisensi', 'like', "%{$cari}%")
                      ->orWhere('cabang_olahraga', 'like', "%{$cari}%");
                });
            })
            ->orderByDesc('id')
            ->get();

        return view('admin.instruktur.index', compact('daftar', 'cari'));
    }

    // CREATE (form)
    public function create()
    {
        return view('admin.instruktur.create');
    }

    // CREATE (simpan)
    public function store(Request $request)
    {
        Instruktur::create($this->validasi($request));

        return redirect()->route('admin.instruktur.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    // UPDATE (form)
    public function edit(Instruktur $instruktur)
    {
        return view('admin.instruktur.edit', compact('instruktur'));
    }

    // UPDATE (simpan)
    public function update(Request $request, Instruktur $instruktur)
    {
        $instruktur->update($this->validasi($request, $instruktur->id));

        return redirect()->route('admin.instruktur.index')
            ->with('success', 'Data berhasil diperbarui');
    }

    // DELETE
    public function destroy(Instruktur $instruktur)
    {
        $instruktur->delete();

        return redirect()->route('admin.instruktur.index')
            ->with('success', 'Data berhasil dihapus');
    }

    private function validasi(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'nama_instruktur' => ['required', 'string', 'max:100'],
            'nomor_lisensi'   => ['required', 'string', 'max:50',
                                  Rule::unique('instruktur', 'nomor_lisensi')->ignore($ignoreId)],
            'cabang_olahraga' => ['required', 'string', 'max:50'],
            'mitra_venue'     => ['required', 'string', 'max:100'],
            'no_hp'           => ['nullable', 'string', 'max:20'],
            'status'          => ['required', Rule::in(['Aktif', 'Nonaktif'])],
        ], [
            'nama_instruktur.required' => 'Nama instruktur wajib diisi.',
            'nomor_lisensi.required'   => 'Nomor lisensi wajib diisi.',
            'nomor_lisensi.unique'     => 'Nomor lisensi sudah dipakai instruktur lain.',
            'cabang_olahraga.required' => 'Cabang olahraga wajib diisi.',
            'mitra_venue.required'     => 'Mitra venue wajib diisi.',
            'status.in'                => 'Status tidak valid.',
        ]);
    }
}
