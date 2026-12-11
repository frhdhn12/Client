<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DisplayAntrianController extends Controller
{
    public function index(Request $request)
    {
        $baseUrl = rtrim(config('services.sipena_server.url', env('SERVER_API_URL', 'http://127.0.0.1:8001')), '/');

        try {
            $response = Http::baseUrl($baseUrl)
                ->acceptJson()
                ->timeout(10)
                ->get('/api/display/antrian', [
                    'loket' => $request->query('loket'),
                ]);

            if ($response->successful()) {
                return response()->json($response->json());
            }
        } catch (\Throwable $e) {
            // Tangani kegagalan koneksi ke server
        }

        return response()->json([
            'utama'           => null,
            'semua_loket'     => [],
            'antrian_berikut' => [],
            'sisa_menunggu'   => 0,
            'waktu_server'    => now()->format('d M Y, H:i:s') . ' WIB',
        ], 503);
    }
}