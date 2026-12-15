@php
    $progress = null;
    if ($item->status_bermain_key === 'berlangsung') {
        $mulai = \Carbon\Carbon::parse($item->jam_mulai);
        $selesai = \Carbon\Carbon::parse($item->jam_selesai);
        $totalMenit = $mulai->diffInMinutes($selesai);
        $terpakaiMenit = $mulai->diffInMinutes(now());
        $progress = $totalMenit > 0 ? min(100, max(0, round($terpakaiMenit / $totalMenit * 100))) : 0;
    }
@endphp
<article class="jadwal-card jadwal-card--{{ $item->status_bermain_key }}">
    <div class="jadwal-card__accent"></div>
    <div class="jadwal-card__body">
        <div class="jadwal-card__top">
            <span class="jadwal-card__jenis">{{ $item->lapangan->jenis }}</span>
            <span class="status-pill status-pill--{{ $item->status_bermain_key }}">
                <span class="dot"></span> {{ $item->status_bermain }}
            </span>
        </div>
        <h3 class="jadwal-card__nama">{{ $item->lapangan->nama_lapangan }}</h3>
        <div class="jadwal-card__jam">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="9"></circle>
                <path d="M12 7v5l3.5 2"></path>
            </svg>
            {{ substr($item->jam_mulai, 0, 5) }}–{{ substr($item->jam_selesai, 0, 5) }}
        </div>

        @if (!is_null($progress))
            <div class="jadwal-card__progress">
                <div class="jadwal-card__progress-bar" style="width: {{ $progress }}%"></div>
            </div>
        @endif
    </div>
</article>