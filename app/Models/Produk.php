<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    use SoftDeletes;

    protected $table = 'produk';

    protected $fillable = [
        'kategori_id',
        'kode_produk',
        'nama_produk',
        'slug',
        'deskripsi',
        'harga',
        'stok',
        'berat',
        'status_produk',
        'produk_unggulan'
    ];

    protected $casts = [
        'harga' => 'integer',
        'stok' => 'integer',
        'berat' => 'integer',
        'produk_unggulan' => 'boolean',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    public function gambar_produks(): HasMany
    {
        return $this->hasMany(GambarProduk::class);
    }

    public function keranjang_items(): HasMany
    {
        return $this->hasMany(KeranjangItem::class);
    }

    public function order_items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
