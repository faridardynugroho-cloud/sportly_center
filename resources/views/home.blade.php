<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sportly Center — Booking Lapangan</title>
    @include('partials.theme')
    <style>
        .wrap { max-width: 1080px; margin: 0 auto; padding: 0 24px; }

        /* ===== HERO ===== */
        .hero {
            padding: 64px 0 48px;
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: "";
            position: absolute;
            top: -180px; right: -180px;
            width: 420px; height: 420px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(240,190,73,.16), transparent 70%);
            pointer-events: none;
        }
        .hero-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 40px;
        }
        .logo {
            font-family: var(--font-display);
            font-size: 24px;
            letter-spacing: .04em;
        }
        .logo span { color: var(--wheat-sunrise); }

        .hero h1 {
            font-family: var(--font-display);
            font-size: clamp(40px, 6vw, 68px);
            line-height: 1.02;
            letter-spacing: .01em;
            margin: 14px 0 18px;
            max-width: 720px;
        }
        .hero h1 .accent { color: var(--wheat-sunrise); }

        /* FIX: only the hero intro paragraph gets the light color now — was ".hero p",
           which also matched .entry-desc nested inside the cards and overrode it
           because ".hero p" has higher specificity than a single ".entry-desc" class. */
        .hero-lede {
            font-size: 17px;
            line-height: 1.6;
            color: rgba(248, 237, 217, .78);
            max-width: 520px;
            margin: 0 0 36px;
        }

        /* ===== ENTRY CARDS ===== */
        .entries {
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            gap: 20px;
        }
        @media (max-width: 720px) {
            .entries { grid-template-columns: 1fr; }
        }

        .entry-card {
            border-radius: var(--radius-lg);
            padding: 32px;
            display: flex;
            flex-direction: column;
            gap: 14px;
            transition: transform .18s ease;
        }
        .entry-card:hover { transform: translateY(-4px); }

        .entry-card.pelanggan {
            background: var(--alabaster-hay);
            color: var(--tilled-earth);
        }
        .entry-card.pelanggan .entry-tag { color: var(--forest-fern); }

        .entry-card.admin {
            background: #0C2116;
            border: 1px solid rgba(248,237,217,.12);
            color: var(--alabaster-hay);
        }
        .entry-card.admin .entry-tag { color: var(--wheat-sunrise); }

        .entry-tag {
            font-family: var(--font-display);
            font-size: 13px;
            letter-spacing: .1em;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .entry-title {
            font-family: var(--font-display);
            font-size: 30px;
            letter-spacing: .01em;
        }

        /* FIX: scoped to ".entry-card .entry-desc" (two classes) so it always
           beats ".hero p" (one class + one tag) regardless of source order. */
        .entry-card .entry-desc {
            font-size: 14.5px;
            line-height: 1.55;
            opacity: .8;
            margin: 0;
            color: inherit;
        }

        .entry-card .btn { align-self: flex-start; margin-top: 6px; }
        .entry-card.pelanggan .btn { background: var(--tilled-earth); color: var(--alabaster-hay); box-shadow: none; }
        .entry-card.admin .btn { background: var(--wheat-sunrise); color: var(--tilled-earth); }

        .lock-icon { width: 14px; height: 14px; }

        /* ===== PAPAN JADWAL (split-flap scoreboard) ===== */
        .papan-section { padding: 0 0 clamp(56px, 8vw, 80px); }

        .papan-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 18px;
            flex-wrap: wrap;
            gap: 10px;
        }
        .papan-head h2 {
            font-family: var(--font-display);
            font-weight: 400;
            font-size: 25px;
            letter-spacing: .005em;
            margin: 4px 0 0;
        }
        .papan-live {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 12.5px;
            color: rgba(248, 237, 217, .55);
        }
        .papan-live .pulse {
            width: 7px; height: 7px; border-radius: 50%;
            background: var(--forest-fern);
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%   { box-shadow: 0 0 0 0 rgba(50, 112, 57, .55); }
            70%  { box-shadow: 0 0 0 8px rgba(50, 112, 57, 0); }
            100% { box-shadow: 0 0 0 0 rgba(50, 112, 57, 0); }
        }

        .board {
            background: #0B1B12;
            border: 1px solid rgba(248, 237, 217, .08);
            border-radius: var(--radius-lg);
            padding: clamp(14px, 2vw, 20px);
            box-shadow: inset 0 0 50px rgba(0, 0, 0, .35);
        }

        .board-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(158px, 1fr));
            gap: 10px;
        }

        .slot-tile {
            position: relative;
            background: #132A1C;
            border-radius: 10px;
            padding: 16px 15px;
            overflow: hidden;
        }
        .slot-tile::after {
            content: "";
            position: absolute;
            left: 0; right: 0; top: 50%;
            height: 1px;
            background: rgba(0, 0, 0, .45);
        }

        .slot-jenis {
            font-size: 11px;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: rgba(248, 237, 217, .45);
            margin-bottom: 5px;
        }
        .slot-nama {
            font-family: var(--font-display);
            font-weight: 400;
            font-size: 20px;
            letter-spacing: .005em;
            margin-bottom: 14px;
        }

        .slot-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 600;
            padding: 5px 10px 5px 8px;
            border-radius: 999px;
        }
        .dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }

        .slot-status.tersedia { color: var(--forest-fern); background: rgba(50, 112, 57, .16); }
        .slot-status.terisi   { color: var(--cherry-grove); background: rgba(221, 92, 54, .16); }
        .slot-status.nonaktif { color: rgba(248, 237, 217, .45); background: rgba(248, 237, 217, .06); }

        .dot.tersedia { background: var(--forest-fern); }
        .dot.terisi   { background: var(--cherry-grove); }
        .dot.nonaktif { background: rgba(248, 237, 217, .4); }

        .board-empty {
            grid-column: 1 / -1;
            text-align: center;
            padding: 24px 0;
            color: rgba(248, 237, 217, .45);
            font-size: 14px;
        }

        footer {
            border-top: 1px solid rgba(248, 237, 217, .08);
            padding: 22px 0 32px;
            font-size: 13px;
            color: rgba(248, 237, 217, .45);
        }
    </style>
