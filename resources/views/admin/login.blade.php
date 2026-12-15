<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Admin — Sportly Center</title>
    @include('partials.theme')
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background:
                radial-gradient(circle at 15% 10%, rgba(240, 190, 73, .08), transparent 45%),
                var(--tilled-earth);
        }

        .back-link {
            position: fixed;
            top: 28px;
            left: 28px;
            font-size: 13.5px;
            color: rgba(248, 237, 217, .55);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .back-link:hover {
            color: var(--alabaster-hay);
        }

        .back-link svg {
            width: 15px;
            height: 15px;
        }

        .login-box {
            width: 100%;
            max-width: 380px;
            background: #0C2116;
            border: 1px solid rgba(248, 237, 217, .1);
            border-radius: var(--radius-lg);
            padding: 40px 34px 34px;
        }

        .login-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: rgba(240, 190, 73, .12);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            margin-left: auto;
            margin-right: auto;
        }

        .login-icon svg {
            width: 20px;
            height: 20px;
            color: var(--wheat-sunrise);
        }

        .login-box h1 {
            font-family: var(--font-display);
            font-size: 28px;
            letter-spacing: .01em;
            margin: 0 0 6px;
            text-align: center;
        }

        .login-box p.sub {
            font-size: 14px;
            color: rgba(248, 237, 217, .55);
            margin: 0 0 28px;
            text-align: center;
        }

        .field {
            margin-bottom: 18px;
        }

        .field label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            letter-spacing: .03em;
            color: rgba(248, 237, 217, .65);
            margin-bottom: 7px;
        }

        .field input {
            width: 100%;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1.5px solid rgba(248, 237, 217, .14);
            background: rgba(248, 237, 217, .04);
            color: var(--alabaster-hay);
            font-family: var(--font-body);
            font-size: 14.5px;
            outline: none;
            transition: border-color .15s ease;
        }

        .field input::placeholder {
            color: rgba(248, 237, 217, .3);
        }

        .field input:focus {
            border-color: var(--wheat-sunrise);
        }

        .field .error {
            color: var(--cherry-grove);
            font-size: 12.5px;
            margin-top: 6px;
        }

        .field-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: rgba(248, 237, 217, .6);
        }

        .remember input {
            accent-color: var(--wheat-sunrise);
        }

        .login-box .btn {
            width: 100%;
            padding: 13px;
        }

        .alert-error {
            background: rgba(221, 92, 54, .12);
            border: 1px solid rgba(221, 92, 54, .35);
            color: #F3B7A3;
            font-size: 13.5px;
            padding: 11px 14px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

    <a href="{{ route('home') }}" class="back-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
            stroke-linejoin="round">
            <path d="M19 12H5"></path>
            <path d="M12 19l-7-7 7-7"></path>
        </svg>
        Kembali ke Beranda
    </a>

    <div class="login-box">
        <div class="login-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                stroke-linejoin="round">
                <rect x="4" y="10.5" width="16" height="10" rx="2"></rect>
                <path d="M7.5 10.5V7a4.5 4.5 0 0 1 9 0v3.5"></path>
            </svg>
        </div>

        <h1>Login Admin</h1>
        <p class="sub">Kelola lapangan, reservasi, dan pembayaran.</p>

        @if ($errors->any())
            <div class="alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.store') }}">
            @csrf

            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="admin@sportlycenter.com"
                    value="{{ old('email') }}" required autofocus>
            </div>

            <div class="field">
                <label for="password">Kata Sandi</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn btn-primary">Login</button>
        </form>
    </div>

</body>

</html>
