<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;

class DisplayController extends Controller
{
    private function ambilDataDisplay(): array
    {
        $baseUrl = rtrim(config('services.sipena_server.url', env('SERVER_API_URL', 'http://127.0.0.1:8001')), '/');

        try {
            $response = Http::baseUrl($baseUrl)
                ->acceptJson()
                ->timeout(10)
                ->get('/api/display/feed');

            if ($response->successful()) {
                return $response->json();
            }
        } catch (\Throwable $e) {
            // Fallback bila server belum dapat dijangkau
        }

        return [
            'utama'           => null,
            'semua_loket'     => [],
            'antrian_berikut' => [],
            'sisa_menunggu'   => 0,
            'waktu_server'    => now()->format('d M Y, H:i:s') . ' WIB',
        ];
    }

    public function index()
    {
        return view('client.display', [
            'dataDisplay' => $this->ambilDataDisplay(),
        ]);
    }

    public function feed()
    {
        return response()->json($this->ambilDataDisplay());
    }
}