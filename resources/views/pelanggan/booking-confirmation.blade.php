<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Berhasil — Sportly Center</title>
    @include('partials.theme')
    <style>
        html,
        body {
            background: var(--alabaster-hay);
            color: var(--tilled-earth);
        }

        .wrap {
            max-width: 560px;
            margin: 0 auto;
            padding: 40px 24px 60px;
        }

        .check {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: var(--forest-fern);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
        }

        .check svg {
            width: 28px;
            height: 28px;
            color: var(--alabaster-hay);
        }

        .headline {
            text-align: center;
        }

        .headline .eyebrow {
            color: var(--forest-fern);
        }

        .headline h1 {
            font-family: var(--font-display);
            font-weight: 400;
            font-size: clamp(26px, 4vw, 34px);
            margin: 6px 0 0;
        }

        .headline p {
            font-size: 14px;
            color: rgba(19, 48, 32, .6);
            margin: 10px 0 0;
        }

        .kode-box {
            margin: 26px 0;
            padding: 22px;
            border-radius: var(--radius-lg);
            background: var(--tilled-earth);
            color: var(--alabaster-hay);
            text-align: center;
        }

        .kode-box .label {
            font-size: 11px;
            letter-spacing: .1em;
            text-transform: uppercase;
            opacity: .6;
        }

        .kode-box .kode {
            font-family: var(--font-display);
            font-size: clamp(26px, 5vw, 34px);
            letter-spacing: .04em;
            color: var(--wheat-sunrise);
            margin-top: 4px;
        }

        .detail-card {
            background: #FFFDF7;
            border: 1px solid rgba(19, 48, 32, .1);
            border-radius: var(--radius-lg);
            padding: 20px 22px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid rgba(19, 48, 32, .08);
            font-size: 14px;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-row .k {
            color: rgba(19, 48, 32, .55);
        }

        .detail-row .v {
            font-weight: 600;
            text-align: right;
        }

        .pembayaran-note {
            margin-top: 16px;
            padding: 14px 16px;
            border-radius: 12px;
            background: rgba(240, 190, 73, .18);
            font-size: 13px;
            line-height: 1.5;
        }

        .actions {
            margin-top: 24px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .actions .btn {
            width: 100%;
        }
    </style>
</head>

<body>

    <div class="wrap">

        <div class="check">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M20 6 9 17l-5-5"></path>
            </svg>
        </div>

        <div class="headline">
            <p class="eyebrow">Booking Diterima</p>
            <h1>Reservasi kamu berhasil dibuat.</h1>
            <p>Simpan kode reservasi ini — dipakai buat cek status booking kamu nanti.</p>
        </div>

        <div class="kode-box">
            <div class="label">Kode Reservasi</div>
            <div class="kode">{{ $reservasi->kode_reservasi }}</div>
        </div>

        <div class="detail-card">
            <div class="detail-row">
                <span class="k">Lapangan</span>
                <span class="v">{{ $reservasi->lapangan->nama_lapangan }}
                    ({{ $reservasi->lapangan->jenis }})</span>
            </div>
            <div class="detail-row">
                <span class="k">Tanggal</span>
                <span class="v">{{ $reservasi->tanggal->translatedFormat('d F Y') }}</span>
            </div>
            <div class="detail-row">
                <span class="k">Jam</span>
                <span
                    class="v">{{ substr($reservasi->jam_mulai, 0, 5) }}–{{ substr($reservasi->jam_selesai, 0, 5) }}</span>
            </div>
            <div class="detail-row">
                <span class="k">Atas Nama</span>
                <span class="v">{{ $reservasi->pelanggan->nama }}</span>
            </div>
            <div class="detail-row">
                <span class="k">Total Harga</span>
                <span class="v">Rp{{ number_format($reservasi->total_harga, 0, ',', '.') }}</span>
            </div>
            <div class="detail-row">
                <span class="k">{{ $reservasi->pembayaran->jenis_pembayaran }} yang Dibayar</span>
                <span class="v">Rp{{ number_format($reservasi->pembayaran->nominal, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="pembayaran-note" id="pembayaran-status-box">
            Status pembayaran kamu saat ini: <strong id="status-teks">{{ $reservasi->pembayaran->status }}</strong>.
        </div>

        <div class="actions">
            @if ($reservasi->pembayaran->status === 'Pending' && $reservasi->pembayaran->snap_token)
                <button type="button" id="btn-bayar" class="btn btn-primary">Bayar Sekarang</button>
            @endif
            <a href="{{ route('pelanggan.index') }}" class="btn btn-ghost"
                style="border-color:rgba(19,48,32,.25); color:var(--tilled-earth);">Lihat Jadwal Lain</a>
        </div>
    </div>

    <script src="https://app.{{ $midtransIsProduction ? '' : 'sandbox.' }}midtrans.com/snap/snap.js"
        data-client-key="{{ $midtransClientKey }}"></script>
    <script>
        var btnBayar = document.getElementById('btn-bayar');
        if (btnBayar) {
            btnBayar.addEventListener('click', function() {
                snap.pay('{{ $reservasi->pembayaran->snap_token }}', {
                    onSuccess: function() {
                        document.getElementById('status-teks').textContent = 'Paid';
                        location.reload();
                    },
                    onPending: function() {
                        document.getElementById('status-teks').textContent = 'Pending';
                        location.reload();
                    },
                    onError: function() {
                        alert('Pembayaran gagal diproses. Silakan coba lagi.');
                    },
                    onClose: function() {
                        // pelanggan nutup popup tanpa nyelesain bayar, biarin aja, gak perlu apa-apa
                    }
                });
            });
        }
    </script>

</body>

</html>

</div>

</body>

</html>
