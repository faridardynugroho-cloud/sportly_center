@extends('admin.layout')

@section('eyebrow', 'Pelanggan')
@section('title', 'Semua Pelanggan')

@section('content')

    <form method="GET" class="filter-bar">
        <input type="text" name="search" value="{{ request('search') }}"
            placeholder="Cari nama / no. WhatsApp / email / kode reservasi">
        <button type="submit" class="btn-ghost btn">Filter</button>
        @if (request()->anyFilled(['search']))
            <a href="{{ route('admin.pelanggan.index') }}" class="btn-ghost btn">Reset</a>
        @endif
    </form>

    <div class="card">
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>No. WhatsApp</th>
                        <th>Email</th>
                        <th>Kode Reservasi</th>
                        <th>Total Reservasi</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pelanggans as $p)
                        <tr>
                            <td>{{ $p->nama }}</td>
                            <td>{{ $p->no_whatsapp }}</td>
                            <td>{{ $p->email ?? '-' }}</td>
                            <td style="white-space:normal; max-width:260px;">
                                {{ $p->reservasi->pluck('kode_reservasi')->implode(', ') ?: '-' }}
                            </td>
                            <td>{{ $p->reservasi->count() }}</td>
                            <td style="text-align:right;">
                                <a href="{{ $p->whatsapp_url }}" target="_blank" rel="noopener" class="btn-ghost btn"
+                                    style="padding:8px 14px;">Hubungi</a>
                                <a href="{{ route('admin.pelanggan.show', $p) }}" class="btn-ghost btn"
                                    style="padding:8px 14px;">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; opacity:.5;">Tidak ada pelanggan yang cocok
                                dengan filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div style="margin-top:18px;">
        {{ $pelanggans->links() }}
    </div>

@endsection