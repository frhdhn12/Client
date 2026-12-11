@php
    use Illuminate\Support\Arr;

    $utama = data_get($dataDisplay ?? [], 'utama');
    $semuaLoket = collect(Arr::wrap(data_get($dataDisplay ?? [], 'semua_loket', [])));
    $antrianBerikut = collect(Arr::wrap(data_get($dataDisplay ?? [], 'antrian_berikut', [])));

    $nomorAktif = $nomorAktif
        ?? data_get($utama, 'nomor_antrian')
        ?? '---';

    $counterAktif = $counterAktif
        ?? data_get($utama, 'loket')
        ?? 'Loket CSO';

    $riwayatList = $riwayat
        ?? $semuaLoket->map(fn ($item) => [
            'nomor' => data_get($item, 'nomor_antrian', '-'),
            'counter' => data_get($item, 'loket', 'Loket CSO'),
        ])->all();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Antrian - PERUMDA Air Minum Tirta Khatulistiwa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html, body {
            height: 100%;
            margin: 0;
            background-color: #0f172a;
            color: #ffffff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow: hidden;
        }
        .header-tv {
            background: linear-gradient(90deg, #0369a1, #0284c7);
            border-bottom: 3px solid #38bdf8;
        }
        .clock-box {
            background-color: #dc2626;
            border-radius: 8px;
        }
        .main-call-card {
            background: linear-gradient(180deg, #0284c7 0%, #075985 100%);
            border: 3px solid #7dd3fc;
            border-radius: 16px;
        }
        .queue-big-number {
            font-size: 5.2rem;
            font-weight: 800;
            letter-spacing: 2px;
            line-height: 1.1;
            color: #fef08a;
        }
        .history-item {
            background-color: #1e293b;
            border-left: 5px solid #22c55e;
            border-radius: 8px;
            font-size: 1.35rem;
        }
        .info-panel {
            background-color: #1e293b;
            border: 1px solid #334155;
            border-radius: 16px;
        }
        .marquee-bar {
            background-color: #0284c7;
            color: #ffffff;
            font-size: 1.15rem;
            font-weight: 600;
            padding: 10px 0;
        }
    </style>
</head>
<body class="d-flex flex-column justify-content-between">

    <!-- Header TV -->
    <header class="header-tv px-4 py-3 d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            <div class="bg-white text-success fw-bold fs-4 px-3 py-2 rounded">PDAM</div>
            <div>
                <div class="small text-uppercase opacity-75">Pemerintah Kota Pontianak</div>
                <h4 class="fw-bold mb-0">PERUMDA AIR MINUM TIRTA KHATULISTIWA</h4>
            </div>
        </div>
        <div class="clock-box px-4 py-2 text-end">
            <div id="liveClock" class="fs-4 fw-bold">00:00:00</div>
            <div id="liveDate" class="small">27 Nov 2026</div>
        </div>
    </header>

    <!-- Konten Utama TV -->
    <main class="container-fluid px-4 py-3 flex-grow-1 d-flex align-items-stretch">
        <div class="row g-4 w-100 m-0">

            <!-- KIRI: PANGGILAN AKTIF & RIWAYAT TERAKHIR -->
            <div class="col-lg-5 d-flex flex-column gap-3">
                <div class="main-call-card p-4 text-center flex-grow-1 d-flex flex-column justify-content-center shadow">
                    <div class="fs-4 text-uppercase fw-semibold text-info mb-2">Nomor Antrian Dipanggil</div>
                    <div id="displayNomorAktif" class="queue-big-number my-2">{{ $nomorAktif }}</div>
                    <hr class="border-light opacity-25 my-3">
                    <div id="displayCounterAktif" class="fs-2 fw-bold text-white">{{ $counterAktif }}</div>
                </div>

                <!-- Riwayat Panggilan -->
                <div id="displayRiwayat" class="d-flex flex-column gap-2">
                    @foreach(array_slice(Arr::wrap($riwayatList), 0, 3) as $item)
                        <div class="history-item px-4 py-2 d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-warning">{{ data_get($item, 'nomor', '-') }}</span>
                            <span class="text-info">&rarr;</span>
                            <span class="fw-semibold">{{ data_get($item, 'counter', '-') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- KANAN: PAPAN INFORMASI LAYANAN PELANGGAN -->
            <div class="col-lg-7">
                <div class="info-panel h-100 p-4 d-flex flex-column justify-content-between">
                    <div>
                        <span class="badge bg-success mb-2 px-3 py-2">INFORMASI LAYANAN PELANGGAN</span>
                        <h3 class="fw-bold text-white mb-3">Layanan Pengaduan & Pembayaran Online</h3>
                        <p class="text-light opacity-75 fs-5">
                            Pelanggan dapat menyampaikan keluhan (air tidak mengalir, pipa bocor, kualitas air, atau tagihan) maupun memantau status tindak lanjut secara mandiri melalui portal web resmi PERUMDA Air Minum Tirta Khatulistiwa.
                        </p>
                    </div>

                    <div class="row g-3 my-2">
                        <div class="col-md-6">
                            <div class="p-3 rounded bg-dark border border-secondary h-100">
                                <h6 class="text-info fw-bold">Jam Pelayanan Loket</h6>
                                <p class="small mb-1">Senin – Kamis: 08.00 – 14.00 WIB</p>
                                <p class="small mb-0">Jumat: 08.00 – 10.00 & 13.00 – 14.00 WIB</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded bg-dark border border-secondary h-100">
                                <h6 class="text-warning fw-bold">Antrian Berikutnya</h6>
                                <p id="displayAntrianBerikut" class="small mb-1">
                                    {{ $antrianBerikut->isNotEmpty() ? $antrianBerikut->implode(', ') : 'Belum ada antrian berikutnya' }}
                                </p>
                                <p id="displaySisaMenunggu" class="small text-secondary mb-0">
                                    Sisa menunggu: {{ data_get($dataDisplay ?? [], 'sisa_menunggu', 0) }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="text-end small text-secondary">
                        Tampilan otomatis diperbarui setiap beberapa detik
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- Running Text Bawah -->
    <footer class="marquee-bar">
        <marquee behavior="scroll" direction="left">
            Selamat Datang di Kantor Pelayanan PERUMDA Air Minum Tirta Khatulistiwa Kota Pontianak — Utamakan Kenyamanan Bersama, Mohon Menunggu Hingga Nomor Antrian Anda Dipanggil.
        </marquee>
    </footer>

    <script>
        function updateClock() {
            const now = new Date();
            document.getElementById('liveClock').textContent = now.toLocaleTimeString('id-ID', { hour12: false });
            document.getElementById('liveDate').textContent = now.toLocaleDateString('id-ID', {
                day: '2-digit', month: 'short', year: 'numeric'
            });
        }
        updateClock();
        setInterval(updateClock, 1000);

        async function refreshDisplayFeed() {
            try {
                const res = await fetch("{{ route('client.display.feed') }}", {
                    headers: { 'Accept': 'application/json' }
                });
                if (!res.ok) return;
                const data = await res.json();

                const utama = data.utama || null;
                document.getElementById('displayNomorAktif').textContent = utama?.nomor_antrian || '---';
                document.getElementById('displayCounterAktif').textContent = utama?.loket || 'Loket CSO';

                const semuaLoket = Array.isArray(data.semua_loket) ? data.semua_loket.slice(0, 3) : [];
                const riwayatEl = document.getElementById('displayRiwayat');
                if (riwayatEl && semuaLoket.length > 0) {
                    riwayatEl.innerHTML = semuaLoket.map(item => `
                        <div class="history-item px-4 py-2 d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-warning">${item.nomor_antrian || '-'}</span>
                            <span class="text-info">&rarr;</span>
                            <span class="fw-semibold">${item.loket || '-'}</span>
                        </div>
                    `).join('');
                }

                const berikut = Array.isArray(data.antrian_berikut) ? data.antrian_berikut : [];
                const berikutEl = document.getElementById('displayAntrianBerikut');
                if (berikutEl) {
                    berikutEl.textContent = berikut.length > 0 ? berikut.join(', ') : 'Belum ada antrian berikutnya';
                }

                const sisaEl = document.getElementById('displaySisaMenunggu');
                if (sisaEl && typeof data.sisa_menunggu !== 'undefined') {
                    sisaEl.textContent = `Sisa menunggu: ${data.sisa_menunggu}`;
                }
            } catch (e) {
                // Abaikan error jaringan sementara agar tampilan TV tetap berjalan
            }
        }

        setInterval(refreshDisplayFeed, 5000);
    </script>
</body>
</html>