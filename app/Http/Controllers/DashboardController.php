<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\KategoriAlat;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalAlat'     => Alat::count(),
            'totalKategori' => KategoriAlat::count(),
            'alatBaik'      => Alat::where('kondisi', 'Baik')->count(),
            'alatRusak'     => Alat::whereIn('kondisi', ['Rusak', 'Perlu Perbaikan'])->count(),
        ]);
    }
}
