<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CsoController extends Controller
{
    private function api(): PendingRequest
    {
        $baseUrl = rtrim(config('services.sipena_server.url', env('SERVER_API_URL', 'http://127.0.0.1:8001')), '/');

        $request = Http::baseUrl($baseUrl)
            ->acceptJson()
            ->timeout(10);

        if ($token = session('cso_api_token')) {
            $request = $request->withToken($token);
        }

        return $request;
    }

    private function fallbackState(): array
    {
        return [
            'aktif'       => session('cso_antrian_aktif'),
            'menunggu'    => session('cso_antrian_menunggu', []),
            'holdList'    => session('cso_hold_list', []),
            'counterName' => session('cso_loket', 'Loket 1'),
        ];
    }

    public function index(Request $request)
    {
        $loket = $request->query('loket', session('cso_loket', 'Loket 1'));
        session(['cso_loket' => $loket]);

        try {
            $response = $this->api()->get('/api/cso/dashboard', [
                'loket' => $loket,
            ]);

            if ($response->successful()) {
                $data = $response->json();

                return view('client.cso', [
                    'aktif'       => $data['aktif'] ?? null,
                    'menunggu'    => $data['menunggu'] ?? [],
                    'holdList'    => $data['hold_list'] ?? $data['holdList'] ?? [],
                    'counterName' => $data['counter_name'] ?? $loket,
                ]);
            }
        } catch (\Throwable $e) {
            // Jika server belum aktif, gunakan state sementara di session agar view tetap tampil
        }

        return view('client.cso', $this->fallbackState());
    }

    public function aksi(Request $request)
    {
        $payload = [
            'action'          => $request->input('action'),
            'index'           => $request->input('index'),
            'tujuan_transfer' => $request->input('tujuan_transfer', 'Tim Teknis Lapangan'),
            'loket'           => session('cso_loket', 'Loket 1'),
        ];

        try {
            $response = $this->api()->post('/api/cso/aksi', $payload);

            if ($response->successful()) {
                $body = $response->json();
                $flashType = $body['flash_type'] ?? 'success';
                $message = $body['message'] ?? 'Aksi antrian berhasil diproses.';

                return back()->with($flashType, $message);
            }

            $errorMsg = $response->json('message') ?? 'Gagal memproses aksi antrian dari server.';
            return back()->with('warning', $errorMsg);
        } catch (\Throwable $e) {
            return back()->with('error', 'Tidak dapat terhubung ke web server.');
        }
    }

    public function updateTiket(Request $request)
    {
        try {
            $response = $this->api()->put('/api/cso/tiket', [
                'kode_tiket'   => $request->input('kode_tiket'),
                'status_tiket' => $request->input('status_tiket'),
                'catatan_cso'  => $request->input('catatan_cso', ''),
            ]);

            if ($response->successful()) {
                return back()->with('success', $response->json('message') ?? 'Status & catatan tiket berhasil diperbarui.');
            }

            return back()->with('warning', $response->json('message') ?? 'Gagal memperbarui tiket.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Tidak dapat terhubung ke web server.');
        }
    }
}