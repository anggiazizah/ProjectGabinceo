<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BahanBakuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('bahanBaku')?->id;

        return [
            'nama'         => ['required', 'string', 'max:100', Rule::unique('bahan_baku', 'nama')->ignore($id)],
            'satuan'       => ['required', 'string', 'max:20'],
            'stok'         => ['required', 'numeric', 'min:0', 'max:99999999'],
            'stok_minimum' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'keterangan'   => ['nullable', 'string', 'max:500'],
            'supplier_id'  => ['nullable', 'exists:suppliers,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required'         => 'Nama bahan wajib diisi.',
            'nama.unique'           => 'Nama bahan sudah terdaftar.',
            'satuan.required'       => 'Satuan wajib diisi (contoh: kg, liter, pcs).',
            'stok.required'         => 'Stok wajib diisi.',
            'stok.numeric'          => 'Stok harus berupa angka.',
            'stok.min'              => 'Stok tidak boleh negatif.',
            'stok_minimum.required' => 'Stok minimum wajib diisi.',
            'stok_minimum.numeric'  => 'Stok minimum harus berupa angka.',
            'stok_minimum.min'      => 'Stok minimum tidak boleh negatif.',
            'supplier_id.exists'    => 'Supplier tidak ditemukan.',
        ];
    }
}
