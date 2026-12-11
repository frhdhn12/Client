<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class SipenaServerClient
{
    private string $baseUrl;
    private int $timeout;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) config('services.sipena_server.url', 'http://127.0.0.1:8000'), '/');
        $this->timeout = 5;
    }

    public function ambilAntrian(string $layanan): array
    {
        try {
            $response = Http::acceptJson()
                ->timeout($this->timeout)
                ->post($this->baseUrl . '/api/antrian/ambil', [
                    'layanan' => strtoupper(trim($layanan)),
                ]);
        } catch (ConnectionException $e) {
            throw new RuntimeException('Tidak dapat terhubung ke Sipena Server. Pastikan server aktif dan URL benar.');
        }

        $body = $response->json() ?? [];

        if (!$response->successful() || empty($body['success'])) {
            $message = $body['message'] ?? 'Gagal mengambil nomor antrian dari server.';
            throw new RuntimeException($message);
        }

        return $body['data'] ?? [];
    }

    public function ringkasan(?string $layanan = null): array
    {
        try {
            $query = $layanan ? ['layanan' => strtoupper(trim($layanan))] : [];
            $response = Http::acceptJson()
                ->timeout($this->timeout)
                ->get($this->baseUrl . '/api/antrian/ringkasan', $query);
        } catch (ConnectionException $e) {
            return [];
        }

        if (!$response->successful()) {
            return [];
        }

        $body = $response->json() ?? [];

        return $body['data'] ?? [];
    }
}