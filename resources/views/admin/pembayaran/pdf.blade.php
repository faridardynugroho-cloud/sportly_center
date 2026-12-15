<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; color: #133020; font-size: 11px; }
        h1 { font-size: 16px; margin-bottom: 2px; }
        h2 { font-size: 13px; margin-top: 22px; margin-bottom: 6px; }
        .meta { color: #555; margin-bottom: 14px; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        th { background: #F8EDD9; }
        .rekap-table { width: 45%; }
        .rekap-table td:last-child { text-align: right; }
    </style>
</head>
<body>
    <h1>Laporan Pembayaran — Sportly Center</h1>
    <p class="meta">
        Dicetak {{ now()->format('d M Y H:i') }}
        @if (!empty($filters['tanggal_dari']) || !empty($filters['tanggal_sampai']))
            &middot; Tanggal: {{ $filters['tanggal_dari'] ?? '...' }} s/d {{ $filters['tanggal_sampai'] ?? '...' }}
        @endif
        @if (!empty($filters['status'])) &middot; Status: {{ $filters['status'] }} @endif
        @if (!empty($filters['jenis_pembayaran'])) &middot; Jenis: {{ $filters['jenis_pembayaran'] }} @endif
        &middot; Total baris: {{ $pembayarans->count() }}
    </p>

    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Kode Reservasi</th>
                <th>Pelanggan</th>
                <th>Jenis</th>
                <th>Total Harga</th>
                <th>Nominal Dibayar</th>
                <th>Sisa Pembayaran</th>
                <th>Status</th>
                <th>Pelunasan</th>
                <th>Dibayar Pada</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pembayarans as $p)
                <tr>
                    <td>{{ $p->order_id ?? '-' }}</td>
                    <td>{{ $p->reservasi->kode_reservasi ?? '-' }}</td>
                    <td>{{ $p->reservasi->pelanggan->nama ?? '-' }}</td>
                    <td>{{ $p->jenis_pembayaran }}</td>
                    <td>{{ $p->reservasi ? 'Rp' . number_format($p->reservasi->total_harga, 0, ',', '.') : '-' }}</td>
                    <td>Rp{{ number_format($p->nominal, 0, ',', '.') }}</td>
                    <td>{{ $p->sisa_pembayaran !== null ? 'Rp' . number_format($p->sisa_pembayaran, 0, ',', '.') : '-' }}</td>
                    <td>{{ $p->status }}</td>
                    <td>{{ $p->status_pelunasan }}</td>
                    <td>{{ optional($p->paid_at)->format('d-m-Y H:i') ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="10" style="text-align:center;">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>Rekap Transaksi</h2>
    <table class="rekap-table">
        <tbody>
            <tr><td>Total Transaksi</td><td>{{ $rekap['total_transaksi'] }}</td></tr>
            <tr><td>Total Paid</td><td>{{ $rekap['total_paid'] }}</td></tr>
            <tr><td>Total Expired</td><td>{{ $rekap['total_expired'] }}</td></tr>
            <tr><td>Total Failed</td><td>{{ $rekap['total_failed'] }}</td></tr>
            <tr><td>Total Pendapatan</td><td>Rp{{ number_format($rekap['total_pendapatan'], 0, ',', '.') }}</td></tr>
        </tbody>
    </table>
</body>
</html>