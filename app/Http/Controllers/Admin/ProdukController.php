<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\GambarProduk;
use App\Http\Requests\Admin\StoreProdukRequest;
use App\Http\Requests\Admin\UpdateProdukRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index()
    {
        $query = Produk::with('kategori')->latest();

        if (request()->filled('search')) {
            $search = request()->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                  ->orWhere('kode_produk', 'like', "%{$search}%");
            });
        }

        if (request()->filled('kategori_id')) {
            $query->where('kategori_id', request()->kategori_id);
        }

        $produks = $query->paginate(10)->withQueryString();
        $kategoris = Kategori::where('status_aktif', true)->get();
        return view('admin.produk.index', compact('produks', 'kategoris'));
    }

    public function store(StoreProdukRequest $request)
    {
        DB::transaction(function () use ($request) {
            $data = $request->validated();
            $data['produk_unggulan'] = $request->has('produk_unggulan') ? true : false;
            
            $produk = Produk::create($data);

            if ($request->hasFile('gambar')) {
                foreach ($request->file('gambar') as $index => $file) {
                    $path = $file->store('produk', 'public');
                    GambarProduk::create([
                        'produk_id' => $produk->id,
                        'nama_file' => $file->getClientOriginalName(),
                        'path_gambar' => $path,
                        'urutan' => $index
                    ]);
                }
            }
        });

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Produk $produk)
    {
        $produk->load('kategori', 'gambar_produks');
        return response()->json($produk);
    }

    public function update(UpdateProdukRequest $request, Produk $produk)
    {
        DB::transaction(function () use ($request, $produk) {
            $data = $request->validated();
            $data['produk_unggulan'] = $request->has('produk_unggulan') ? true : false;
            
            $produk->update($data);

            if ($request->hasFile('gambar')) {
                // Delete old images if replacing
                foreach ($produk->gambar_produks as $gambar) {
                    Storage::disk('public')->delete($gambar->path_gambar);
                    $gambar->delete();
                }

                foreach ($request->file('gambar') as $index => $file) {
                    $path = $file->store('produk', 'public');
                    GambarProduk::create([
                        'produk_id' => $produk->id,
                        'nama_file' => $file->getClientOriginalName(),
                        'path_gambar' => $path,
                        'urutan' => $index
                    ]);
                }
            }
        });

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        $produk->delete();
        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil dihapus.');
    }
}
