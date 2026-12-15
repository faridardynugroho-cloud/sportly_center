<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Lapangan — Sportly Center</title>
    @include('partials.theme')
    <style>
        html,
        body {
            background: var(--alabaster-hay);
            color: var(--tilled-earth);
        }

        .wrap {
            max-width: 1080px;
            margin: 0 auto;
            padding: 0 24px;
            position: relative;
        }

        /* Ambient glow, senada sama .hero::before di home — biar kerasa satu keluarga desain */
        .glow {
            position: absolute;
            top: -60px;
            right: -120px;
            width: 380px;
            height: 380px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(221, 92, 54, .12), transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 28px 0 8px;
            position: relative;
            z-index: 1;
        }

        .logo {
            font-family: var(--font-display);
            font-size: 22px;
            letter-spacing: .04em;
            color: var(--tilled-earth);
        }

        .logo span {
            color: var(--cherry-grove);
        }

        .topbar .btn-ghost {
            border-color: rgba(19, 48, 32, .25);
            color: var(--tilled-earth);
            padding: 10px 20px;
            font-size: 13.5px;
        }

        .page-head {
            padding: 30px 0 10px;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            position: relative;
            z-index: 1;
        }

        .page-head .eyebrow {
            color: var(--cherry-grove);
        }

        .page-head h1 {
            font-family: var(--font-display);
            font-weight: 400;
            font-size: clamp(32px, 4.5vw, 46px);
            letter-spacing: .005em;
            margin: 6px 0 0;
        }

        .page-head .btn-primary {
            box-shadow: 0 10px 24px rgba(240, 190, 73, .3);
        }

        .section {
            padding: 30px 0 60px;
            position: relative;
            z-index: 1;
        }

        .section-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 18px;
        }

        .section-head h2 {
            font-family: var(--font-display);
            font-weight: 400;
            font-size: 24px;
            letter-spacing: .005em;
            margin: 4px 0 0;
        }

        .live-tag {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 12.5px;
            font-weight: 600;
            color: rgba(19, 48, 32, .55);
            background: #fff;
            border: 1px solid rgba(19, 48, 32, .1);
            padding: 7px 13px;
            border-radius: 999px;
        }

        .live-tag .pulse {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--forest-fern);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(50, 112, 57, .55);
            }

            70% {
                box-shadow: 0 0 0 8px rgba(50, 112, 57, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(50, 112, 57, 0);
            }
        }

        .jadwal-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        .jadwal-card {
            position: relative;
            display: flex;
            background: #FFFDF7;
            border: 1px solid rgba(19, 48, 32, .08);
            border-radius: var(--radius-md);
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(19, 48, 32, .03), 0 10px 24px rgba(19, 48, 32, .045);
            transition: transform .16s ease, box-shadow .16s ease;
        }

        .jadwal-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 8px rgba(19, 48, 32, .05), 0 18px 34px rgba(19, 48, 32, .08);
        }

        .jadwal-card--berlangsung {
            border-color: rgba(50, 112, 57, .3);
            box-shadow: 0 2px 4px rgba(50, 112, 57, .06), 0 10px 24px rgba(50, 112, 57, .1);
        }

        .jadwal-card__accent {
            width: 5px;
            flex-shrink: 0;
            background: rgba(19, 48, 32, .12);
        }

        .jadwal-card--berlangsung .jadwal-card__accent {
            background: var(--forest-fern);
        }

        .jadwal-card--belum_dimulai .jadwal-card__accent {
            background: var(--wheat-sunrise);
        }

        .jadwal-card--selesai .jadwal-card__accent {
            background: rgba(19, 48, 32, .18);
        }

        .jadwal-card__body {
            padding: 26px 26px 24px;
            flex: 1;
            min-width: 0;
        }

        .jadwal-card__top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .jadwal-card__jenis {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--tilled-earth);
            background: rgba(19, 48, 32, .06);
            padding: 4px 9px;
            border-radius: 999px;
        }

        .jadwal-card__progress {
            margin-top: 14px;
            height: 5px;
            border-radius: 999px;
            background: rgba(19, 48, 32, .08);
            overflow: hidden;
        }

        .jadwal-card__progress-bar {
            height: 100%;
            border-radius: 999px;
            background: linear-gradient(90deg, var(--forest-fern), #4c9a55);
            transition: width .3s ease;
        }

        .jadwal-card__nama {
            font-family: var(--font-display);
            font-weight: 400;
            font-size: 25px;
            letter-spacing: .005em;
            margin: 0 0 16px;
        }

        .jadwal-card__jam {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 15px;
            font-weight: 700;
            color: rgba(19, 48, 32, .8);
            margin-bottom: 18px;
        }

        .jadwal-card__jam svg {
            width: 15px;
            height: 15px;
            flex-shrink: 0;
            opacity: .55;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 700;
            padding: 5px 11px 5px 9px;
            border-radius: 999px;
        }

        .status-pill .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .status-pill--berlangsung {
            background: var(--forest-fern);
            color: var(--alabaster-hay);
        }

        .status-pill--berlangsung .dot {
            background: var(--alabaster-hay);
            animation: pulse-white 1.8s infinite;
        }

        @keyframes pulse-white {
            0% {
                box-shadow: 0 0 0 0 rgba(248, 237, 217, .6);
            }

            70% {
                box-shadow: 0 0 0 6px rgba(248, 237, 217, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(248, 237, 217, 0);
            }
        }

        .status-pill--belum_dimulai {
            background: var(--wheat-sunrise);
            color: var(--tilled-earth);
        }

        .status-pill--belum_dimulai .dot {
            background: var(--tilled-earth);
        }

        .status-pill--selesai {
            background: rgba(19, 48, 32, .08);
            color: rgba(19, 48, 32, .5);
        }

        .status-pill--selesai .dot {
            background: rgba(19, 48, 32, .35);
        }

        .empty-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 48px 20px;
            background: #FFFDF7;
            border: 1.5px dashed rgba(19, 48, 32, .18);
            border-radius: var(--radius-lg);
            color: rgba(19, 48, 32, .5);
            font-size: 14.5px;
        }

        .empty-state svg {
            width: 32px;
            height: 32px;
            margin-bottom: 10px;
            opacity: .4;
        }

        footer {
            border-top: 1px solid rgba(19, 48, 32, .1);
            padding: 22px 0 32px;
            font-size: 13px;
            color: rgba(19, 48, 32, .5);
            position: relative;
            z-index: 1;
        }

        @media (prefers-reduced-motion: reduce) {

            .pulse,
            .status-pill--berlangsung .dot,
            .jadwal-card {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>

<body>

    <div class="wrap">
        <div class="glow" aria-hidden="true"></div>

        <div class="topbar">
            <div class="logo">Sportly<span>.</span>Center</div>
            <a href="{{ route('home') }}" class="btn btn-ghost">← Kembali ke Beranda</a>
        </div>

        <div class="page-head">
            <div>
                <p class="eyebrow">Jadwal Lapangan</p>
                <h1>Cek jadwal, lalu booking.</h1>
            </div>
            <a href="{{ route('pelanggan.booking.create') }}" class="btn btn-primary">Booking Sekarang</a>
        </div>

        <section class="section">
            <div class="section-head">
                <div>
                    <p class="eyebrow" style="margin:0;">Hari Ini</p>
                    <h2>{{ now()->translatedFormat('l, d F Y') }}</h2>
                </div>
                <span class="live-tag"><span class="pulse"></span> Update langsung</span>
            </div>

            <div class="jadwal-grid">
                @forelse ($jadwalHariIni as $item)
                    @include('pelanggan.jadwal-card', ['item' => $item])
                @empty
                    <div class="empty-state">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                            stroke-linecap="round" stroke-linejoin="round" style="margin:0 auto 10px; display:block;">
                            <rect x="3" y="4" width="18" height="17" rx="2"></rect>
                            <path d="M16 2v4"></path>
                            <path d="M8 2v4"></path>
                            <path d="M3 10h18"></path>
                        </svg>
                        Belum ada reservasi hari ini. Jadi lapangan kosong semua!
                    </div>
                @endforelse
            </div>
        </section>

        <footer>
            &copy; {{ now()->year }} Sportly Center. Semua hak dilindungi.
        </footer>

    </div>

    <script>
        (function() {
            function msSampaiTengahMalamBerikutnya() {
                const sekarang = new Date();
                const tengahMalam = new Date(sekarang);
                tengahMalam.setHours(24, 0, 5, 0); // +5 detik jaga-jaga
                return tengahMalam - sekarang;
            }
            setTimeout(() => window.location.reload(), msSampaiTengahMalamBerikutnya());
            // biar status berlangsung/selesai juga ikut update tanpa reload manual
            setInterval(() => window.location.reload(), 5 * 60 * 1000);
        })();
    </script>

     @include('pelanggan.wa-admin')

</body>

</html>
