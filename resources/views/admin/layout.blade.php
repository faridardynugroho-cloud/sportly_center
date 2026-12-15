<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — Sportly Center</title>
    @include('partials.theme')
    <style>
        html,
        body {
            height: 100%;
        }

        .admin-shell {
            display: flex;
            min-height: 100vh;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 236px;
            flex-shrink: 0;
            background: #0C2116;
            border-right: 1px solid rgba(248, 237, 217, .08);
            padding: 26px 18px;
            position: sticky;
            top: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .sidebar-logo {
            font-family: var(--font-display);
            font-size: 21px;
            letter-spacing: .04em;
            padding: 0 8px 24px;
        }

        .sidebar-logo span {
            color: var(--wheat-sunrise);
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 12px;
            border-radius: 10px;
            font-size: 14.5px;
            font-weight: 500;
            color: rgba(248, 237, 217, .65);
        }

        .nav-item:hover {
            background: rgba(248, 237, 217, .05);
            color: var(--alabaster-hay);
        }

        .nav-item.active {
            background: rgba(240, 190, 73, .12);
            color: var(--wheat-sunrise);
        }

        .nav-item svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
        }

        /* ===== MAIN ===== */
        .main {
            flex: 1;
            min-width: 0;
            padding: 30px clamp(20px, 3vw, 40px) 60px;
        }

        .page-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 26px;
        }

        .page-head h1 {
            font-family: var(--font-display);
            font-weight: 400;
            font-size: 28px;
            margin: 4px 0 0;
        }

        .flash {
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .flash.success {
            background: rgba(50, 112, 57, .15);
            color: var(--forest-fern);
            border: 1px solid rgba(50, 112, 57, .3);
        }

        .flash.error {
            background: rgba(221, 92, 54, .15);
            color: var(--cherry-grove);
            border: 1px solid rgba(221, 92, 54, .3);
        }

        .card {
            background: #0C2116;
            border: 1px solid rgba(248, 237, 217, .08);
            border-radius: var(--radius-lg);
            padding: 22px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;

        }

        .data-table th {
            text-align: left;
            font-size: 11.5px;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: rgba(248, 237, 217, .45);
            padding: 0 12px 10px;
            border-bottom: 1px solid rgba(248, 237, 217, .1);
            white-space: nowrap;
            /* ⬅ baru */
        }

        .data-table td {
            padding: 13px 12px;
            border-bottom: 1px solid rgba(248, 237, 217, .06);
            vertical-align: middle;
            white-space: nowrap;
            /* ⬅ baru */
        }

        .data-table tr:last-child td {
            border-bottom: none;
        }

        .table-scroll {
            overflow-x: auto;
            overflow-y: hidden;
            /* ⬅ baru */
            -webkit-overflow-scrolling: touch;
        }

        .table-scroll .data-table {
            width: max-content;
            /* ⬅ ganti dari min-width: 720px */
            min-width: 100%;
        }

        .table-scroll::-webkit-scrollbar {
            height: 8px;
        }

        .table-scroll::-webkit-scrollbar-thumb {
            background: rgba(248, 237, 217, .15);
            border-radius: 999px;
        }

        .table-scroll::-webkit-scrollbar-thumb {
            background: rgba(248, 237, 217, .15);
            border-radius: 999px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 999px;
        }

        .filter-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 18px;
        }

        .filter-bar input,
        .filter-bar select {
            background: #0C2116;
            border: 1px solid rgba(248, 237, 217, .15);
            color: var(--alabaster-hay);
            border-radius: 8px;
            padding: 9px 12px;
            font-size: 13.5px;
            font-family: var(--font-body);
        }

        @media (max-width: 900px) {
            .admin-shell {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                height: auto;
                position: static;
                padding: 16px;
            }

            .nav-menu {
                flex-direction: row;
                overflow-x: auto;
            }

            .nav-item {
                white-space: nowrap;
            }
        }
    </style>
</head>

<body>
    <div class="admin-shell">
        <aside class="sidebar">
            <div class="sidebar-logo">Sportly<span>.</span>Center</div>
            <nav class="nav-menu">
                <a href="{{ route('admin.dashboard') }}"
                    class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.lapangan.index') }}"
                    class="nav-item {{ request()->routeIs('admin.lapangan.*') ? 'active' : '' }}">
                    Kelola Lapangan
                </a>
                <a href="{{ route('admin.reservasi.index') }}"
                    class="nav-item {{ request()->routeIs('admin.reservasi.*') ? 'active' : '' }}">
                    Reservasi
                </a>
                <a href="{{ route('admin.pembayaran.index') }}"
                    class="nav-item {{ request()->routeIs('admin.pembayaran.*') ? 'active' : '' }}">
                    Pembayaran
                </a>
                <a href="{{ route('admin.pelanggan.index') }}"
                    class="nav-item {{ request()->routeIs('admin.pelanggan.*') ? 'active' : '' }}">
                    Pelanggan
                </a>
            </nav>

            <form method="POST" action="{{ route('admin.logout') }}" style="margin-top: auto; padding-top: 16px;">
                @csrf
                <button type="submit" class="nav-item"
                    style="width: 100%; background: none; border: none; cursor: pointer; text-align: left; font-family: var(--font-body);">
                    Logout
                </button>
            </form>
        </aside>

        <main class="main">
            <div class="page-head">
                <div>
                    <p class="eyebrow">@yield('eyebrow', 'Admin')</p>
                    <h1>@yield('title', 'Dashboard')</h1>
                </div>
                @yield('page-actions')
            </div>

            @if (session('success'))
                <div class="flash success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="flash error">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</body>

</html>
