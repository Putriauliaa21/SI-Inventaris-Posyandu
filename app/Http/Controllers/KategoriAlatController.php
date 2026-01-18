<?php

namespace App\Http\Controllers;

use App\Http\Requests\KategoriAlatRequest;
use App\Models\KategoriAlat;

class KategoriAlatController extends Controller
{
    public function index()
    {
        $kategori = KategoriAlat::latest()->get();
        return view('admin.kategori', compact('kategori'));
    }

    public function store(KategoriAlatRequest $request)
    {
        KategoriAlat::create($request->validated());

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori alat berhasil ditambahkan');
    }

    public function update(KategoriAlatRequest $request, KategoriAlat $kategori_alat)
    {
        $kategori_alat->update($request->validated());

        return redirect()->back()
            ->with('success', 'Kategori alat berhasil diperbarui');
    }

    public function destroy(KategoriAlat $kategori_alat)
    {
        $kategori_alat->delete();

        return redirect()->back()
            ->with('success', 'Kategori alat berhasil dihapus');
    }
}
