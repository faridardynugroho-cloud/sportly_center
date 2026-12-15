@php
    $palet = [
        'hijau' => ['bg' => 'rgba(50,112,57,.2)', 'text' => '#7fc98a'],
        'kuning' => ['bg' => 'rgba(240,190,73,.2)', 'text' => '#f0be49'],
        'merah' => ['bg' => 'rgba(221,92,54,.2)', 'text' => '#ea8f6f'],
        'netral' => ['bg' => 'rgba(248,237,217,.08)', 'text' => 'rgba(248,237,217,.65)'],
    ];
    $warna = $palet[$variant] ?? $palet['netral'];
@endphp
<span class="badge" style="background:{{ $warna['bg'] }}; color:{{ $warna['text'] }}; white-space:nowrap;">
    {{ $value }}
</span>