<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Lapangan — Sportly Center</title>
    @include('partials.theme')
    <style>
        html,
        body {
            background: var(--alabaster-hay);
            color: var(--tilled-earth);
        }

        .wrap {
            max-width: 720px;
            margin: 0 auto;
            padding: 0 24px;
            position: relative;
        }

        .glow {
            position: absolute;
            top: -40px;
            left: -140px;
            width: 340px;
            height: 340px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(50, 112, 57, .1), transparent 70%);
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
            padding: 22px 0 8px;
            position: relative;
            z-index: 1;
        }

        .page-head .eyebrow {
            color: var(--cherry-grove);
        }

        .page-head h1 {
            font-family: var(--font-display);
            font-weight: 400;
            font-size: clamp(28px, 4vw, 38px);
            margin: 6px 0 0;
        }

        .step {
            background: #FFFDF7;
            border: 1px solid rgba(19, 48, 32, .08);
            border-radius: var(--radius-lg);
            padding: 24px 26px;
            margin: 20px 0;
            box-shadow: 0 2px 4px rgba(19, 48, 32, .03), 0 14px 30px rgba(19, 48, 32, .05);
            position: relative;
            z-index: 1;
        }

        .step-label {
            display: flex;
            align-items: center;
            gap: 10px;
            font-family: var(--font-display);
            font-size: 16px;
            letter-spacing: .03em;
            margin-bottom: 18px;
        }

        .step-num {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: var(--forest-fern);
            color: var(--alabaster-hay);
            font-size: 12.5px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-family: var(--font-body);
            font-weight: 700;
            box-shadow: 0 3px 8px rgba(50, 112, 57, .35);
        }

        .step-num.done {
            background: var(--tilled-earth);
        }

        .field-row {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .field {
            flex: 1;
            min-width: 180px;
        }

        .field label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            margin-bottom: 6px;
            color: rgba(19, 48, 32, .7);
        }

        .field input[type="text"],
        .field input[type="date"],
        .field input[type="email"],
        .field input[type="tel"],
        .field select {
            width: 100%;
            font-family: var(--font-body);
            font-size: 14.5px;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1.5px solid rgba(19, 48, 32, .16);
            background: #fff;
            color: var(--tilled-earth);
            transition: border-color .12s ease;
        }

        .field input:hover,
        .field select:hover {
            border-color: rgba(19, 48, 32, .3);
        }

        .field input:focus-visible,
        .field select:focus-visible {
            outline: 3px solid var(--wheat-sunrise);
            outline-offset: 2px;
        }

        .field-error {
            margin: 6px 0 0;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--cherry-grove);
        }

        .harga-info {
            margin-top: 12px;
            font-size: 13px;
            color: rgba(19, 48, 32, .55);
        }

        /* ===== SLOT JAM MULAI (grid link) ===== */
        .slot-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(90px, 1fr));
            gap: 8px;
        }

        .slot-pill {
            display: block;
            text-align: center;
            font-size: 13px;
            font-weight: 700;
            padding: 11px 6px;
            border-radius: 9px;
            border: 1.5px solid rgba(19, 48, 32, .14);
            background: #fff;
            transition: transform .1s ease, box-shadow .1s ease, background .1s ease;
        }

        a.slot-pill:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(19, 48, 32, .1);
            border-color: var(--forest-fern);
        }

        .slot-pill--dipilih {
            background: var(--forest-fern) !important;
            border-color: var(--forest-fern) !important;
            color: var(--alabaster-hay) !important;
            box-shadow: 0 6px 16px rgba(50, 112, 57, .35);
        }

        .slot-pill--mati {
            background: rgba(19, 48, 32, .04);
            color: rgba(19, 48, 32, .3);
            text-decoration: line-through;
            cursor: not-allowed;
        }

        .terpilih-info {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 16px;
            padding: 12px 14px;
            border-radius: 10px;
            background: rgba(50, 112, 57, .08);
            font-size: 13.5px;
            font-weight: 600;
        }

        .terpilih-info svg {
            width: 16px;
            height: 16px;
            color: var(--forest-fern);
            flex-shrink: 0;
        }

        .bayar-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .bayar-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .bayar-option label {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 15px 16px;
            border-radius: 12px;
            border: 1.5px solid rgba(19, 48, 32, .14);
            background: #fff;
            cursor: pointer;
            transition: border-color .12s ease, background .12s ease;
        }

        .bayar-option label svg {
            width: 18px;
            height: 18px;
            color: var(--forest-fern);
            flex-shrink: 0;
            margin-top: 1px;
        }

        .bayar-option input:checked+label {
            border-color: var(--forest-fern);
            background: rgba(50, 112, 57, .07);
        }

        .bayar-option .judul {
            font-weight: 700;
            font-size: 14.5px;
        }

        .bayar-option .ket {
            font-size: 12.5px;
            color: rgba(19, 48, 32, .55);
            margin-top: 3px;
        }

        .empty-hint {
            text-align: center;
            padding: 26px 10px;
            color: rgba(19, 48, 32, .5);
            font-size: 14px;
        }

        .submit-row {
            padding: 4px 0 50px;
            position: relative;
            z-index: 1;
        }

        .submit-row .btn-primary {
            width: 100%;
            padding: 16px;
            font-size: 15.5px;
            box-shadow: 0 12px 28px rgba(240, 190, 73, .35);
        }
    </style>
