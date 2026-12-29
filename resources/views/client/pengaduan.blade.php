@extends('layouts.client')

@section('title', 'Pilih Layanan Antrian')

@push('styles')
<style>
    .kiosk-card-bayar .kiosk-icon-box {
        background:
            linear-gradient(180deg, rgba(255, 255, 255, 0.36) 0%, rgba(255, 255, 255, 0.05) 48%, rgba(153, 27, 27, 0.35) 100%),
            linear-gradient(145deg, #ff6b4a 0%, #e52d27 55%, #b91c1c 100%);
        border: 2px solid rgba(254, 202, 202, 0.88);
        box-shadow:
            0 8px 18px rgba(153, 27, 27, 0.4),
            inset 0 2px 3px rgba(255, 255, 255, 0.65),
            inset 0 -3px 6px rgba(127, 29, 29, 0.45);
    }
    .kiosk-card-bayar .kiosk-icon-box::after {
        content: "";
        position: absolute;
        inset: 4px;
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, 0.28);
        pointer-events: none;
    }
    .kiosk-card-cso .kiosk-icon-box {
        background:
            linear-gradient(180deg, rgba(255, 255, 255, 0.36) 0%, rgba(255, 255, 255, 0.05) 48%, rgba(3, 105, 161, 0.35) 100%),
            linear-gradient(145deg, #2596be 0%, #0b63b8 55%, #07478a 100%);
        border: 2px solid rgba(186, 230, 253, 0.85);
        box-shadow:
            0 8px 18px rgba(7, 71, 138, 0.4),
            inset 0 2px 3px rgba(255, 255, 255, 0.65),
            inset 0 -3px 6px rgba(3, 55, 110, 0.45);
    }
    .kiosk-card-cso .kiosk-icon-box::after {
        content: "";
        position: absolute;
        inset: 4px;
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, 0.25);
        pointer-events: none;
    }
</style>
@endpush

@section('content')
<div class="w-100 mx-auto" style="max-width: 960px;">
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="d-grid gap-4">
        <button type="button"
                class="kiosk-service-card kiosk-card-bayar"
                data-layanan="PEMBAYARAN"
                data-prefix="A"
                onclick="ambilAntrianLayanan('PEMBAYARAN', 'A')">
            <div class="kiosk-dots" aria-hidden="true">
                <span></span><span></span>
            </div>
            <div class="kiosk-icon-box" aria-hidden="true">
                <svg width="74" height="74" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="5" width="20" height="14" rx="2.5"></rect>
                    <line x1="2" y1="10" x2="22" y2="10"></line>
                    <line x1="6" y1="15" x2="10" y2="15"></line>
                </svg>
            </div>
            <div>
                <div class="kiosk-service-title">PEMBAYARAN</div>
                <div class="kiosk-service-desc">Bayar Tagihan Air &amp; Lainnya</div>
            </div>
        </button>

        <button type="button"
                class="kiosk-service-card kiosk-card-cso"
                data-layanan="CSO"
                data-prefix="B"
                onclick="ambilAntrianLayanan('CSO', 'B')">
            <div class="kiosk-dots" aria-hidden="true">
                <span></span><span></span><span></span>
            </div>
            <div class="kiosk-icon-box" aria-hidden="true">
                <svg width="82" height="82" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <filter id="csoIconShadow" x="-15%" y="-15%" width="130%" height="130%">
                            <feDropShadow dx="0" dy="2" stdDeviation="1.5" flood-color="#042f66" flood-opacity="0.45"/>
                        </filter>
                    </defs>
                    <g filter="url(#csoIconShadow)" fill="#ffffff">
                        <!-- Band atas headset -->
                        <path d="M17 27C17 17.6112 23.7157 11 32 11C40.2843 11 47 17.6112 47 27V29.5H43.5V27C43.5 19.6 38.35 14.5 32 14.5C25.65 14.5 20.5 19.6 20.5 27V29.5H17V27Z"/>
                        <!-- Kepala -->
                        <circle cx="32" cy="26.5" r="9.2"/>
                        <!-- Earcup kiri -->
                        <rect x="13" y="23.5" width="6.5" height="12" rx="3.25"/>
                        <!-- Earcup kanan -->
                        <rect x="44.5" y="23.5" width="6.5" height="12" rx="3.25"/>
                        <!-- Tangkai mic & mouthpiece -->
                        <path d="M45.5 34.5C45.5 39.2 41.8 42.2 36.8 42.6" stroke="#ffffff" stroke-width="2.8" stroke-linecap="round" fill="none"/>
                        <ellipse cx="34.2" cy="42.7" rx="3.3" ry="2.2"/>
                        <!-- Bahu / torso operator -->
                        <path d="M13 53C13 44.5 20.8 40.5 32 40.5C43.2 40.5 51 44.5 51 53V54.5H13V53Z"/>
                    </g>
                </svg>
            </div>
            <div>
                <div class="kiosk-service-title">CSO</div>
                <div class="kiosk-service-desc">Pelayanan Pelanggan &amp; Pengaduan</div>
            </div>
        </button>
    </div>
</div>

