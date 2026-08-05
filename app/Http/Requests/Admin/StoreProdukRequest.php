<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreProdukRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check() && Auth::user()->hasRole('Admin');
    }

    public function rules(): array
    {
        return [
            'kategori_id' => 'required|exists:kategori,id',
            'kode_produk' => 'required|string|unique:produk,kode_produk|max:50',
            'nama_produk' => 'required|string|max:255',
            'slug' => 'required|string|unique:produk,slug|max:255',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'berat' => 'nullable|integer|min:0',
            'status_produk' => 'required|in:aktif,nonaktif',
            'produk_unggulan' => 'nullable|boolean',
            'gambar' => 'nullable|array',
            'gambar.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ];
    }
}
