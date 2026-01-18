<?php

namespace App\Http\Controllers;

use App\Http\Requests\RiwayatAlatRequest;
use App\Models\Alat;
use App\Models\RiwayatAlat;
use Illuminate\Http\Request;

class RiwayatAlatController extends Controller
{
    public function index()
    {
        $riwayat = RiwayatAlat::with('alat')->latest()->get();
        $alat    = Alat::orderBy('nama_alat')->get();

        return view('admin.riwayatAlat', compact('riwayat', 'alat'));
    }

    public function store(RiwayatAlatRequest $request)
    {
        RiwayatAlat::create($request->validated());
        return back()->with('success', 'Riwayat alat berhasil ditambahkan');
    }

    public function update(RiwayatAlatRequest $request, RiwayatAlat $riwayatAlat)
    {
        $riwayatAlat->update($request->validated());
        return back()->with('success', 'Riwayat alat berhasil diperbarui');
    }

    public function destroy(RiwayatAlat $riwayatAlat)
    {
        $riwayatAlat->delete();
        return back()->with('success', 'Riwayat alat berhasil dihapus');
    }
}
