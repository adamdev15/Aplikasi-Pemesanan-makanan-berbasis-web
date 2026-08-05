<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FonnteService
{
    protected $token;
    protected $adminNumber;

    public function __construct()
    {
        $this->token = config('fonnte.token');
        $this->adminNumber = config('fonnte.admin_number');
    }

    public function sendMessage($target, $message)
    {
        if (empty($this->token)) {
            Log::warning('Fonnte token is not set. Cannot send WA message.');
            return false;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $this->token,
            ])->post('https://api.fonnte.com/send', [
                'target' => $target,
                'message' => $message,
                'countryCode' => '62', // Optional
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Fonnte Error', ['response' => $response->body()]);
            return false;
        } catch (\Exception $e) {
            Log::error('Fonnte Exception: ' . $e->getMessage());
            return false;
        }
    }

    public function notifyAdmin($message)
    {
        if (empty($this->adminNumber)) {
            Log::warning('Admin WA number is not set.');
            return false;
        }

        return $this->sendMessage($this->adminNumber, $message);
    }
}
