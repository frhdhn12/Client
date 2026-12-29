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
        $baseUrl = rtrim(
            config(
                'services.sipena_server.url',
                env('SERVER_API_URL', 'http://127.0.0.1:8001')
            ),
            '/'
        );

        $request = Http::baseUrl($baseUrl)
            ->acceptJson()
            ->timeout(10);

        if ($token = session('cso_api_token')) {
            $request = $request->withToken($token);
        }

        return $request;
    }

    private function buildLogTable(array $holdList, array $transferList, array $riwayatSelesai): array
    {
        $rows = [];

        foreach ($holdList as $item) {
            $catatan = trim((string) data_get($item, 'keterangan', data_get($item, 'catatan', '')));
            $waktu = data_get($item, 'waktu_hold', data_get($item, 'waktu', '-'));
            $deskripsi = 'Hold' . ($catatan !== '' ? " - {$catatan}" : '') . ($waktu !== '-' ? " (Pukul {$waktu})" : '');

            $rows[] = [
                'id'            => data_get($item, 'id'),
                'nomor_antrian' => data_get($item, 'nomor_antrian', '-'),
                'deskripsi'     => $deskripsi,
                'status_label'  => 'Belum Selesai',
                'can_recall'    => true,
            ];
        }

        foreach ($transferList as $item) {
            $tujuan = trim((string) data_get($item, 'tujuan_transfer', data_get($item, 'keterangan', '')));
            $waktu = data_get($item, 'waktu_transfer', data_get($item, 'waktu', '-'));
            $deskripsi = 'Transfer' . ($tujuan !== '' ? " ({$tujuan})" : '') . ($waktu !== '-' ? " (Pukul {$waktu})" : '');

            $rows[] = [
                'id'            => data_get($item, 'id'),
                'nomor_antrian' => data_get($item, 'nomor_antrian', '-'),
                'deskripsi'     => $deskripsi,
                'status_label'  => 'Belum Selesai',
                'can_recall'    => false,
            ];
        }

        foreach ($riwayatSelesai as $item) {
            $waktu = data_get($item, 'waktu_selesai', data_get($item, 'waktu', '-'));
            $deskripsi = 'Selesai dilayani' . ($waktu !== '-' ? " (Pukul {$waktu})" : '');

            $rows[] = [
                'id'            => data_get($item, 'id'),
                'nomor_antrian' => data_get($item, 'nomor_antrian', '-'),
                'deskripsi'     => $deskripsi,
                'status_label'  => 'Selesai',
                'can_recall'    => false,
            ];
        }

        return $rows;
    }

    private function fallbackState(): array
    {
        $holdList = session('cso_hold_list', []);
        $transferList = session('cso_transfer_list', []);
        $riwayatSelesai = session('cso_riwayat_selesai', []);

        return [
            'aktif'          => session('cso_antrian_aktif'),
            'menunggu'       => session('cso_antrian_menunggu', []),
            'holdList'       => $holdList,
            'riwayatSelesai' => $riwayatSelesai,
            'daftarLog'      => $this->buildLogTable($holdList, $transferList, $riwayatSelesai),
            'counterName'    => session('cso_loket', 'Loket 1'),
        ];
    }

    public function index(Request $request)
    {
        $loket = $request->query(
            'loket',
            session('cso_loket', 'Loket 1')
        );

        session(['cso_loket' => $loket]);

        try {
            $response = $this->api()->get('/api/cso/dashboard', [
                'loket' => $loket,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $holdList = $data['hold_list'] ?? [];
                $transferList = $data['transfer_list'] ?? [];
                $riwayatSelesai = $data['riwayat_selesai'] ?? [];

                return view('client.cso', [
                    'aktif'          => $data['aktif'] ?? null,
                    'menunggu'       => $data['menunggu'] ?? [],
                    'holdList'       => $holdList,
                    'riwayatSelesai' => $riwayatSelesai,
                    'daftarLog'      => $this->buildLogTable($holdList, $transferList, $riwayatSelesai),
                    'counterName'    => $data['counter_name'] ?? $loket,
                ]);
            }

            logger()->warning('API CSO dashboard gagal.', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);
        } catch (\Throwable $e) {
            logger()->error('Koneksi API CSO gagal.', [
                'error' => $e->getMessage(),
            ]);
        }

        return view('client.cso', $this->fallbackState());
    }

    public function aksi(Request $request)
    {
        $action = $request->input('action');

        if ($action === 'fresh_call') {
            $menunggu = session('cso_antrian_menunggu', null);
            if (is_array($menunggu) && count($menunggu) === 0) {
                return back()->with('warning', 'Belum ada antrian yang tercetak / menunggu.');
            }
        }

        $payload = [
            'action'          => $action,
            'antrian_id'      => $request->input('antrian_id'),
            'index'           => $request->input('index'),
            'tujuan_transfer' => $request->input(
                'tujuan_transfer',
                'Tim Teknis Lapangan'
            ),
            'loket'           => session('cso_loket', 'Loket 1'),
        ];

        try {
            $response = $this->api()->post(
                '/api/cso/aksi',
                $payload
            );

            if ($response->successful()) {
                $body = $response->json();

                return back()->with(
                    $body['flash_type'] ?? 'success',
                    $body['message'] ?? 'Aksi antrean berhasil diproses.'
                );
            }

            $errorMsg = $response->json('message')
                ?? 'Gagal memproses aksi antrean dari server.';

            return back()->with('warning', $errorMsg);
        } catch (\Throwable $e) {
            logger()->error('Aksi CSO gagal.', [
                'error' => $e->getMessage(),
            ]);

            return back()->with(
                'error',
                'Tidak dapat terhubung ke web server.'
            );
        }
    }
}