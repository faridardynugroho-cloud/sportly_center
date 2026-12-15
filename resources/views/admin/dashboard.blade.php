@extends('admin.layout')

@section('eyebrow', 'Ringkasan')
@section('title', 'Dashboard')

@section('content')

    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:16px; margin-bottom:24px;">
        <div class="card">
            <p class="eyebrow" style="margin-bottom:8px;">Total Lapangan</p>
            <div style="font-family:var(--font-display); font-size:34px;">{{ $totalLapangan }}</div>
        </div>
        <div class="card">
            <p class="eyebrow" style="margin-bottom:8px;">Reservasi Hari Ini</p>
            <div style="font-family:var(--font-display); font-size:34px;">{{ $reservasiHariIni }}</div>
        </div>
        <div class="card">
            <p class="eyebrow" style="margin-bottom:8px;">Reservasi Bulan Ini</p>
            <div style="font-family:var(--font-display); font-size:34px;">{{ $reservasiBulanIni }}</div>
        </div>
        <div class="card">
            <p class="eyebrow" style="margin-bottom:8px;">Total Pembayaran (Paid)</p>
            <div style="font-family:var(--font-display); font-size:26px;">
                Rp{{ number_format($totalPembayaran, 0, ',', '.') }}
            </div>
        </div>
    </div>

    <div class="card" style="margin-bottom:24px;">
        <p class="eyebrow" style="margin-bottom:14px;">Reservasi Hari Ini</p>
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Lapangan</th>
                        <th>Tanggal / Jam</th>
                        <th>Total</th>
                        <th>Sisa Pembayaran</th>
                        <th>Bermain</th>
                        <th>Kehadiran</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reservasiHariIniList as $r)
                        @php
                            $variantBermain = match ($r->status_bermain) {
                                'Sedang Berlangsung' => 'hijau',
                                'Selesai' => 'netral',
                                default => 'kuning',
                            };
                            $variantHadir = match ($r->status_kehadiran) {
                                'Hadir' => 'hijau',
                                'Tidak Hadir' => 'merah',
                                default => 'netral',
                            };
                        @endphp
                        <tr>
                            <td>{{ $r->kode_reservasi }}</td>
                            <td>{{ $r->pelanggan->nama ?? '-' }}</td>
                            <td>{{ $r->lapangan->nama_lapangan ?? '-' }}</td>
                            <td>{{ $r->tanggal->format('d M Y') }},
                                {{ substr($r->jam_mulai, 0, 5) }}–{{ substr($r->jam_selesai, 0, 5) }}</td>
                            <td>Rp{{ number_format($r->total_harga, 0, ',', '.') }}</td>
                            <td>
                                {{ $r->pembayaran && $r->pembayaran->sisa_pembayaran !== null ? 'Rp' . number_format($r->pembayaran->sisa_pembayaran, 0, ',', '.') : '-' }}
                            </td>
                            <td>@include('admin.badge', [
                                'value' => $r->status_bermain,
                                'variant' => $variantBermain,
                            ])</td>
                            <td>@include('admin.badge', [
                                'value' => $r->status_kehadiran,
                                'variant' => $variantHadir,
                            ])</td>
                            <td style="text-align:right;">
                                <a href="{{ route('admin.reservasi.show', $r) }}" class="btn-ghost btn"
                                    style="padding:8px 14px;">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="text-align:center; opacity:.5;">Belum ada reservasi hari ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="margin-top:14px;">
            {{ $reservasiHariIniList->links() }}
        </div>
    </div>

    <div class="card">
        <p class="eyebrow" style="margin-bottom:14px;">Reservasi Terbaru</p>
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th></th>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Lapangan</th>
                        <th>Tanggal / Jam</th>
                        <th>Total</th>
                        <th>Jenis Pembayaran</th>
                        <th>Nominal Dibayar</th>
                        <th>Pembayaran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reservasiTerbaru as $r)
                        @php
                            $statusBayar = $r->pembayaran->status ?? null;
                            $variantBayar = match ($statusBayar) {
                                'Paid' => 'hijau',
                                'Pending' => 'kuning',
                                'Failed', 'Expired' => 'merah',
                                default => 'netral',
                            };
                        @endphp
                        <tr>
                            <td>
                                @if ($r->created_at && $r->created_at->gt(now()->subMinutes(15)))
                                    <span class="new-tag" data-created="{{ $r->created_at->toIso8601String() }}">NEW</span>
                                @endif
                            </td>
                            <td>{{ $r->kode_reservasi }}</td>
                            <td>{{ $r->pelanggan->nama ?? '-' }}</td>
                            <td>{{ $r->lapangan->nama_lapangan ?? '-' }}</td>
                            <td>{{ $r->tanggal->format('d M Y') }},
                                {{ substr($r->jam_mulai, 0, 5) }}–{{ substr($r->jam_selesai, 0, 5) }}</td>
                            <td>Rp{{ number_format($r->total_harga, 0, ',', '.') }}</td>
                            <td>{{ $r->pembayaran->jenis_pembayaran ?? '-' }}</td>
                            <td>{{ $r->pembayaran ? 'Rp' . number_format($r->pembayaran->nominal, 0, ',', '.') : '-' }}
                            </td>
                            <td>@include('admin.badge', [
                                'value' => $statusBayar ?? '-',
                                'variant' => $variantBayar,
                            ])</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="text-align:center; opacity:.5;">Belum ada reservasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="margin-top:14px;">
            {{ $reservasiTerbaru->links() }}
        </div>
    </div>

    @include('admin.partials.new-tag')
@endsection
