<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class PesananController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('payment')
            ->latest()
            ->paginate(10);
            
        return view('website.pesanan.index', compact('orders'));
    }

    public function show($invoice)
    {
        $order = Order::where('nomor_invoice', $invoice)
            ->where('user_id', Auth::id())
            ->with(['order_items.produk', 'payment'])
            ->firstOrFail();

        return view('website.pesanan.show', compact('order'));
    }

    public function cancel($invoice)
    {
        $order = Order::where('nomor_invoice', $invoice)
            ->where('user_id', Auth::id())
            ->with(['order_items.produk', 'payment'])
            ->firstOrFail();

        if ($order->status_pesanan !== 'menunggu_pembayaran') {
            return back()->with('error', 'Pesanan tidak dapat dibatalkan pada tahap ini.');
        }

        // Update status order
        $order->update(['status_pesanan' => 'dibatalkan']);

        // Update status payment
        if ($order->payment) {
            $order->payment->update(['status_pembayaran' => 'failed']);
        }

        // Kembalikan stok produk
        foreach ($order->order_items as $item) {
            if ($item->produk) {
                $item->produk->increment('stok', $item->jumlah);
            }
        }

        return back()->with('success', 'Pesanan berhasil dibatalkan dan stok telah dikembalikan.');
    }
}
