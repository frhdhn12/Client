<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Layanan Antrian Kiosk') - PERUMDA Air Minum Tirta Khatulistiwa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --kiosk-topbar-h: 74px;
            --kiosk-sidebar-w: 245px;
        }
        html, body {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            user-select: none;
            overflow-x: hidden;
        }
        .kiosk-shell {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background:
                radial-gradient(circle at 15% 55%, rgba(52, 211, 153, 0.25), transparent 45%),
                radial-gradient(circle at 85% 45%, rgba(34, 197, 94, 0.28), transparent 50%),
                linear-gradient(100deg, #0d6e4e 0%, #147a7c 32%, #1d5f8a 62%, #2b8a57 100%);
        }
        .kiosk-topbar {
            height: var(--kiosk-topbar-h);
            background-color: #ffffff;
            border-bottom: 2px solid #cbd5e1;
            padding: 8px 24px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.08);
            z-index: 10;
        }
        .kiosk-brand-group {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }
        .kiosk-logo {
            height: 50px;
            width: auto;
            object-fit: contain;
        }
        .kiosk-brand-text {
            line-height: 1.15;
            color: #1e293b;
            font-weight: 800;
            font-size: 0.78rem;
            letter-spacing: 0.3px;
            text-transform: uppercase;
        }
        .kiosk-header-title {
            flex: 1;
            text-align: center;
            font-weight: 800;
            font-size: clamp(1.1rem, 2.2vw, 1.85rem);
            color: #1e293b;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin: 0;
        }
        .kiosk-body {
            flex: 1;
            display: flex;
            min-height: calc(100vh - var(--kiosk-topbar-h));
        }
        .kiosk-sidebar {
            width: var(--kiosk-sidebar-w);
            min-width: 210px;
            background: linear-gradient(180deg, rgba(22, 163, 110, 0.78) 0%, rgba(15, 118, 110, 0.85) 55%, rgba(13, 94, 78, 0.92) 100%);
            border-right: 1px solid rgba(255, 255, 255, 0.22);
            box-shadow: 4px 0 18px rgba(16, 185, 129, 0.16);
            padding: 28px 18px 22px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .kiosk-prompt-wrap {
            margin-top: 22px;
            text-align: center;
        }
        .kiosk-prompt {
            font-size: 1.55rem;
            font-weight: 800;
            line-height: 1.24;
            color: #ffffff;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-shadow: 0 2px 6px rgba(0, 0, 0, 0.25);
        }
        .kiosk-clock {
            text-align: center;
            color: #ffffff;
            font-weight: 700;
            line-height: 1.35;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.25);
        }
        .kiosk-clock .kiosk-date {
            font-size: 0.98rem;
        }
        .kiosk-clock .kiosk-time {
            font-size: 1.05rem;
        }
        .kiosk-main {
            flex: 1;
            padding: 28px 36px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .kiosk-service-card {
            width: 100%;
            border: none;
            border-radius: 18px;
            padding: 24px 30px;
            display: flex;
            align-items: center;
            gap: 28px;
            text-align: left;
            color: #ffffff;
            position: relative;
            overflow: hidden;
            cursor: pointer;
            transition: transform 0.12s ease, box-shadow 0.15s ease, filter 0.15s ease;
        }
        .kiosk-service-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 46%;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.28) 0%, rgba(255, 255, 255, 0.04) 100%);
            pointer-events: none;
        }
        .kiosk-service-card:hover {
            filter: brightness(1.04);
            color: #ffffff;
        }
        .kiosk-service-card:active {
            transform: scale(0.985);
        }
        .kiosk-card-bayar {
            background: linear-gradient(90deg, #e52d27 0%, #ff512f 100%);
            box-shadow: 0 12px 26px rgba(0, 0, 0, 0.25), inset 0 0 0 2px rgba(255, 255, 255, 0.45);
        }
        .kiosk-card-cso {
            background: linear-gradient(90deg, #0946b8 0%, #1d70f0 100%);
            box-shadow: 0 12px 26px rgba(0, 0, 0, 0.25), inset 0 0 0 2px rgba(255, 255, 255, 0.45);
        }
        .kiosk-icon-box {
            width: 118px;
            height: 118px;
            min-width: 118px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 1;
        }
        .kiosk-card-bayar .kiosk-icon-box {
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.25), rgba(153, 27, 27, 0.28));
            box-shadow: inset 0 1px 1px rgba(255, 255, 255, 0.6), 0 6px 14px rgba(0, 0, 0, 0.16);
        }
        .kiosk-card-cso .kiosk-icon-box {
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.22), rgba(30, 58, 138, 0.32));
            box-shadow: inset 0 1px 1px rgba(255, 255, 255, 0.6), 0 6px 14px rgba(0, 0, 0, 0.16);
        }
        .kiosk-service-title {
            font-size: clamp(2rem, 3.6vw, 3rem);
            font-weight: 800;
            line-height: 1.05;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            text-shadow: 0 2px 6px rgba(0, 0, 0, 0.22);
            position: relative;
            z-index: 1;
        }
        .kiosk-service-desc {
            font-size: clamp(0.95rem, 1.45vw, 1.2rem);
            font-weight: 500;
            color: rgba(255, 255, 255, 0.96);
            margin-top: 6px;
            position: relative;
            z-index: 1;
        }
        .kiosk-dots {
            position: absolute;
            top: 14px;
            right: 18px;
            display: flex;
            gap: 5px;
            opacity: 0.55;
            z-index: 1;
        }
        .kiosk-dots span {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background-color: #ffffff;
        }
        @media (max-width: 900px) {
            .kiosk-header-title {
                display: none;
            }
            .kiosk-body {
                flex-direction: column;
            }
            .kiosk-sidebar {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid rgba(255, 255, 255, 0.22);
                padding: 14px 20px;
                flex-direction: row;
                align-items: center;
            }
            .kiosk-prompt-wrap {
                margin-top: 0;
                text-align: left;
            }
            .kiosk-prompt {
                font-size: 1.2rem;
            }
            .kiosk-clock {
                text-align: right;
            }
            .kiosk-main {
                padding: 20px;
            }
            .kiosk-icon-box {
                width: 84px;
                height: 84px;
                min-width: 84px;
            }
            .kiosk-icon-box svg {
                width: 50px;
                height: 50px;
            }
        }
        @media print {
            body * {
                visibility: hidden;
            }
            #strukAntrianPrint, #strukAntrianPrint * {
                visibility: visible;
            }
            #strukAntrianPrint {
                position: fixed;
                left: 0;
                top: 0;
                width: 80mm;
                padding: 8px;
                background: #ffffff;
                color: #000000;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="kiosk-shell">
        <header class="kiosk-topbar">
            <a href="{{ route('client.pengaduan.index') }}" class="kiosk-brand-group">
                <img src="{{ asset('images/logo-perumda.png') }}"
                     alt="PERUMDA Air Minum Tirta Khatulistiwa"
                     class="kiosk-logo"
                     onerror="this.style.display='none'">
                <span class="kiosk-brand-text">
                        <br><br>
                </span>
            </a>

            <h1 class="kiosk-header-title">PERUMDA AIR MINUM TIRTA KHATULISTIWA</h1>
        </header>

        <div class="kiosk-body">
            <aside class="kiosk-sidebar">
                <div class="kiosk-prompt-wrap">
                    <div class="kiosk-prompt">
                        SILAHKAN<br>
                        PILIH<br>
                        LAYANAN
                    </div>
                </div>

                <div class="kiosk-clock" id="kioskClock">
                    <div class="kiosk-date" id="kioskDate">{{ date('d/m/Y') }}</div>
                    <div class="kiosk-time" id="kioskTime">{{ date('h:i:s A') }}</div>
                </div>
            </aside>

            <main class="kiosk-main">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function updateKioskClock() {
            const dateEl = document.getElementById('kioskDate');
            const timeEl = document.getElementById('kioskTime');

            function tick() {
                const now = new Date();
                const dd = String(now.getDate()).padStart(2, '0');
                const mm = String(now.getMonth() + 1).padStart(2, '0');
                const yyyy = now.getFullYear();

                let hours = now.getHours();
                const minutes = String(now.getMinutes()).padStart(2, '0');
                const seconds = String(now.getSeconds()).padStart(2, '0');
                const ampm = hours >= 12 ? 'PM' : 'AM';
                hours = hours % 12;
                hours = hours ? hours : 12;
                const hh = String(hours).padStart(2, '0');

                if (dateEl) dateEl.textContent = `${dd}/${mm}/${yyyy}`;
                if (timeEl) timeEl.textContent = `${hh}:${minutes}:${seconds} ${ampm}`;
            }

            tick();
            setInterval(tick, 1000);
        })();
    </script>
    @stack('scripts')
</body>
</html>