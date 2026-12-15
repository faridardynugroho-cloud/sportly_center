<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Pembayaran — {{ $reservasi->kode_reservasi }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Courier New', monospace;
            max-width: 380px;
            margin: 24px auto;
            padding: 0 16px;
            color: #133020;
            font-size: 13px;
        }
        .center { text-align: center; }
        .judul { font-size: 16px; font-weight: 700; letter-spacing: .04em; }
        .sub { font-size: 11px; opacity: .6; margin-top: 2px; }
        .garis { border-top: 1px dashed #133020; margin: 14px 0; }
        .baris { display: flex; justify-content: space-between; gap: 10px; padding: 3px 0; }
        .baris .k { opacity: .65; }
        .baris .v { font-weight: 700; text-align: right; }
        .lunas-tag {
            text-align: center;
            font-weight: 700;
            letter-spacing: .08em;
            padding: 8px;
            border: 1.5px dashed #327039;
            color: #327039;
            margin: 14px 0;
        }
        .footer-note { text-align: center; font-size: 11px; opacity: .55; margin-top: 16px; }
        .btn-cetak {
            display: block;
            width: 100%;
            margin-top: 20px;
            padding: 12px;
            background: #133020;
            color: #F8EDD9;
            border: none;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }
        @media print {
            .btn-cetak { display: none; }
            body { margin: 0; }
        }
    </style>
</head>
<body>

    <div class="center">
        <div class="judul">SPORTLY CENTER</div>
        <div class="sub">Bukti Pembayaran Reservasi</div>
    </div>

    <div class="garis"></div>

    <div class="baris"><span class="k">Kode Reservasi</span><span class="v">{{ $reservasi->kode_reservasi }}</span></div>
    <div class="baris"><span class="k">Nama</span><span class="v">{{ $reservasi->pelanggan->nama ?? '-' }}</span></div>
    <div class="baris"><span class="k">Lapangan</span><span class="v">{{ $reservasi->lapangan->nama_lapangan ?? '-' }}</span></div>
    <div class="baris"><span class="k">Tanggal</span><span class="v">{{ $reservasi->tanggal->format('d M Y') }}</span></div>
    <div class="baris"><span class="k">Jam</span><span class="v">{{ substr($reservasi->jam_mulai, 0, 5) }}–{{ substr($reservasi->jam_selesai, 0, 5) }}</span></div>

    <div class="garis"></div>

    <div class="baris"><span class="k">Total Harga</span><span class="v">Rp{{ number_format($reservasi->total_harga, 0, ',', '.') }}</span></div>
    <div class="baris"><span class="k">Jenis Pembayaran</span><span class="v">{{ $reservasi->pembayaran->jenis_pembayaran }}</span></div>
    <div class="baris"><span class="k">Nominal Dibayar</span><span class="v">Rp{{ number_format($reservasi->pembayaran->nominal, 0, ',', '.') }}</span></div>

    <div class="lunas-tag">LUNAS</div>

    <div class="garis"></div>

    <div class="baris"><span class="k">Disetujui Oleh</span><span class="v">{{ $reservasi->approvedBy->name ?? '-' }}</span></div>
    <div class="baris"><span class="k">Waktu Approve</span><span class="v">{{ $reservasi->approved_at?->format('d M Y, H:i') ?? '-' }}</span></div>

    <div class="footer-note">Terima kasih sudah bermain di Sportly Center!</div>

    <button class="btn-cetak" onclick="window.print()">Cetak Bukti Pembayaran</button>

</body>
</html>