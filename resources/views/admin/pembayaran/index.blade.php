@extends('admin.layout')

@section('eyebrow', 'Pembayaran')
@section('title', 'Semua Pembayaran')

@section('page-actions')
    <div style="display:flex; gap:8px;">
        <a href="{{ route('admin.pembayaran.export-pdf', request()->query()) }}" class="btn-ghost btn">Export PDF</a>
        <a href="{{ route('admin.pembayaran.export-excel', request()->query()) }}" class="btn-primary btn">Export Excel</a>
    </div>
@endsection

@section('content')

    <form method="GET" class="filter-bar">
        <input type="text" name="search" value="{{ request('search') }}"
            placeholder="Cari order ID / kode reservasi / nama pelanggan">
        <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}" title="Dari tanggal">
        <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}" title="Sampai tanggal">
        <select name="status">
            <option value="">Semua Status</option>
            @foreach (['Pending', 'Paid', 'Failed', 'Expired'] as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
            @endforeach
        </select>
        <select name="jenis_pembayaran">
            <option value="">Semua Jenis</option>
            @foreach (['DP', 'Lunas'] as $jenis)
                <option value="{{ $jenis }}" @selected(request('jenis_pembayaran') === $jenis)>{{ $jenis }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-ghost btn">Filter</button>
        @if (request()->anyFilled(['search', 'status', 'jenis_pembayaran', 'tanggal_dari', 'tanggal_sampai']))
            <a href="{{ route('admin.pembayaran.index') }}" class="btn-ghost btn">Reset</a>
        @endif
    </form>

    <div class="card">
        <div class="table-scroll">
            <table class="data-table">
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
                        <th>Pembayaran</th>
                        <th>Dibayar Pada</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pembayarans as $p)
                        <tr>
                            <td>{{ $p->order_id ?? '-' }}</td>
                            <td>{{ $p->reservasi->kode_reservasi ?? '-' }}</td>
                            <td>{{ $p->reservasi->pelanggan->nama ?? '-' }}</td>
                            <td>{{ $p->jenis_pembayaran }}</td>
                            <td>{{ $p->reservasi ? 'Rp' . number_format($p->reservasi->total_harga, 0, ',', '.') : '-' }}
                            </td>
                            <td>Rp{{ number_format($p->nominal, 0, ',', '.') }}</td>
                            <td>{{ $p->sisa_pembayaran !== null ? 'Rp' . number_format($p->sisa_pembayaran, 0, ',', '.') : '-' }}
                            </td>
                            <td>
                                <span class="badge"
                                    style="background:{{ $p->status === 'Paid' ? 'rgba(50,112,57,.16)' : 'rgba(221,92,54,.16)' }}; color:{{ $p->status === 'Paid' ? 'var(--forest-fern)' : 'var(--cherry-grove)' }};">
                                    {{ $p->status }}
                                </span>
                            </td>
                            <td>
                                <span class="badge"
                                    style="background:{{ $p->status_pelunasan === 'Lunas' ? 'rgba(50,112,57,.16)' : 'rgba(240,190,73,.16)' }}; color:{{ $p->status_pelunasan === 'Lunas' ? 'var(--forest-fern)' : 'var(--wheat-sunrise)' }};">
                                    {{ $p->status_pelunasan }}
                                </span>
                            </td>
                            <td>{{ optional($p->paid_at)->format('d M Y H:i') ?? '-' }}</td>
                            <td style="text-align:right;">
                                 @if ($p->status === 'Paid')
                                    <button type="button" class="btn-ghost btn"
                                        style="padding:8px 14px; opacity:.35; cursor:not-allowed;" disabled
                                        title="Pembayaran sudah Paid">Detail</button>
                                @else
                                    <a href="{{ route('admin.pembayaran.show', $p) }}" class="btn-ghost btn"
                                        style="padding:8px 14px;">Detail</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" style="text-align:center; opacity:.5;">Tidak ada pembayaran yang cocok dengan
                                filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div style="margin-top:18px;">
        {{ $pembayarans->links() }}
    </div>

@endsection