<!-- Modal Nomor Antrian (Cetak Otomatis + Delay) -->
<div class="modal fade" id="modalAntrian" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Nomor Antrian Berhasil Diambil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body text-center py-4">
                <div id="strukAntrianPrint">
                    <div class="fw-bold small text-uppercase">PERUMDA Air Minum Tirta Khatulistiwa</div>
                    <div class="small text-muted mb-2" id="strukLayananLabel">LAYANAN CSO</div>
                    <div class="display-2 fw-bolder my-2" id="strukNomorAntrian">B-001</div>
                    <div class="small text-muted" id="strukWaktu"></div>
                    <div class="small mt-2">Silakan menunggu panggilan loket.</div>
                </div>
                <div class="small text-primary fw-semibold mt-4" id="strukAutoStatus">
                    Mencetak struk otomatis... kembali dalam <span id="strukCountdown">3</span> detik.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const SIPENA_SERVER_URL = "{{ rtrim(config('services.sipena_server.url', 'http://127.0.0.1:8000'), '/') }}";
    const AUTO_CLOSE_DELAY_SEC = 6;

    let autoPrintTimer = null;
    let countdownTimer = null;
    let autoCloseTimer = null;

    function setLayananButtonsDisabled(disabled) {
        document.querySelectorAll('.kiosk-service-card').forEach(btn => {
            btn.disabled = disabled;
        });
    }

    function bersihkanTimerStruk() {
        clearTimeout(autoPrintTimer);
        clearInterval(countdownTimer);
        clearTimeout(autoCloseTimer);
        autoPrintTimer = null;
        countdownTimer = null;
        autoCloseTimer = null;
    }

    function formatWaktuStruk(rawWaktu) {
        const parsed = rawWaktu ? new Date(rawWaktu) : new Date();
        const targetDate = Number.isNaN(parsed.getTime()) ? new Date() : parsed;

        return targetDate.toLocaleString('id-ID', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
    }

    function ekstrakNomorAntrian(payload, prefix) {
        const sumber = payload?.data ?? payload ?? {};
        return (
            sumber.nomor_antrian ||
            sumber.kode_antrian ||
            sumber.nomor ||
            sumber.antrian?.nomor_antrian ||
            `${prefix}-001`
        );
    }

    function ekstrakLabelLayanan(payload, namaLayanan) {
        const sumber = payload?.data ?? payload ?? {};
        return (
            sumber.layanan ||
            sumber.jenis_layanan ||
            sumber.kategori ||
            namaLayanan
        );
    }

    function ekstrakWaktu(payload) {
        const sumber = payload?.data ?? payload ?? {};
        return (
            sumber.waktu_ambil ||
            sumber.created_at ||
            sumber.waktu_server ||
            null
        );
    }

    function prosesStrukOtomatis(modalEl, delaySec = AUTO_CLOSE_DELAY_SEC) {
        bersihkanTimerStruk();

        let sisaDetik = delaySec;
        const countdownEl = document.getElementById('strukCountdown');
        if (countdownEl) {
            countdownEl.textContent = sisaDetik;
        }

        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.show();

        // Cetak otomatis setelah modal tampil singkat
        autoPrintTimer = setTimeout(() => {
            window.print();
        }, 350);

        // Hitung mundur sebelum modal ditutup otomatis
        countdownTimer = setInterval(() => {
            sisaDetik -= 1;
            if (countdownEl) {
                countdownEl.textContent = Math.max(0, sisaDetik);
            }
            if (sisaDetik <= 0) {
                clearInterval(countdownTimer);
                countdownTimer = null;
            }
        }, 1000);

        // Tutup modal otomatis setelah delay selesai
        autoCloseTimer = setTimeout(() => {
            bersihkanTimerStruk();
            modal.hide();
            setLayananButtonsDisabled(false);
        }, delaySec * 1000);
    }

    document.getElementById('modalAntrian')?.addEventListener('hidden.bs.modal', () => {
        bersihkanTimerStruk();
        setLayananButtonsDisabled(false);
    });

    async function ambilAntrianLayanan(namaLayanan, prefix) {
        setLayananButtonsDisabled(true);

        try {
            const response = await fetch(`${SIPENA_SERVER_URL}/api/antrian/ambil`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    layanan: namaLayanan,
                    jenis_layanan: namaLayanan,
                    prefix: prefix
                })
            });

            const data = await response.json().catch(() => ({}));

            if (!response.ok) {
                throw new Error(data.message || `Gagal mengambil antrian (HTTP ${response.status}).`);
            }

            const nomorFormatted = ekstrakNomorAntrian(data, prefix);
            const labelLayanan = ekstrakLabelLayanan(data, namaLayanan);
            const waktuStruk = formatWaktuStruk(ekstrakWaktu(data));

            document.getElementById('strukLayananLabel').textContent = `LAYANAN ${String(labelLayanan).toUpperCase()}`;
            document.getElementById('strukNomorAntrian').textContent = nomorFormatted;
            document.getElementById('strukWaktu').textContent = waktuStruk;

            const modalEl = document.getElementById('modalAntrian');
            prosesStrukOtomatis(modalEl, AUTO_CLOSE_DELAY_SEC);
        } catch (error) {
            bersihkanTimerStruk();
            setLayananButtonsDisabled(false);
            alert(error.message || 'Tidak dapat terhubung ke server antrian.');
        }
    }
</script>
@endpush