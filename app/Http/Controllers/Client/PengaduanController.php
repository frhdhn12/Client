<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PengaduanController extends Controller
{
    private const COOLDOWN_SECONDS = 7200; // 2 jam

    private array $kategoriKeluhan = [
        'Air Tidak Mengalir',
        'Air Keruh / Berbau',
        'Pipa Bocor / Pecah',
        'Meteran Air Rusak / Buram',
        'Lonjakan Tagihan Rekening',
        'Lainnya',
    ];

    private function apiBaseUrl(): string
    {
        return rtrim(config('services.sipena_server.url', env('SERVER_API_URL', 'http://127.0.0.1:8001')), '/');
    }

    private function getCooldownInfo(): array
    {
        $lastSentAt = session('last_pengaduan_at');

        if (!$lastSentAt) {
            return [
                'locked'            => false,
                'remaining_seconds' => 0,
                'available_at'      => null,
            ];
        }

        $elapsed   = now()->timestamp - (int) $lastSentAt;
        $remaining = self::COOLDOWN_SECONDS - $elapsed;

        if ($remaining > 0) {
            return [
                'locked'            => true,
                'remaining_seconds' => $remaining,
                'available_at'      => date('H:i', (int) $lastSentAt + self::COOLDOWN_SECONDS) . ' WIB',
            ];
        }

        return [
            'locked'            => false,
            'remaining_seconds' => 0,
            'available_at'      => null,
        ];
    }

    public function index()
    {
        $cooldown = $this->getCooldownInfo();

        if (!$cooldown['locked']) {
            session()->forget('tiket_terakhir');
        }

        return view('client.pengaduan', [
            'kategoriList' => $this->kategoriKeluhan,
            'cooldown'     => $cooldown,
            'tiket'        => $cooldown['locked'] ? session('tiket_terakhir') : null,
        ]);
    }

    public function store(Request $request)
    {
        $cooldown = $this->getCooldownInfo();
        if ($cooldown['locked']) {
            return redirect()
                ->route('client.pengaduan.index')
                ->with('error', 'Anda baru saja mengirim pengaduan. Form dapat diisi kembali pada pukul ' . $cooldown['available_at'] . '.');
        }

        $validated = $request->validate([
            'id_pelanggan'  => 'required|digits_between:5,20',
            'nama_pelapor'  => 'required|string|max:100',
            'no_hp'         => 'required|digits_between:8,15',
            'kategori'      => 'required|string',
            'alamat_lokasi' => 'required|string|max:200',
            'deskripsi'     => 'required|string|min:10',
            'ambil_antrian' => 'nullable|boolean',
        ], [
            'id_pelanggan.required'       => 'ID Pelanggan / No. Sambungan wajib diisi.',
            'id_pelanggan.digits_between' => 'ID Pelanggan harus berupa angka (5–20 digit).',
            'nama_pelapor.required'       => 'Nama pelapor wajib diisi.',
            'no_hp.required'              => 'Nomor HP / WhatsApp wajib diisi.',
            'no_hp.digits_between'        => 'Nomor HP / WhatsApp harus berupa angka (8–15 digit).',
            'kategori.required'           => 'Silakan pilih kategori pengaduan.',
            'alamat_lokasi.required'      => 'Alamat atau patokan lokasi wajib diisi.',
            'deskripsi.required'          => 'Detail keluhan wajib diisi.',
            'deskripsi.min'               => 'Detail keluhan minimal 10 karakter agar jelas.',
        ]);

        try {
            $response = Http::baseUrl($this->apiBaseUrl())
                ->acceptJson()
                ->timeout(10)
                ->post('/api/pengaduan', [
                    ...$validated,
                    'ambil_antrian' => $request->boolean('ambil_antrian'),
                ]);

            if ($response->successful()) {
                $payload = $response->json();
                $ringkasanTiket = $payload['data'] ?? $payload;

                session([
                    'tiket_terakhir'    => $ringkasanTiket,
                    'last_pengaduan_at' => now()->timestamp,
                ]);

                return redirect()
                    ->route('client.pengaduan.index')
                    ->with('success', $payload['message'] ?? 'Pengaduan berhasil dikirim ke server.');
            }

            if ($response->status() === 422 && $response->json('errors')) {
                return back()->withErrors($response->json('errors'))->withInput();
            }

            return back()
                ->with('error', $response->json('message') ?? 'Gagal mengirim pengaduan ke server.')
                ->withInput();
        } catch (\Throwable $e) {
            return back()
                ->with('error', 'Tidak dapat terhubung ke web server.')
                ->withInput();
        }
    }

    public function cekStatus(Request $request)
    {
        $kode  = $request->query('kode');
        $hasil = null;

        if ($kode) {
            $cariKode = strtoupper(trim($kode));

            try {
                $response = Http::baseUrl($this->apiBaseUrl())
                    ->acceptJson()
                    ->timeout(10)
                    ->get('/api/pengaduan/status', [
                        'kode' => $cariKode,
                    ]);

                if ($response->successful()) {
                    $data = $response->json();
                    $hasil = $data['data'] ?? $data;
                } elseif ($response->status() === 404) {
                    $hasil = false;
                }
            } catch (\Throwable $e) {
                $hasil = false;
            }
        }

        return view('client.cek-status', compact('kode', 'hasil'));
    }
}