<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AlatRequest extends FormRequest
{
    /**
     * Tentukan apakah user boleh mengakses request ini
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi form alat
     */
    public function rules(): array
    {
        return [
            'nama_alat' => 'required|string|max:255',
            'stok'       => 'required|integer|min:1',
        ];
    }

    /**
     * Pesan error custom
     */
    public function messages(): array
    {
        return [
            'nama_alat.required' => 'Nama alat wajib diisi.',
            'nama_alat.string'   => 'Nama alat harus berupa teks.',
            'nama_alat.max'      => 'Nama alat maksimal 255 karakter.',

            'stok.required'      => 'Stok wajib diisi.',
            'stok.integer'       => 'Stok harus berupa angka.',
            'stok.min'           => 'Stok minimal 1.',
        ];
    }
}