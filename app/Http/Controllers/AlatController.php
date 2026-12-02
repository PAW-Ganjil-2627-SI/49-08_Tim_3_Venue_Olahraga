<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use Illuminate\Http\Request;

class AlatController extends Controller
{
    private function rules(): array
    {
        return [
            'nama_alat'  => 'required|string|max:100',
            'kategori'   => 'required|in:Raket,Bola,Rompi,Lainnya',
            'kondisi'    => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'stok'       => 'required|integer|min:0',
            'tarif_sewa' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ];
    }

    public function index()
    {
        $alats = Alat::latest()->paginate(10);
        return view('admin.alat.index', compact('alats'));
    }

    public function create()
    {
        return view('admin.alat.create');
    }

    public function store(Request $request)
    {
        Alat::create($request->validate($this->rules()));
        return redirect()->route('admin.alat.index')->with('success', 'Data alat berhasil ditambahkan.');
    }

    public function show(Alat $alat)
    {
        return view('admin.alat.show', compact('alat'));
    }

    public function edit(Alat $alat)
    {
        return view('admin.alat.edit', compact('alat'));
    }

    public function update(Request $request, Alat $alat)
    {
        $alat->update($request->validate($this->rules()));
        return redirect()->route('admin.alat.index')->with('success', 'Data alat berhasil diperbarui.');
    }

    public function destroy(Alat $alat)
    {
        $alat->delete();
        return redirect()->route('admin.alat.index')->with('success', 'Data alat berhasil dihapus.');
    }
}