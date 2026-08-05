<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Payment;
use App\Services\FonnteService;
use Illuminate\Support\Facades\Log;

class TripayCallbackController extends Controller
{
    public function handle(Request $request)
    {
        $callbackSignature = $request->server('HTTP_X_CALLBACK_SIGNATURE');
        $json = $request->getContent();
        $signature = hash_hmac('sha256', $json, config('tripay.callback_secret'));

        if ($signature !== (string) $callbackSignature) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid signature',
            ], 403);
        }

        if ('payment_status' !== (string) $request->server('HTTP_X_CALLBACK_EVENT')) {
            return response()->json([
                'success' => false,
                'message' => 'Unrecognized event',
            ], 400);
        }

        $data = json_decode($json);

        if (JSON_ERROR_NONE !== json_last_error()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid data',
            ], 400);
        }

        $reference = $data->reference;
        $status = strtoupper((string) $data->status);

        $payment = Payment::where('reference', $reference)->first();

        if (!$payment) {
            return response()->json([
                'success' => false,
                'message' => 'Payment not found',
            ], 404);
        }

        $order = $payment->order;

        if ($status === 'PAID') {
            $payment->update([
                'status_pembayaran' => 'paid',
                'waktu_pembayaran' => now(),
            ]);

            $order->update([
                'status_pesanan' => 'diproses',
            ]);

            // Notify Admin and Customer via Fonnte
            $fonnte = new FonnteService();
            $pesanPelanggan = "*PEMBAYARAN BERHASIL*\n\n" .
                              "Hai " . $order->nama_penerima . ",\n" .
                              "Pembayaran Anda untuk Invoice " . $order->nomor_invoice . " telah kami terima sebesar Rp " . number_format($order->total_bayar, 0, ',', '.') . ".\n\n" .
                              "Pesanan Anda akan segera kami proses. Terima kasih telah berbelanja di " . config('app.name') . "!";
            $fonnte->sendMessage($order->nomor_whatsapp, $pesanPelanggan);

            $pesanAdmin = "*PEMBAYARAN DITERIMA*\n\n" .
                          "Invoice: " . $order->nomor_invoice . "\n" .
                          "Telah dibayar. Silakan segera proses pesanan ini.";
            $fonnte->notifyAdmin($pesanAdmin);

        } else if ($status === 'EXPIRED' || $status === 'FAILED') {
            $payment->update([
                'status_pembayaran' => 'failed',
            ]);

            $order->update([
                'status_pesanan' => 'dibatalkan',
            ]);
            
            // Restore stock
            foreach ($order->order_items as $item) {
                $item->produk->increment('stok', $item->jumlah);
            }
        }

        return response()->json(['success' => true]);
    }
}
