@php
    use Illuminate\Support\Arr;

    $loketAktif = $loketAktif ?? ($counterName ?? 'Loket 1');
    $sedangDilayani = $sedangDilayani ?? ($aktif ?? null);
    $daftarMenunggu = collect(Arr::wrap($daftarMenunggu ?? ($menunggu ?? [])));
    $daftarHold = collect(Arr::wrap($daftarHold ?? ($holdList ?? [])));
    $riwayatSelesai = collect(Arr::wrap($riwayatSelesai ?? []));
    $daftarPengaduan = collect(Arr::wrap($daftarPengaduan ?? []));

    $waktuPanggilRaw = data_get($sedangDilayani, 'waktu_panggil');
    $startTs = null;
    $waktuPanggilFormatted = '-';

    if ($waktuPanggilRaw instanceof \DateTimeInterface) {
        $startTs = $waktuPanggilRaw->getTimestamp();
        $waktuPanggilFormatted = $waktuPanggilRaw->format('H:i:s');
    } elseif (is_numeric($waktuPanggilRaw)) {
        $startTs = (int) $waktuPanggilRaw;
        $waktuPanggilFormatted = date('H:i:s', $startTs);
    } elseif (is_string($waktuPanggilRaw) && $waktuPanggilRaw !== '') {
        $parsedTs = strtotime($waktuPanggilRaw);
        if ($parsedTs !== false) {
            $startTs = $parsedTs;
            $waktuPanggilFormatted = date('H:i:s', $parsedTs);
        } else {
            $waktuPanggilFormatted = $waktuPanggilRaw;
        }
    }

    $tiketAktif = data_get($sedangDilayani, 'pengaduan');
    $serverBaseUrl = rtrim(config('services.sipena_server.url', env('SERVER_API_URL', 'http://127.0.0.1:8001')), '/');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Operator CSO - PERUMDA Air Minum Tirta Khatulistiwa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f1f5f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .topbar-cso {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }
        .logo-cso {
            height: 42px;
            width: auto;
            object-fit: contain;
        }
        .nomor-aktif-box {
            background: linear-gradient(135deg, #0284c7, #0369a1);
            color: #ffffff;
            border-radius: 0.75rem;
        }
        .nomor-besar {
            font-size: 3rem;
            font-weight: 800;
            letter-spacing: 1px;
            line-height: 1.1;
        }
        .timer-badge {
            font-family: monospace;
            font-size: 1rem;
        }
    </style>
</head>
<body>

    <!-- Topbar CSO -->
    <nav class="navbar navbar-expand-lg topbar-cso py-2 sticky-top shadow-sm">
        <div class="container-fluid px-4">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ asset('images/logo-perumda.png') }}"
                     alt="PERUMDA Air Minum Tirta Khatulistiwa"
                     class="logo-cso"
                     onerror="this.style.display='none'">
                <div>
                    <div class="fw-bold text-dark lh-1">Panel Operator CSO</div>
                    <small class="text-muted">PERUMDA Air Minum Tirta Khatulistiwa</small>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 flex-wrap my-2 my-lg-0">
                <form action="{{ route('client.cso.index') }}" method="GET" class="d-flex align-items-center gap-2">
                    <label for="pilihLoket" class="small fw-semibold text-secondary mb-0">Loket:</label>
                    <select id="pilihLoket" name="loket" class="form-select form-select-sm" style="width: 130px;" onchange="this.form.submit()">
                        @foreach(['Loket 1', 'Loket 2', 'Loket 3'] as $loketOption)
                            <option value="{{ $loketOption }}" {{ $loketAktif === $loketOption ? 'selected' : '' }}>
                                {{ $loketOption }}
                            </option>
                        @endforeach
                    </select>
                </form>

                <a href="{{ route('client.display.index') }}" target="_blank" class="btn btn-outline-primary btn-sm fw-semibold">
                    Buka Display TV
                </a>
                <a href="{{ route('client.pengaduan.index') }}" class="btn btn-outline-secondary btn-sm fw-semibold">
                    Portal Pelanggan
                </a>

                <span class="small text-muted d-none d-md-inline ms-2">
                    Petugas: <strong class="text-dark">{{ session('cso_petugas_nama', 'CSO') }}</strong>
                </span>
                <form action="{{ $serverBaseUrl }}/api/cso/logout" method="POST" class="d-inline">
                    <button type="submit" class="btn btn-outline-danger btn-sm fw-semibold">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-4 py-4">

        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('info'))
            <div class="alert alert-info border-0 shadow-sm alert-dismissible fade show" role="alert">
                {{ session('info') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('warning'))
            <div class="alert alert-warning border-0 shadow-sm alert-dismissible fade show" role="alert">
                {{ session('warning') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row g-4">

            <!-- Kolom Kiri: Kontrol Panggilan & Tiket Aktif -->
            <div class="col-lg-7">

                <!-- Kartu Nomor Sedang Dilayani -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold text-secondary">Layanan Aktif — {{ $loketAktif }}</h6>
                        @if($sedangDilayani && $startTs)
                            <span class="badge bg-dark timer-badge"
                                  id="transaksiTimer"
                                  data-start-ts="{{ $startTs }}">
                                00:00:00
                            </span>
                        @else
                            <span class="badge bg-light text-muted border timer-badge">00:00:00</span>
                        @endif
                    </div>
                    <div class="card-body p-4">

                        @if($sedangDilayani)
                            <div class="nomor-aktif-box p-4 mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
                                <div>
                                    <span class="badge bg-light text-dark mb-2 text-uppercase">
                                        {{ data_get($sedangDilayani, 'status_antrian', 'aktif') }}
                                    </span>
                                    <div class="nomor-besar">{{ data_get($sedangDilayani, 'nomor_antrian', '-') }}</div>
                                    <div class="small opacity-90 mt-1">
                                        Dipanggil pukul {{ $waktuPanggilFormatted }} WIB
                                    </div>
                                </div>
                                <div class="text-sm-end">
                                    <div class="small opacity-75">Loket Pelayanan</div>
                                    <div class="fs-5 fw-bold">{{ data_get($sedangDilayani, 'loket', $loketAktif) }}</div>
                                    @if(!empty(data_get($tiketAktif, 'kode_tiket')))
                                        <div class="mt-2">
                                            <span class="badge bg-white text-primary fw-bold">
                                                {{ data_get($tiketAktif, 'kode_tiket') }}
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Detail Pengaduan Terkait -->
                            @if($tiketAktif)
                                <div class="bg-light p-3 rounded border mb-4 small">
                                    <div class="row g-2">
                                        <div class="col-sm-6">
                                            <span class="text-muted">Pelapor:</span>
                                            <strong class="text-dark">{{ data_get($tiketAktif, 'nama_pelapor', '-') }}</strong>
                                            <span class="text-muted">(ID: {{ data_get($tiketAktif, 'id_pelanggan', '-') }})</span>
                                        </div>
                                        <div class="col-sm-6">
                                            <span class="text-muted">No. HP:</span>
                                            <strong class="text-dark">{{ data_get($tiketAktif, 'no_hp', '-') }}</strong>
                                        </div>
                                        <div class="col-sm-6">
                                            <span class="text-muted">Kategori:</span>
                                            <strong class="text-primary">{{ data_get($tiketAktif, 'kategori', '-') }}</strong>
                                        </div>
                                        <div class="col-sm-6">
                                            <span class="text-muted">Status Tiket:</span>
                                            <span class="badge bg-info text-dark">{{ data_get($tiketAktif, 'status', '-') }}</span>
                                        </div>
                                        <div class="col-12">
                                            <span class="text-muted">Alamat / Lokasi:</span>
                                            <strong class="text-dark">{{ data_get($tiketAktif, 'alamat_lokasi', '-') }}</strong>
                                        </div>
                                        <div class="col-12">
                                            <span class="text-muted d-block mb-1">Rincian Keluhan:</span>
                                            <div class="p-2 bg-white rounded border text-dark">{{ data_get($tiketAktif, 'deskripsi', '-') }}</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Form Update Status & Catatan CSO -->
                                <form action="{{ route('client.cso.updateTiket') }}" method="POST" class="border-top pt-3 mb-4">
                                    @csrf
                                    <input type="hidden" name="pengaduan_id" value="{{ data_get($tiketAktif, 'id') }}">
                                    <input type="hidden" name="kode_tiket" value="{{ data_get($tiketAktif, 'kode_tiket') }}">
                                    <div class="row g-2 align-items-end">
                                        <div class="col-md-5">
                                            <label class="form-label small fw-semibold">Update Status Tiket</label>
                                            @php $statusSaatIni = data_get($tiketAktif, 'status'); @endphp
                                            <select name="status_tiket" class="form-select form-select-sm">
                                                @foreach([
                                                    'Menunggu Verifikasi CSO',
                                                    'Sedang Ditangani CSO (' . $loketAktif . ')',
                                                    'Diteruskan ke Tim Teknis Lapangan',
                                                    'Menunggu Konfirmasi Pelanggan',
                                                    'Selesai Ditangani CSO',
                                                ] as $statusOption)
                                                    <option value="{{ $statusOption }}" {{ $statusSaatIni === $statusOption ? 'selected' : '' }}>
                                                        {{ $statusOption }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-5">
                                            <label class="form-label small fw-semibold">Catatan Petugas CSO</label>
                                            <input type="text" name="catatan_cso" class="form-control form-control-sm"
                                                   placeholder="Catatan tindak lanjut..." value="{{ data_get($tiketAktif, 'catatan_cso', '') }}">
                                        </div>
                                        <div class="col-md-2 d-grid">
                                            <button type="submit" class="btn btn-sm btn-secondary fw-semibold">Simpan</button>
                                        </div>
                                    </div>
                                </form>
                            @endif

                            <!-- Tombol Aksi Antrian Aktif -->
                            <div class="d-flex flex-wrap gap-2">
                                <form action="{{ route('client.cso.aksi') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="action" value="recall">
                                    <input type="hidden" name="loket" value="{{ $loketAktif }}">
                                    <input type="hidden" name="antrian_id" value="{{ data_get($sedangDilayani, 'id') }}">
                                    <button type="submit" class="btn btn-outline-primary fw-semibold">
                                        Panggil Ulang (Recall)
                                    </button>
                                </form>

                                <form action="{{ route('client.cso.aksi') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="action" value="hold">
                                    <input type="hidden" name="loket" value="{{ $loketAktif }}">
                                    <input type="hidden" name="antrian_id" value="{{ data_get($sedangDilayani, 'id') }}">
                                    <button type="submit" class="btn btn-warning text-dark fw-semibold">
                                        Hold
                                    </button>
                                </form>

                                <form action="{{ route('client.cso.aksi') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="action" value="transfer">
                                    <input type="hidden" name="loket" value="{{ $loketAktif }}">
                                    <input type="hidden" name="antrian_id" value="{{ data_get($sedangDilayani, 'id') }}">
                                    <button type="submit" class="btn btn-info text-dark fw-semibold">
                                        Transfer ke Teknis
                                    </button>
                                </form>

                                <form action="{{ route('client.cso.aksi') }}" method="POST" class="ms-auto">
                                    @csrf
                                    <input type="hidden" name="action" value="finish">
                                    <input type="hidden" name="loket" value="{{ $loketAktif }}">
                                    <input type="hidden" name="antrian_id" value="{{ data_get($sedangDilayani, 'id') }}">
                                    <button type="submit" class="btn btn-success fw-semibold">
                                        Finish (Selesai)
                                    </button>
                                </form>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <p class="text-muted mb-3">Belum ada antrian aktif di <strong>{{ $loketAktif }}</strong>.</p>
                                <form action="{{ route('client.cso.aksi') }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="action" value="fresh_call">
                                    <input type="hidden" name="loket" value="{{ $loketAktif }}">
                                    <button type="submit" class="btn btn-primary btn-lg px-4 fw-semibold"
                                            {{ $daftarMenunggu->isEmpty() ? 'disabled' : '' }}>
                                        Fresh Call (Panggil Antrian Berikutnya)
                                    </button>
                                </form>
                                @if($daftarMenunggu->isEmpty())
                                    <div class="small text-muted mt-2">Antrian menunggu kosong saat ini.</div>
                                @endif
                            </div>
                        @endif

                    </div>
                </div>

                <!-- Daftar Pengaduan Terbaru -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold text-secondary">Daftar Tiket Pengaduan Terbaru</h6>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode Tiket</th>
                                    <th>Pelapor</th>
                                    <th>Kategori</th>
                                    <th>Antrian</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($daftarPengaduan as $item)
                                    <tr>
                                        <td class="fw-semibold text-primary">{{ data_get($item, 'kode_tiket', '-') }}</td>
                                        <td>
                                            <div>{{ data_get($item, 'nama_pelapor', '-') }}</div>
                                            <small class="text-muted">ID: {{ data_get($item, 'id_pelanggan', '-') }}</small>
                                        </td>
                                        <td>{{ data_get($item, 'kategori', '-') }}</td>
                                        <td>
                                            @if(!empty(data_get($item, 'antrian.nomor_antrian')))
                                                <span class="badge bg-secondary">{{ data_get($item, 'antrian.nomor_antrian') }}</span>
                                            @elseif(!empty(data_get($item, 'nomor_antrian')))
                                                <span class="badge bg-secondary">{{ data_get($item, 'nomor_antrian') }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td><span class="badge bg-info text-dark">{{ data_get($item, 'status', '-') }}</span></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">Belum ada data pengaduan masuk.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            <!-- Kolom Kanan: Antrian Menunggu, Hold, dan Riwayat -->
            <div class="col-lg-5">

                <!-- Antrian Menunggu -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold text-secondary">Antrian Menunggu</h6>
                        <span class="badge bg-primary rounded-pill">{{ $daftarMenunggu->count() }}</span>
                    </div>
                    <div class="list-group list-group-flush" style="max-height: 260px; overflow-y: auto;">
                        @forelse($daftarMenunggu as $antri)
                            <div class="list-group-item d-flex justify-content-between align-items-center py-2 px-3">
                                <div>
                                    <span class="fw-bold text-dark">{{ data_get($antri, 'nomor_antrian', '-') }}</span>
                                    @if(!empty(data_get($antri, 'pengaduan.nama_pelapor')))
                                        <div class="small text-muted">
                                            {{ data_get($antri, 'pengaduan.nama_pelapor') }} &bull; {{ data_get($antri, 'pengaduan.kategori') }}
                                        </div>
                                    @elseif(!empty(data_get($antri, 'nama_pelapor')))
                                        <div class="small text-muted">
                                            {{ data_get($antri, 'nama_pelapor') }} &bull; {{ data_get($antri, 'kategori') }}
                                        </div>
                                    @endif
                                </div>
                                <span class="badge bg-light text-secondary border">Menunggu</span>
                            </div>
                        @empty
                            <div class="list-group-item text-center py-4 text-muted small">
                                Tidak ada antrian menunggu.
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Antrian Ditahan (Hold) -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold text-secondary">Daftar Hold</h6>
                        <span class="badge bg-warning text-dark rounded-pill">{{ $daftarHold->count() }}</span>
                    </div>
                    <div class="list-group list-group-flush">
                        @forelse($daftarHold as $index => $holdItem)
                            <div class="list-group-item d-flex justify-content-between align-items-center py-2 px-3">
                                <div>
                                    <span class="fw-bold text-dark">{{ data_get($holdItem, 'nomor_antrian', '-') }}</span>
                                    @if(!empty(data_get($holdItem, 'pengaduan.nama_pelapor')))
                                        <div class="small text-muted">{{ data_get($holdItem, 'pengaduan.nama_pelapor') }}</div>
                                    @elseif(!empty(data_get($holdItem, 'nama_pelapor')))
                                        <div class="small text-muted">{{ data_get($holdItem, 'nama_pelapor') }}</div>
                                    @endif
                                </div>
                                <form action="{{ route('client.cso.aksi') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="action" value="recall_hold">
                                    <input type="hidden" name="index" value="{{ $index }}">
                                    <input type="hidden" name="loket" value="{{ $loketAktif }}">
                                    <input type="hidden" name="antrian_id" value="{{ data_get($holdItem, 'id') }}">
                                    <button type="submit" class="btn btn-sm btn-outline-success fw-semibold">
                                        Panggil Lagi
                                    </button>
                                </form>
                            </div>
                        @empty
                            <div class="list-group-item text-center py-3 text-muted small">
                                Tidak ada antrian yang di-hold.
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Riwayat Selesai Hari Ini -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold text-secondary">Riwayat Selesai Hari Ini</h6>
                        <span class="badge bg-success rounded-pill">{{ $riwayatSelesai->count() }}</span>
                    </div>
                    <div class="list-group list-group-flush" style="max-height: 220px; overflow-y: auto;">
                        @forelse($riwayatSelesai as $selesaiItem)
                            <div class="list-group-item d-flex justify-content-between align-items-center py-2 px-3 small">
                                <div>
                                    <strong class="text-dark">{{ data_get($selesaiItem, 'nomor_antrian', '-') }}</strong>
                                    @if(!empty(data_get($selesaiItem, 'pengaduan.nama_pelapor')))
                                        <span class="text-muted">- {{ data_get($selesaiItem, 'pengaduan.nama_pelapor') }}</span>
                                    @elseif(!empty(data_get($selesaiItem, 'nama_pelapor')))
                                        <span class="text-muted">- {{ data_get($selesaiItem, 'nama_pelapor') }}</span>
                                    @endif
                                </div>
                                <span class="text-muted">{{ data_get($selesaiItem, 'waktu_selesai', '-') }}</span>
                            </div>
                        @empty
                            <div class="list-group-item text-center py-3 text-muted small">
                                Belum ada antrian selesai hari ini.
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const timerEl = document.getElementById('transaksiTimer');
        if (timerEl && timerEl.dataset.startTs) {
            const startTs = parseInt(timerEl.dataset.startTs, 10);
            if (!Number.isNaN(startTs)) {
                const nowTs = Math.floor(Date.now() / 1000);
                let elapsed = Math.max(0, nowTs - startTs);

                function updateTimer() {
                    const jam = String(Math.floor(elapsed / 3600)).padStart(2, '0');
                    const menit = String(Math.floor((elapsed % 3600) / 60)).padStart(2, '0');
                    const detik = String(elapsed % 60).padStart(2, '0');
                    timerEl.textContent = `${jam}:${menit}:${detik}`;
                    elapsed++;
                }

                updateTimer();
                setInterval(updateTimer, 1000);
            }
        }
    </script>
</body>
</html>