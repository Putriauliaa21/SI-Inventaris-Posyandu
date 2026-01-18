<?php

namespace App\Http\Controllers;

use App\Http\Requests\AlatRequest;
use App\Models\Alat;
use App\Models\KategoriAlat;

class AlatController extends Controller
{
    public function index()
    {
        $alat = Alat::with('kategori')->latest()->get();
        $kategori = KategoriAlat::all();

        return view('admin.alat', compact('alat', 'kategori'));
    }

    public function store(AlatRequest $request)
    {
        Alat::create($request->validated());

        return redirect()->back()
            ->with('success', 'Data alat berhasil ditambahkan');
    }

    public function update(AlatRequest $request, Alat $alat)
    {
        $alat->update($request->validated());

        return redirect()->back()
            ->with('success', 'Data alat berhasil diperbarui');
    }

    public function destroy(Alat $alat)
    {
        $alat->delete();

        return redirect()->back()
            ->with('success', 'Data alat berhasil dihapus');
    }
}
