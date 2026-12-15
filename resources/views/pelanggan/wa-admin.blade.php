{{-- Tombol kontak admin via WhatsApp (floating) --}}

<a href="https://wa.me/{{ config('services.whatsapp.admin_number') }}?text={{ urlencode('Halo admin Sportly Center, saya butuh bantuan terkait booking lapangan.') }}"
    target="_blank" rel="noopener" class="wa-float" aria-label="Hubungi Admin via WhatsApp">
    <svg viewBox="0 0 24 24" fill="currentColor">
        <path
            d="M12.04 2c-5.46 0-9.9 4.44-9.9 9.9 0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22h.01c5.46 0 9.9-4.44 9.9-9.9 0-2.64-1.03-5.13-2.9-7C17.17 3.03 14.68 2 12.04 2Zm0 18.1h-.01a8.2 8.2 0 0 1-4.18-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.2 8.2 0 0 1-1.26-4.36c0-4.53 3.7-8.23 8.24-8.23 2.2 0 4.27.86 5.83 2.42a8.17 8.17 0 0 1 2.4 5.82c0 4.54-3.7 8.23-8.23 8.23Zm4.52-6.16c-.25-.12-1.47-.72-1.7-.81-.23-.08-.4-.12-.56.13-.17.25-.64.81-.79.98-.14.17-.29.19-.54.06-.25-.12-1.04-.38-1.98-1.22-.73-.65-1.23-1.46-1.37-1.71-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.43.12-.14.16-.25.25-.41.08-.17.04-.31-.02-.44-.06-.12-.56-1.35-.77-1.85-.2-.48-.41-.42-.56-.42-.14 0-.31-.02-.48-.02s-.44.06-.67.31c-.23.25-.87.85-.87 2.08s.9 2.42 1.02 2.58c.12.17 1.77 2.7 4.29 3.79.6.26 1.07.42 1.43.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.68-1.19.21-.58.21-1.08.15-1.19-.06-.1-.23-.16-.48-.29Z" />
    </svg>
</a>

<style>
    .wa-float {
        position: fixed;
        right: 22px;
        bottom: 22px;
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: #25D366;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 10px 24px rgba(37, 211, 102, .4);
        z-index: 999;
        transition: transform .16s ease, box-shadow .16s ease;
    }

    .wa-float:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 14px 30px rgba(37, 211, 102, .5);
    }

    .wa-float svg {
        width: 28px;
        height: 28px;
        color: #fff;
    }

    @media (prefers-reduced-motion: reduce) {
        .wa-float {
            transition: none;
        }
    }
</style>
