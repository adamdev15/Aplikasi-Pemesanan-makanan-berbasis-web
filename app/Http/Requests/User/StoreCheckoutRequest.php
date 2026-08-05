<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreCheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'nama_penerima' => 'required|string|max:255',
            'nomor_whatsapp' => 'required|string|max:20',
            'alamat_pengiriman' => 'required|string',
            'catatan' => 'nullable|string',
            'metode_pembayaran' => 'required|string',
        ];
    }
}
