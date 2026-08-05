<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Keranjang;
use App\Models\KeranjangItem;
use App\Models\Produk;
use Illuminate\Support\Facades\Auth;

class KeranjangController extends Controller
{
    public function index()
    {
        $keranjang = Keranjang::firstOrCreate(
            ['user_id' => Auth::id()],
            ['total_harga' => 0]
        );
        
        $keranjang->load('keranjang_items.produk.gambar_produks');
        
        // Recalculate total
        $total = $keranjang->keranjang_items->sum('subtotal');
        $keranjang->update(['total_harga' => $total]);
        
        // Exclude products already in cart
        $produkDiKeranjangIds = $keranjang->keranjang_items->pluck('produk_id')->toArray();

        // Get recommended products
        $rekomendasiProduk = Produk::with(['gambar_produks', 'kategori'])
                                   ->whereNotIn('id', $produkDiKeranjangIds)
                                   ->where('stok', '>', 0)
                                   ->inRandomOrder()
                                   ->take(4)
                                   ->get();
        
        return view('website.keranjang.index', compact('keranjang', 'rekomendasiProduk'));
    }

    public function store(Request $request, Produk $produk)
    {
        $request->validate(['jumlah' => 'required|integer|min:1']);
        
        if ($produk->stok < $request->jumlah) {
            return back()->with('error', 'Stok tidak mencukupi.');
        }

        $keranjang = Keranjang::firstOrCreate(
            ['user_id' => Auth::id()],
            ['total_harga' => 0]
        );

        $item = KeranjangItem::where('keranjang_id', $keranjang->id)
            ->where('produk_id', $produk->id)
            ->first();

        if ($item) {
            $newJumlah = $item->jumlah + $request->jumlah;
            if ($produk->stok < $newJumlah) {
                if ($request->ajax()) return response()->json(['success' => false, 'error' => 'Total stok tidak mencukupi.']);
                return back()->with('error', 'Total stok tidak mencukupi.');
            }
            $item->update([
                'jumlah' => $newJumlah,
                'subtotal' => $newJumlah * $produk->harga
            ]);
        } else {
            KeranjangItem::create([
                'keranjang_id' => $keranjang->id,
                'produk_id' => $produk->id,
                'jumlah' => $request->jumlah,
                'harga_satuan' => $produk->harga,
                'subtotal' => $request->jumlah * $produk->harga
            ]);
        }

        if ($request->ajax()) {
            $totalItems = KeranjangItem::where('keranjang_id', $keranjang->id)->count();
            return response()->json([
                'success' => true,
                'message' => 'Produk ditambahkan ke keranjang.',
                'cart_count' => $totalItems
            ]);
        }

        return redirect()->route('keranjang.index')->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, $id)
    {
        $request->validate(['jumlah' => 'required|integer|min:1']);
        $item = KeranjangItem::findOrFail($id);
        
        if ($item->produk->stok < $request->jumlah) {
            return back()->with('error', 'Stok tidak mencukupi.');
        }

        $item->update([
            'jumlah' => $request->jumlah,
            'subtotal' => $request->jumlah * $item->harga_satuan
        ]);

        return redirect()->route('keranjang.index')->with('success', 'Keranjang diperbarui.');
    }

    public function destroy($id)
    {
        $item = KeranjangItem::findOrFail($id);
        $item->delete();
        
        return redirect()->route('keranjang.index')->with('success', 'Item dihapus dari keranjang.');
    }
}
