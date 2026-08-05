<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $table = 'settings';

    protected $fillable = [
        'nama_toko',
        'deskripsi_toko',
        'logo',
        'favicon',
        'banner',
        'email',
        'nomor_whatsapp',
        'alamat',
        'link_maps',
        'jam_operasional',
        'midtrans_server_key',
        'midtrans_client_key',
        'midtrans_is_production',
        'instagram',
        'facebook',
        'tiktok'
    ];

    protected $casts = [
        'midtrans_is_production' => 'boolean',
    ];
}
