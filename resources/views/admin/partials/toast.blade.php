@php $successMsg = session()->pull('success'); @endphp
@if ($successMsg)
<style>
    .toast-wrap {
        position: fixed;
        top: 20px; right: 20px;
        z-index: 100;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .toast {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #0C2116;
        border: 1px solid rgba(50, 112, 57, .4);
        color: var(--alabaster-hay);
        padding: 14px 18px;
        border-radius: 12px;
        box-shadow: 0 12px 30px rgba(0, 0, 0, .35);
        font-size: 14px;
        font-weight: 600;
        min-width: 260px;
        max-width: 360px;
        animation: toast-in .35s cubic-bezier(.16, 1, .3, 1) forwards;
    }
    .toast svg { width: 18px; height: 18px; flex-shrink: 0; color: #7fc98a; }
    .toast.toast-out { animation: toast-out .3s ease forwards; }
    @keyframes toast-in {
        from { transform: translateX(120%); opacity: 0; }
        to   { transform: translateX(0);    opacity: 1; }
    }
    @keyframes toast-out {
        from { transform: translateX(0);    opacity: 1; }
        to   { transform: translateX(120%); opacity: 0; }
    }
    @media (prefers-reduced-motion: reduce) {
        .toast { animation: none !important; }
    }
</style>
<div class="toast-wrap">
    <div class="toast" id="toast-success">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20 6 9 17l-5-5"></path>
        </svg>
        <span>{{ $successMsg }}</span>
    </div>
</div>
<script>
    (function () {
        var toast = document.getElementById('toast-success');
        if (!toast) return;
        setTimeout(function () {
            toast.classList.add('toast-out');
            setTimeout(function () { toast.remove(); }, 300);
        }, 4000);
    })();
</script>
@endif