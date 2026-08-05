<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Keranjang;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Http\Requests\User\StoreCheckoutRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Services\TripayService;
use App\Services\FonnteService;

class CheckoutController extends Controller
{
    public function index()
    {
        $keranjang = Keranjang::where('user_id', Auth::id())
            ->with('keranjang_items.produk')
            ->first();

        if (!$keranjang || $keranjang->keranjang_items->isEmpty()) {
            return redirect()->route('keranjang.index')->with('error', 'Keranjang Anda kosong.');
        }

        $tripayService = new TripayService();
        $channels = $tripayService->getPaymentChannels();

        return view('website.checkout.index', compact('keranjang', 'channels'));
    }

    public function store(StoreCheckoutRequest $request)
    {
        $keranjang = Keranjang::where('user_id', Auth::id())
            ->with('keranjang_items.produk')
            ->first();

        if (!$keranjang || $keranjang->keranjang_items->isEmpty()) {
            return redirect()->route('keranjang.index')->with('error', 'Keranjang Anda kosong.');
        }

        try {
            DB::beginTransaction();

            // Create Order
            $order = Order::create([
                'user_id' => Auth::id(),
                'nomor_invoice' => 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(6)),
                'nama_penerima' => $request->nama_penerima,
                'nomor_whatsapp' => $request->nomor_whatsapp,
                'alamat_pengiriman' => $request->alamat_pengiriman,
                'catatan' => $request->catatan,
                'subtotal' => $keranjang->total_harga,
                'ongkir' => 0, // Simplified for now
                'total_bayar' => $keranjang->total_harga,
                'status_pesanan' => 'menunggu_pembayaran'
            ]);

            // Create Order Items and decrease stock
            foreach ($keranjang->keranjang_items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'produk_id' => $item->produk_id,
                    'nama_produk' => $item->produk->nama_produk,
                    'harga' => $item->harga_satuan,
                    'jumlah' => $item->jumlah,
                    'subtotal' => $item->subtotal
                ]);

                // Decrease stock
                $item->produk->decrement('stok', $item->jumlah);
            }

            // Process Tripay
            $tripayService = new TripayService();
            $tripayResponse = $tripayService->createTransaction($order, $request->metode_pembayaran);

            if ($tripayResponse) {
                Payment::create([
                    'order_id' => $order->id,
                    'metode_pembayaran' => $request->metode_pembayaran,
                    'reference' => $tripayResponse['reference'],
                    'checkout_url' => $tripayResponse['checkout_url'],
                    'pay_code' => $tripayResponse['pay_code'] ?? null,
                    'gross_amount' => $order->total_bayar,
                    'status_pembayaran' => 'pending',
                    'response_tripay' => $tripayResponse
                ]);

                // Empty Keranjang
                $keranjang->keranjang_items()->delete();
                $keranjang->update(['total_harga' => 0]);
            } else {
                DB::rollBack();
                return back()->with('error', 'Gagal memproses pembayaran dengan Tripay.');
            }

            DB::commit();

            // Send WA Notification to Admin
            $fonnte = new FonnteService();
            $pesanAdmin = "*PESANAN BARU*\n\n" .
                          "Invoice: " . $order->nomor_invoice . "\n" .
                          "Nama: " . $order->nama_penerima . "\n" .
                          "Total: Rp " . number_format($order->total_bayar, 0, ',', '.') . "\n\n" .
                          "Mohon pantau pembayaran dari pelanggan.";
            $fonnte->notifyAdmin($pesanAdmin);

            return redirect()->route('pesanan.show', $order->nomor_invoice)->with('success', 'Pesanan berhasil dibuat. Silakan lakukan pembayaran.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat membuat pesanan: ' . $e->getMessage());
        }
    }
}
