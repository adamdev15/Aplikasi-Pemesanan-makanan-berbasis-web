<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdateSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check() && Auth::user()->hasRole('Admin');
    }
    public function rules(): array
    {
        return [
            'nama_toko' => 'required|string|max:255',
            'deskripsi_toko' => 'nullable|string',
            'email' => 'nullable|email|max:255',
            'nomor_whatsapp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'link_maps' => 'nullable|url',
            'jam_operasional' => 'nullable|string',
            'instagram' => 'nullable|url|max:255',
            'facebook' => 'nullable|url|max:255',
            'tiktok' => 'nullable|url|max:255',
            'midtrans_client_key' => 'nullable|string',
            'midtrans_server_key' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'favicon' => 'nullable|image|mimes:jpeg,png,jpg,ico|max:1024',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ];
    }
}
