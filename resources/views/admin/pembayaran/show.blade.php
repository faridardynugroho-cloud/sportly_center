@extends('admin.layout')

@section('eyebrow', 'Pembayaran')
@section('title', $pembayaran->order_id ?? 'Detail Pembayaran')

@section('page-actions')
    <a href="{{ route('admin.pembayaran.index') }}" class="btn-ghost btn">← Kembali</a>
@endsection

@section('content')

    <div style="display:grid; grid-template-columns: 1.2fr 1fr; gap:18px;">

        <div class="card">
            <p class="eyebrow" style="margin-bottom:14px;">Detail Pembayaran</p>
            <table class="data-table">
                <tr>
                    <td style="opacity:.55;">Order ID</td>
                    <td>{{ $pembayaran->order_id ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="opacity:.55;">Kode Reservasi</td>
                    <td>{{ $pembayaran->reservasi->kode_reservasi ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="opacity:.55;">Pelanggan</td>
                    <td>{{ $pembayaran->reservasi->pelanggan->nama ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="opacity:.55;">Lapangan</td>
                    <td>{{ $pembayaran->reservasi->lapangan->nama_lapangan ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="opacity:.55;">Jenis Pembayaran</td>
                    <td>{{ $pembayaran->jenis_pembayaran }}</td>
                </tr>
                <tr>
                    <td style="opacity:.55;">Total Harga</td>
                    <td>{{ $pembayaran->reservasi ? 'Rp' . number_format($pembayaran->reservasi->total_harga, 0, ',', '.') : '-' }}
                    </td>
                </tr>
                <tr>
                    <td style="opacity:.55;">Nominal Dibayar</td>
                    <td>Rp{{ number_format($pembayaran->nominal, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td style="opacity:.55;">Sisa Pembayaran</td>
                    <td>{{ $pembayaran->sisa_pembayaran !== null ? 'Rp' . number_format($pembayaran->sisa_pembayaran, 0, ',', '.') : '-' }}
                    </td>
                </tr>
                <tr>
                    <td style="opacity:.55;">Status</td>
                    <td>
                        @include('admin.badge', [
                            'value' => $pembayaran->status,
                            'variant' => match ($pembayaran->status) {
                                'Paid' => 'hijau',
                                'Pending' => 'kuning',
                                'Failed', 'Expired' => 'merah',
                                default => 'netral',
                            },
                        ])
                    </td>
                </tr>
                <tr>
                    <td style="opacity:.55;">Pelunasan</td>
                    <td>
                        @include('admin.badge', [
                            'value' => $pembayaran->status_pelunasan,
                            'variant' => $pembayaran->status_pelunasan === 'Lunas' ? 'hijau' : 'kuning',
                        ])
                    </td>
                </tr>
                <tr>
                    <td style="opacity:.55;">Dibayar Pada</td>
                    <td>{{ optional($pembayaran->paid_at)->format('d M Y H:i') ?? '-' }}</td>
                </tr>
            </table>

            <a href="{{ route('admin.reservasi.show', $pembayaran->reservasi) }}" class="btn-ghost btn"
                style="margin-top:16px;">
                Lihat Reservasi Terkait
            </a>
        </div>

        <div class="card">
            <p class="eyebrow" style="margin-bottom:14px;">Ubah Status</p>
            <form action="{{ route('admin.pembayaran.update', $pembayaran) }}" method="POST"
                style="display:flex; flex-direction:column; gap:14px;">
                @csrf @method('PUT')

                <label style="font-size:13px; opacity:.6;">
                    Status Pembayaran
                    <select name="status"
                        style="width:100%; margin-top:6px; background:#0C2116; border:1px solid rgba(248,237,217,.15); color:var(--alabaster-hay); border-radius:8px; padding:10px;">
                        @foreach (['Pending', 'Paid', 'Failed', 'Expired'] as $status)
                            <option value="{{ $status }}" @selected($pembayaran->status === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </label>

                <button type="submit" class="btn-primary btn">Simpan Status</button>
            </form>

            @if ($pembayaran->jenis_pembayaran === 'DP')
                 <p style="font-size:12px; opacity:.4; margin-top:18px;">
                     Status pelunasan {{ $pembayaran->status_pelunasan === 'Lunas' ? 'sudah' : 'akan' }} otomatis
                     <strong>Lunas</strong> saat Status Kehadiran reservasi ini ditandai <strong>Hadir</strong>
                     di halaman detail reservasi.
                     </p>
                
            @endif
        </div>
    </div>

@endsection
