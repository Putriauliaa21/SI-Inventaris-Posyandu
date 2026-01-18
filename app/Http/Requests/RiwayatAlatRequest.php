<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RiwayatAlatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'alat_id'    => 'required|exists:alat,id',
            'tanggal'    => 'required|date',
            'jenis'      => 'required|in:Peminjaman,Pengembalian,Perawatan',
            'kondisi'    => 'required|in:Baik,Rusak,Perbaikan',
            'keterangan' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'alat_id.required' => 'Alat wajib dipilih',
            'alat_id.exists'   => 'Alat tidak valid',
            'tanggal.required' => 'Tanggal wajib diisi',
            'jenis.required'   => 'Jenis riwayat wajib dipilih',
            'kondisi.required' => 'Kondisi alat wajib dipilih',
        ];
    }
}