</head>
<body>

    <div class="wrap">

        <section class="hero">
            <div class="hero-top">
                <div class="logo">Sportly<span>.</span>Center</div>
            </div>

            <p class="eyebrow">Futsal &amp; Badminton</p>
            <h1>Lapangan siap,<br>tinggal <span class="accent">booking</span>.</h1>
            <p class="hero-lede">Cek jadwal lapangan secara langsung, pilih jam kosong, dan bayar DP tanpa perlu ribet.</p>

            <div class="entries">
                <a href="{{ route('pelanggan.index') }}" class="entry-card pelanggan">
                    <span class="entry-tag">Untuk Pelanggan</span>
                    <span class="entry-title">Booking Sekarang</span>
                    <p class="entry-desc">Langsung pilih lapangan dan jam main. Tanpa login, tanpa daftar akun.</p>
                    <span class="btn">Lihat Jadwal &amp; Booking</span>
                </a>

                <a href="{{ route('admin.login') }}" class="entry-card admin">
                    <span class="entry-tag">
                        <svg class="lock-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="4" y="10.5" width="16" height="10" rx="2"></rect>
                            <path d="M7.5 10.5V7a4.5 4.5 0 0 1 9 0v3.5"></path>
                        </svg>
                        Area Terbatas
                    </span>
                    <span class="entry-title">Login Admin</span>
                    <p class="entry-desc">Kelola lapangan, reservasi, dan pembayaran dari satu dashboard.</p>
                    <span class="btn">Login</span>
                </a>
            </div>
        </section>

    <section class="papan-section">
        <div class="wrap">
            <div class="papan-head">
                <div>
                    <p class="eyebrow">Papan Informasi</p>
                    <h2>Status lapangan Sekarang</h2>
                </div>
                <span class="papan-live"><span class="pulse"></span> Update langsung</span>
            </div>

            <div class="board">
                <div class="board-grid">
                    @forelse ($lapangans as $lapangan)
                        <div class="slot-tile">
                            <div class="slot-jenis">{{ $lapangan->jenis }}</div>
                            <div class="slot-nama">{{ $lapangan->nama_lapangan }}</div>
                            <div class="slot-status {{ $lapangan->status_papan }}">
                                <span class="dot {{ $lapangan->status_papan }}"></span>
                                @if ($lapangan->status_papan === 'tersedia')
                                    Tersedia
                                @elseif ($lapangan->status_papan === 'terisi')
                                    Sedang dipakai
                                @else
                                    Nonaktif
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="board-empty">Belum ada data lapangan.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

        <footer>
            &copy; {{ now()->year }} Sportly Center. Semua hak dilindungi.
        </footer>

    </div>

     @include('pelanggan.wa-admin')

</body>
</html>