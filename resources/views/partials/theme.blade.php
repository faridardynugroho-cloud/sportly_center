<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    :root {
        --tilled-earth: #133020;
        --forest-fern: #327039;
        --wheat-sunrise: #F0BE49;
        --cherry-grove: #DD5C36;
        --alabaster-hay: #F8EDD9;

        --font-display: 'Bebas Neue', sans-serif;
        --font-body: 'Inter', sans-serif;

        --radius-md: 14px;
        --radius-lg: 22px;
    }

    * { box-sizing: border-box; }

    html, body {
        margin: 0;
        padding: 0;
        background: var(--tilled-earth);
        color: var(--alabaster-hay);
        font-family: var(--font-body);
        -webkit-font-smoothing: antialiased;
    }

    a { text-decoration: none; color: inherit; }

    .eyebrow {
        font-family: var(--font-display);
        letter-spacing: 0.12em;
        text-transform: uppercase;
        font-size: 13px;
        color: var(--wheat-sunrise);
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 14px 28px;
        border-radius: 999px;
        font-weight: 700;
        font-size: 15px;
        border: none;
        cursor: pointer;
        transition: transform .15s ease, box-shadow .15s ease;
    }

    .btn:hover { transform: translateY(-2px); }
    .btn:focus-visible { outline: 3px solid var(--wheat-sunrise); outline-offset: 3px; }

    .btn-primary {
        background: var(--wheat-sunrise);
        color: var(--tilled-earth);
        box-shadow: 0 8px 20px rgba(240, 190, 73, .25);
    }

    .btn-ghost {
        background: transparent;
        color: var(--alabaster-hay);
        border: 1.5px solid rgba(248, 237, 217, .35);
    }

    @media (prefers-reduced-motion: reduce) {
        .btn, .fade-up, .dot { transition: none !important; animation: none !important; }
    }
</style>