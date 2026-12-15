@extends('admin.layout')

@section('eyebrow', 'Reservasi')
@section('title', $reservasi->kode_reservasi)

@section('page-actions')
    <a href="{{ route('admin.reservasi.index') }}" class="btn-ghost btn">← Kembali</a>
@endsection

@section('content')

    <div style="display:grid; grid-template-columns: 1.2fr 1fr; gap:18px;">

        <div class="card">
            <p class="eyebrow" style="margin-bottom:14px;">Detail Reservasi</p>
            <table class="data-table">
                <tr>
                    <td style="opacity:.55;">Pelanggan</td>
                    <td>{{ $reservasi->pelanggan->nama ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="opacity:.55;">No. WhatsApp</td>
                    <td>{{ $reservasi->pelanggan->no_whatsapp ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="opacity:.55;">Lapangan</td>
                    <td>{{ $reservasi->lapangan->nama_lapangan ?? '-' }} ({{ $reservasi->lapangan->jenis ?? '-' }})</td>
                </tr>
                <tr>
                    <td style="opacity:.55;">Tanggal</td>
                    <td>{{ $reservasi->tanggal->format('d M Y') }}</td>
                </tr>
                <tr>
                    <td style="opacity:.55;">Jam</td>
                    <td>{{ substr($reservasi->jam_mulai, 0, 5) }} – {{ substr($reservasi->jam_selesai, 0, 5) }}</td>
                </tr>
                <tr>
                    <td style="opacity:.55;">Total Harga</td>
                    <td>Rp{{ number_format($reservasi->total_harga, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td style="opacity:.55;">Status Bermain</td>
                    <td>
                        @include('admin.badge', [
                            'value' => $reservasi->status_bermain,
                            'variant' => match ($reservasi->status_bermain) {
                                'Sedang Berlangsung' => 'hijau',
                                'Selesai' => 'netral',
                                default => 'kuning',
                            },
                        ])
                        <span style="opacity:.4; font-size:11px; margin-left:6px;">(otomatis, dihitung dari waktu
                            server)</span>
                    </td>
                </tr>
                <tr>
                    <td style="opacity:.55;">Status Kehadiran</td>
                    <td>
                        @include('admin.badge', [
                            'value' => $reservasi->status_kehadiran,
                            'variant' => match ($reservasi->status_kehadiran) {
                                'Hadir' => 'hijau',
                                'Tidak Hadir' => 'merah',
                                default => 'netral',
                            },
                        ])
                    </td>
                </tr>
            </table>

            @if ($reservasi->pembayaran)
                <p class="eyebrow" style="margin:22px 0 14px;">Pembayaran Terkait</p>
                <table class="data-table">
                    <tr>
                        <td style="opacity:.55;">Order ID</td>
                        <td>{{ $reservasi->pembayaran->order_id ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="opacity:.55;">Jenis</td>
                        <td>{{ $reservasi->pembayaran->jenis_pembayaran }}</td>
                    </tr>
                    <tr>
                        <td style="opacity:.55;">Nominal</td>
                        <td>Rp{{ number_format($reservasi->pembayaran->nominal, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td style="opacity:.55;">Status</td>
                        <td>
                            @include('admin.badge', [
                                'value' => $reservasi->pembayaran->status,
                                'variant' => match ($reservasi->pembayaran->status) {
                                    'Paid' => 'hijau',
                                    'Pending' => 'kuning',
                                    'Failed', 'Expired' => 'merah',
                                    default => 'netral',
                                },
                            ])
                        </td>
                    </tr>
                    @if ($reservasi->status_kehadiran === 'Hadir')
                        <tr>
                            <td style="opacity:.55;">Disetujui Oleh</td>
                            <td>
                                {{ $reservasi->approvedBy->name ?? '-' }}
                                @if ($reservasi->approved_at)
                                    <span
                                        style="opacity:.4; font-size:11px;">({{ $reservasi->approved_at->format('d M Y, H:i') }})</span>
                                @endif
                            </td>
                        </tr>
                    @endif
                </table>
                @if ($reservasi->pembayaran && $reservasi->pembayaran->status_pelunasan === 'Lunas')
                    <a href="{{ route('admin.reservasi.struk', $reservasi) }}" target="_blank" class="btn-ghost btn"
                        style="margin-top:14px;">
                        🧾 Cetak Bukti Pembayaran
                    </a>
                @endif
            @endif
        </div>

        <div class="card">
            <p class="eyebrow" style="margin-bottom:14px;">Ubah Status</p>
            <form action="{{ route('admin.reservasi.update', $reservasi) }}" method="POST" class="form-cek-perubahan"
                style="display:flex; flex-direction:column; gap:14px;">
                @csrf @method('PUT')

                <label style="font-size:13px; opacity:.6;">
                    Status Kehadiran (check-in manual)
                    <select name="status_kehadiran"
                        style="width:100%; margin-top:6px; background:#0C2116; border:1px solid rgba(248,237,217,.15); color:var(--alabaster-hay); border-radius:8px; padding:10px;">
                        @foreach (['Belum Hadir', 'Hadir', 'Tidak Hadir'] as $status)
                            <option value="{{ $status }}" @selected($reservasi->status_kehadiran === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </label>

                <p style="font-size:12px; opacity:.4; margin:0;">
                    Status Bermain tidak bisa diubah manual — otomatis mengikuti jam_mulai/jam_selesai vs waktu server.
                </p>

                @if ($reservasi->pembayaran)
                    <p style="font-size:12px; opacity:.4; margin:0;">
                        Status pembayaran cuma bisa diubah lewat
                        <a href="{{ route('admin.pembayaran.show', $reservasi->pembayaran) }}"
                            style="color:var(--wheat-sunrise);">halaman detail pembayaran</a>.
                    </p>
                @endif

                <button type="submit" class="btn-primary btn">Simpan Perubahan</button>
            </form>
        </div>
    </div>

    @include('admin.partials.modal-peringatan')
@endsection
