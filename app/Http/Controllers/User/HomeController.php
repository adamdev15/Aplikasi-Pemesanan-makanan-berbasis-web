<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Kategori;

class HomeController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::where('status_aktif', true)->get();
        $produkTerbaru = Produk::where('status_produk', 'aktif')
            ->with(['gambar_produks', 'kategori'])
            ->latest()
            ->take(8)
            ->get();
            
        $produkUnggulan = Produk::where('status_produk', 'aktif')
            ->where('produk_unggulan', true)
            ->with(['gambar_produks', 'kategori'])
            ->take(4)
            ->get();

        return view('website.home', compact('kategoris', 'produkTerbaru', 'produkUnggulan'));
    }

    public function kategori()
    {
        $kategoris = Kategori::where('status_aktif', true)->withCount('produks')->get();
        return view('website.kategori', compact('kategoris'));
    }

    public function tentangKami()
    {
        return view('website.tentang_kami');
    }

    public function caraPemesanan()
    {
        return view('website.pages.cara_pemesanan');
    }

    public function kebijakanPengembalian()
    {
        return view('website.pages.kebijakan_pengembalian');
    }

    public function syaratKetentuan()
    {
        return view('website.pages.syarat_ketentuan');
    }

    public function faq()
    {
        return view('website.pages.faq');
    }
}
