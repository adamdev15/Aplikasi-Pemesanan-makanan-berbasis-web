<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Kategori;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::where('status_produk', 'aktif')->with(['gambar_produks', 'kategori']);

        if ($request->filled('kategori')) {
            $query->whereHas('kategori', function($q) use ($request) {
                $q->where('slug', $request->kategori);
            });
        }

        if ($request->filled('search')) {
            $query->where('nama_produk', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'termurah':
                    $query->orderBy('harga', 'asc');
                    break;
                case 'termahal':
                    $query->orderBy('harga', 'desc');
                    break;
                case 'terbaru':
                default:
                    $query->latest();
                    break;
            }
        } else {
            $query->latest();
        }

        $produks = $query->paginate(12);
        $kategoris = Kategori::where('status_aktif', true)->get();

        return view('website.katalog.index', compact('produks', 'kategoris'));
    }

    public function show($slug)
    {
        $produk = Produk::where('slug', $slug)
            ->where('status_produk', 'aktif')
            ->with(['gambar_produks', 'kategori'])
            ->firstOrFail();
            
        $produkTerkait = Produk::where('kategori_id', $produk->kategori_id)
            ->where('id', '!=', $produk->id)
            ->where('status_produk', 'aktif')
            ->with('gambar_produks')
            ->take(4)
            ->get();

        return view('website.katalog.show', compact('produk', 'produkTerkait'));
    }
}
