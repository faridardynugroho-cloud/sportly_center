<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: sans-serif;
            color: #133020;
            font-size: 11px;
        }

        h1 {
            font-size: 16px;
            margin-bottom: 2px;
        }

        .meta {
            color: #555;
            margin-bottom: 14px;
            font-size: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 6px 8px;
            text-align: left;
        }

        th {
            background: #F8EDD9;
        }
    </style>
</head>

<body>
    <h1>Laporan Reservasi — Sportly Center</h1>
    <p class="meta">
        Dicetak {{ now()->format('d M Y H:i') }}
        @if (!empty($filters['tanggal_dari']) || !empty($filters['tanggal_sampai']))
            &middot; Tanggal: {{ $filters['tanggal_dari'] ?? '...' }} s/d {{ $filters['tanggal_sampai'] ?? '...' }}
        @endif
        @if (!empty($filters['status_bermain']))
            &middot; Bermain: {{ $filters['status_bermain'] }}
        @endif
        @if (!empty($filters['status_pembayaran']))
            &middot; Pembayaran: {{ $filters['status_pembayaran'] }}
        @endif
        @if (!empty($filters['status_kehadiran']))
            &middot; Kehadiran: {{ $filters['status_kehadiran'] }}
        @endif
        &middot; Total baris: {{ $reservasis->count() }}
    </p>

    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Pelanggan</th>
                <th>Lapangan</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Total</th>
                <th>Bermain</th>
                <th>Pembayaran</th>
                <th>Kehadiran</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($reservasis as $r)
                <tr>
                    <td>{{ $r->kode_reservasi }}</td>
                    <td>{{ $r->pelanggan->nama ?? '-' }}</td>
                    <td>{{ $r->lapangan->nama_lapangan ?? '-' }}</td>
                    <td>{{ $r->tanggal->format('d-m-Y') }}</td>
                    <td>{{ substr($r->jam_mulai, 0, 5) }}–{{ substr($r->jam_selesai, 0, 5) }}</td>
                    <td>Rp{{ number_format($r->total_harga, 0, ',', '.') }}</td>
                    <td>{{ $r->status_bermain }}</td>
                    <td>{{ $r->pembayaran->status ?? '-' }}</td>
                    <td>{{ $r->status_kehadiran }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align:center;">Tidak ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <h2 style="font-size:13px; margin-top:22px; margin-bottom:6px;">Rekap Penggunaan Lapangan</h2>
    <table style="width:60%;">
        <thead>
            <tr>
                <th>Lapangan</th>
                <th>Jenis</th>
                <th>Total Reservasi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rekapLapangan as $rl)
                <tr>
                    <td>{{ $rl['nama_lapangan'] }}</td>
                    <td>{{ $rl['jenis'] }}</td>
                    <td>{{ $rl['total'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
