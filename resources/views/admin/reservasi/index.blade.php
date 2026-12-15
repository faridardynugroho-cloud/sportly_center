@extends('admin.layout')

@section('eyebrow', 'Reservasi')
@section('title', 'Semua Reservasi')

@section('page-actions')
    <div style="display:flex; gap:8px;">
        <a href="{{ route('admin.reservasi.export-pdf', request()->query()) }}" class="btn-ghost btn">Export PDF</a>
        <a href="{{ route('admin.reservasi.export-excel', request()->query()) }}" class="btn-primary btn">Export Excel</a>
    </div>
@endsection

@section('content')

    <form method="GET" class="filter-bar">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode / nama pelanggan">
        <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}" title="Dari tanggal">
        <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}" title="Sampai tanggal">
        <select name="lapangan_id">
            <option value="">Semua Lapangan</option>
            @foreach ($lapangans as $lapangan)
                <option value="{{ $lapangan->id }}" @selected(request('lapangan_id') == $lapangan->id)>{{ $lapangan->nama_lapangan }}</option>
            @endforeach
        </select>
        <select name="status_bermain">
            <option value="">Semua Status Bermain</option>
            @foreach (['Belum Dimulai', 'Sedang Berlangsung', 'Selesai'] as $status)
                <option value="{{ $status }}" @selected(request('status_bermain') === $status)>{{ $status }}</option>
            @endforeach
        </select>
        <select name="status_pembayaran">
            <option value="">Semua Status Pembayaran</option>
            @foreach (['Pending', 'Paid', 'Failed', 'Expired'] as $status)
                <option value="{{ $status }}" @selected(request('status_pembayaran') === $status)>{{ $status }}</option>
            @endforeach
        </select>
        <select name="status_kehadiran">
            <option value="">Semua Status Kehadiran</option>
            @foreach (['Belum Hadir', 'Hadir', 'Tidak Hadir'] as $status)
                <option value="{{ $status }}" @selected(request('status_kehadiran') === $status)>{{ $status }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-ghost btn">Filter</button>
        @if (request()->anyFilled([
                'search',
                'tanggal_dari',
                'tanggal_sampai',
                'lapangan_id',
                'status_bermain',
                'status_pembayaran',
                'status_kehadiran',
            ]))
            <a href="{{ route('admin.reservasi.index') }}" class="btn-ghost btn">Reset</a>
        @endif
    </form>

    <div class="card">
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
                        <th>Bermain</th>
                        <th>Pembayaran</th>
                        <th>Kehadiran</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reservasis as $r)
                        @php
                            $variantBermain = match ($r->status_bermain) {
                                'Sedang Berlangsung' => 'hijau',
                                'Selesai' => 'netral',
                                default => 'kuning',
                            };
                            $statusBayar = $r->pembayaran->status ?? null;
                            $variantBayar = match ($statusBayar) {
                                'Paid' => 'hijau',
                                'Pending' => 'kuning',
                                'Failed', 'Expired' => 'merah',
                                default => 'netral',
                            };
                            $variantHadir = match ($r->status_kehadiran) {
                                'Hadir' => 'hijau',
                                'Tidak Hadir' => 'merah',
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
                            <td>@include('admin.badge', [
                                'value' => $r->status_bermain,
                                'variant' => $variantBermain,
                            ])</td>
                            <td>@include('admin.badge', [
                                'value' => $statusBayar ?? '-',
                                'variant' => $variantBayar,
                            ])</td>
                            <td>@include('admin.badge', [
                                'value' => $r->status_kehadiran,
                                'variant' => $variantHadir,
                            ])</td>
                            <td style="text-align:right;">
                                @if ($statusBayar === 'Expired')
                                    <button type="button" class="btn-ghost btn"
                                        style="padding:8px 14px; opacity:.35; cursor:not-allowed;" disabled
                                        title="Pembayaran expired">Detail</button>
                                @else
                                    <a href="{{ route('admin.reservasi.show', $r) }}" class="btn-ghost btn"
                                        style="padding:8px 14px;">Detail</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="text-align:center; opacity:.5;">Tidak ada reservasi yang cocok dengan
                                filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div style="margin-top:18px;">
        {{ $reservasis->links() }}
    </div>

    @include('admin.partials.new-tag')
    @if (session('tampilkan_struk'))
        <script>
            // Buka tab baru berisi struk begitu status kehadiran baru saja
            // ditandai "Hadir" — admin tinggal klik "Cetak" di tab itu.
            window.open("{{ route('admin.reservasi.struk', session('tampilkan_struk')) }}", '_blank');
        </script>
    @endif
    @include('admin.partials.toast')
@endsection
