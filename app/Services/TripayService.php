<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TripayService
{
    protected $apiKey;
    protected $privateKey;
    protected $merchantCode;
    protected $mode;
    protected $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('tripay.api_key');
        $this->privateKey = config('tripay.private_key');
        $this->merchantCode = config('tripay.merchant_code');
        $this->mode = config('tripay.mode', 'production');
        
        $this->baseUrl = $this->mode === 'production' 
            ? 'https://tripay.co.id/api' 
            : 'https://tripay.co.id/api-sandbox';
    }

    public function getPaymentChannels()
    {
        try {
            $response = Http::withToken($this->apiKey)
                ->get($this->baseUrl . '/merchant/payment-channel');

            if ($response->successful()) {
                return $response->json('data');
            }

            $errorMsg = $response->json('message') ?? $response->body();
            Log::error('Tripay get channels error', ['response' => $errorMsg]);
            return ['error' => $errorMsg];
        } catch (\Exception $e) {
            Log::error('Tripay get channels exception: ' . $e->getMessage());
            return ['error' => $e->getMessage()];
        }
    }

    public function createTransaction($order, $method)
    {
        $orderItems = [];
        foreach ($order->order_items as $item) {
            $orderItems[] = [
                'sku' => 'PRD-' . $item->produk_id,
                'name' => $item->nama_produk,
                'price' => (int) $item->harga,
                'quantity' => (int) $item->jumlah,
            ];
        }

        $payload = [
            'method' => $method,
            'merchant_ref' => $order->nomor_invoice,
            'amount' => (int) $order->total_bayar,
            'customer_name' => $order->nama_penerima,
            'customer_email' => $order->user->email ?? 'guest@example.com',
            'customer_phone' => $order->nomor_whatsapp,
            'order_items' => $orderItems,
            'return_url' => route('pesanan.show', $order->nomor_invoice),
            'expired_time' => (time() + (24 * 60 * 60)), // 24 hours
            'signature' => hash_hmac('sha256', $this->merchantCode . $order->nomor_invoice . (int) $order->total_bayar, $this->privateKey)
        ];

        try {
            $response = Http::withToken($this->apiKey)
                ->post($this->baseUrl . '/transaction/create', $payload);

            if ($response->successful()) {
                return $response->json('data');
            }

            Log::error('Tripay create transaction error', ['response' => $response->body(), 'payload' => $payload]);
            return null;
        } catch (\Exception $e) {
            Log::error('Tripay create transaction exception: ' . $e->getMessage());
            return null;
        }
    }
}
