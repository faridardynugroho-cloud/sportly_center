@extends('admin.layout')

@section('eyebrow', 'Pelanggan')
@section('title', $pelanggan->nama)

@section('page-actions')
    <a href="{{ route('admin.pelanggan.index') }}" class="btn-ghost btn">← Kembali</a>
@endsection

@section('content')

    <div class="card" style="margin-bottom:18px;">
        <p class="eyebrow" style="margin-bottom:14px;">Detail Pelanggan</p>
        <table class="data-table">
            <tr>
                <td style="opacity:.55;">Nama</td>
                <td>{{ $pelanggan->nama }}</td>
            </tr>
            <tr>
                <td style="opacity:.55;">No. WhatsApp</td>
                <td>{{ $pelanggan->no_whatsapp }}</td>
            </tr>
            <tr>
                <td style="opacity:.55;">Email</td>
                <td>{{ $pelanggan->email ?? '-' }}</td>
            </tr>
        </table>
        <a href="{{ $pelanggan->whatsapp_url }}" target="_blank" rel="noopener" class="btn-primary btn" +
            style="margin-top:16px;">Hubungi via WhatsApp</a>
    </div>

    <div class="card">
        <p class="eyebrow" style="margin-bottom:14px;">Riwayat Reservasi</p>
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Lapangan</th>
                        <th>Tanggal / Jam</th>
                        <th>Total</th>
                        <th>Pembayaran</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pelanggan->reservasi as $r)
                        <tr>
                            <td>{{ $r->kode_reservasi }}</td>
                            <td>{{ $r->lapangan->nama_lapangan ?? '-' }}</td>
                            <td>{{ $r->tanggal->format('d M Y') }},
                                {{ substr($r->jam_mulai, 0, 5) }}–{{ substr($r->jam_selesai, 0, 5) }}</td>
                            <td>Rp{{ number_format($r->total_harga, 0, ',', '.') }}</td>
                            <td>{{ $r->pembayaran->status ?? '-' }}</td>
                            <td style="text-align:right;">
                                <a href="{{ route('admin.reservasi.show', $r) }}" class="btn-ghost btn"
                                    style="padding:8px 14px;">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; opacity:.5;">Belum ada reservasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