</head>

<body>

    <div class="wrap">
        <div class="glow" aria-hidden="true"></div>

        <div class="topbar">
            <div class="logo">Sportly<span>.</span>Center</div>
            <a href="{{ route('pelanggan.index') }}" class="btn btn-ghost">← Kembali</a>
        </div>

        <div class="page-head">
            <p class="eyebrow">Booking Lapangan</p>
            <h1>Isi jadwal & data booking.</h1>
        </div>

        {{-- ===== STEP 1: PILIH LAPANGAN & TANGGAL (GET, reload halaman) ===== --}}
        <form method="GET" action="{{ route('pelanggan.booking.create') }}" class="step">
            <div class="step-label"><span
                    class="step-num {{ $lapanganDipilih && $tanggalDipilih ? 'done' : '' }}">1</span> Pilih Lapangan
                &amp; Tanggal</div>
            <div class="field-row">
                <div class="field">
                    <label for="lapangan_id">Lapangan</label>
                    <select id="lapangan_id" name="lapangan_id" onchange="this.form.submit()">
                        <option value="">— Pilih Lapangan —</option>
                        @foreach ($lapanganList as $lapangan)
                            <option value="{{ $lapangan->id }}" @selected($lapanganDipilih?->id === $lapangan->id)>
                                {{ $lapangan->nama_lapangan }} ({{ $lapangan->jenis }}) —
                                Rp{{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}/jam
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="tanggal">Tanggal</label>
                    <input type="date" id="tanggal" name="tanggal" value="{{ $tanggalRaw }}"
                        min="{{ $minDate }}" max="{{ $maxDate }}" onchange="this.form.submit()">
                </div>
            </div>
            @if ($errorTanggal)
                <p class="field-error">{{ $errorTanggal }}</p>
            @endif
            <noscript><button type="submit" class="btn btn-ghost" style="margin-top:12px;">Tampilkan
                    Slot</button></noscript>
        </form>

        @if ($lapanganDipilih && $tanggalDipilih)
            {{-- ===== STEP 2A: PILIH JAM MULAI (link, reload halaman) ===== --}}
            <div class="step">
                <div class="step-label"><span class="step-num {{ $jamMulaiDipilih ? 'done' : '' }}">2</span> Jam Mulai
                </div>

                @if ($slotList->every(fn($s) => $s['terisi'] || $s['lewat']))
                    <p class="empty-hint">Semua slot di tanggal ini sudah penuh atau sudah lewat. Coba tanggal lain.</p>
                @else
                    <div class="slot-grid">
                        @foreach ($slotList as $slot)
                            @php $mati = $slot['terisi'] || $slot['lewat']; @endphp
                            @php
                                $tersorot =
                                    in_array($slot['jam_mulai'], $rentangTerpilih, true) ||
                                    (empty($rentangTerpilih) && $jamMulaiDipilih === $slot['jam_mulai']);
                            @endphp
                            @if ($mati)
                                <span class="slot-pill slot-pill--mati">{{ $slot['jam_mulai'] }}</span>
                            @else
                                <a href="{{ route('pelanggan.booking.create', ['lapangan_id' => $lapanganDipilih->id, 'tanggal' => $tanggalDipilih->toDateString(), 'jam_mulai' => $slot['jam_mulai']]) }}"
                                    class="slot-pill {{ $tersorot ? 'slot-pill--dipilih' : '' }}">{{ $slot['jam_mulai'] }}</a>
                            @endif
                        @endforeach
                    </div>
                @endif
                <p class="harga-info">Rp{{ number_format($lapanganDipilih->harga_per_jam, 0, ',', '.') }} / jam
                    bermain. Klik jam mulai buat lanjut.</p>
            </div>
        @endif

        @if ($jamMulaiDipilih)
            {{-- ===== FORM UTAMA: JAM SELESAI + DATA DIRI + PEMBAYARAN (POST) ===== --}}
            <form method="POST" action="{{ route('pelanggan.booking.store') }}">
                @csrf
                <input type="hidden" name="lapangan_id" value="{{ $lapanganDipilih->id }}">
                <input type="hidden" name="tanggal" value="{{ $tanggalDipilih->toDateString() }}">
                <input type="hidden" name="jam_mulai" value="{{ $jamMulaiDipilih }}">

                <div class="step">
                    <div class="step-label"><span class="step-num">3</span> Sampai Jam Berapa?</div>

                    <div class="terpilih-info">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M12 7v5l3.5 2"></path>
                        </svg>
                        Mulai jam <strong>{{ $jamMulaiDipilih }}</strong> — mau main berapa lama?
                    </div>

                    <div class="field" style="margin-top:16px;">
                        <label for="jam_selesai">Sampai Jam</label>
                        <select id="jam_selesai" name="jam_selesai" required>
                            @foreach ($jamSelesaiOptions as $opsi)
                                <option value="{{ $opsi['jam'] }}" @selected(old('jam_selesai') === $opsi['jam'])>
                                    {{ $opsi['jam'] }} — {{ $opsi['durasi'] }} jam
                                    (Rp{{ number_format($opsi['total'], 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('jam_mulai')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                    @error('jam_selesai')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="step">
                    <div class="step-label"><span class="step-num">4</span> Data Diri</div>
                    <div class="field-row">
                        <div class="field">
                            <label for="nama">Nama</label>
                            <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required>
                            @error('nama')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="field">
                            <label for="no_whatsapp">No. WhatsApp</label>
                            <input type="tel" id="no_whatsapp" name="no_whatsapp" value="{{ old('no_whatsapp') }}"
                                placeholder="08xxxxxxxxxx" required>
                            @error('no_whatsapp')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="field-row" style="margin-top:14px;">
                        <div class="field">
                            <label for="email">Email <span
                                    style="opacity:.5; font-weight:400;">(opsional)</span></label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}">
                            @error('email')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="step">
                    <div class="step-label"><span class="step-num">5</span> Metode Pembayaran</div>
                    <div class="bayar-grid">
                        <div class="bayar-option">
                            <input type="radio" name="jenis_pembayaran" id="bayar-dp" value="DP"
                                @checked(old('jenis_pembayaran', 'DP') === 'DP') required>
                            <label for="bayar-dp">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 1v22"></path>
                                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                                </svg>
                                <div>
                                    <div class="judul">DP 50%</div>
                                    <div class="ket">Bayar setengah dulu, sisanya di tempat.</div>
                                </div>
                            </label>
                        </div>
                        <div class="bayar-option">
                            <input type="radio" name="jenis_pembayaran" id="bayar-lunas" value="Lunas"
                                @checked(old('jenis_pembayaran') === 'Lunas')>
                            <label for="bayar-lunas">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                                    <path d="M2 10h20"></path>
                                </svg>
                                <div>
                                    <div class="judul">Lunas</div>
                                    <div class="ket">Bayar penuh di awal.</div>
                                </div>
                            </label>
                        </div>
                    </div>
                    @error('jenis_pembayaran')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="submit-row">
                    <button type="submit" class="btn btn-primary">Konfirmasi Booking</button>
                </div>
            </form>
        @endif

    </div>
    @include('pelanggan.wa-admin')

</body>

</html>
