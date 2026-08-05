<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $query = Order::with(['user', 'order_items.produk'])->latest();

        if (request()->filled('search')) {
            $search = request()->search;
            $query->where(function($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhereHas('user', function($uq) use ($search) {
                      $uq->where('nama', 'like', "%{$search}%");
                  });
            });
        }

        if (request()->filled('status_pesanan') && request('status_pesanan') != '') {
            $query->where('status_pesanan', request('status_pesanan'));
        }

        $orders = $query->paginate(10)->withQueryString();
        return view('admin.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with(['user', 'order_items.produk', 'payment'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status_pesanan' => 'required|in:menunggu_pembayaran,diproses,sedang_dibuat,siap_diambil,dikirim,selesai,dibatalkan'
        ]);

        $order = Order::findOrFail($id);
        
        // Cek jika status diubah menjadi dibatalkan dan sebelumnya bukan dibatalkan
        if ($request->status_pesanan == 'dibatalkan' && $order->status_pesanan != 'dibatalkan') {
            // Kembalikan stok
            foreach ($order->order_items as $item) {
                $item->produk->increment('stok', $item->jumlah);
            }
        }
        
        $order->update(['status_pesanan' => $request->status_pesanan]);

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
