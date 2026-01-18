<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AlatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kode_alat' => [
                'required',
                Rule::unique('alat')->ignore($this->alat),
            ],
            'nama_alat' => 'required|string|max:150',
            'kategori_alat_id' => 'required|exists:kategori_alat,id',
            'kondisi' => 'required',
            'jumlah' => 'required|integer|min:1',
            'lokasi' => 'nullable|string',
        ];
    }
}
