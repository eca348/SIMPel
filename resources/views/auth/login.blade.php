<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login SIMPel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --wine:    #5E0B2B;
            --berry:   #C2185B;
            --rose:    #F0406E;
            --pink:    #FF8FAB;
            --blush:   #FFE3EC;
            --paper:   #FFF8FA;
            --ink:     #3A1020;
            --muted:   #8C6573;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            color: var(--ink);
            min-height: 100vh;
            margin: 0;
            background:
                radial-gradient(circle at 15% 20%, rgba(255,143,171,.55) 0, transparent 45%),
                radial-gradient(circle at 85% 85%, rgba(240,64,110,.35) 0, transparent 45%),
                var(--blush);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        /* ---------- Kartu utama ---------- */
        .login-shell {
            width: 100%;
            max-width: 960px;
            background: #fff;
            border-radius: 28px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            box-shadow: 0 30px 70px -20px rgba(150, 20, 70, .35);
        }

        /* ---------- Panel kiri (brand) ---------- */
        .brand-panel {
            position: relative;
            padding: 3rem 2.75rem;
            color: #fff;
            background: linear-gradient(155deg, var(--rose) 0%, var(--berry) 55%, var(--wine) 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            min-height: 520px;
        }

        .brand-panel::before,
        .brand-panel::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }
        .brand-panel::before {
            width: 340px; height: 340px;
            right: -120px; top: -110px;
            background: rgba(255,255,255,.12);
        }
        .brand-panel::after {
            width: 260px; height: 260px;
            left: -90px; bottom: -90px;
            background: rgba(255,143,171,.28);
        }

        .brand-logo {
            width: 54px; height: 54px;
            border-radius: 16px;
            background: rgba(255,255,255,.2);
            border: 1px solid rgba(255,255,255,.35);
            backdrop-filter: blur(6px);
            display: grid;
            place-items: center;
            font-size: 1.6rem;
            position: relative;
            z-index: 1;
        }

        .brand-copy { position: relative; z-index: 1; }
        .brand-copy h1 {
            font-weight: 800;
            font-size: clamp(2.4rem, 5vw, 3.4rem);
            letter-spacing: -.03em;
            line-height: 1;
            margin-bottom: 1rem;
        }
        .brand-copy p {
            font-size: 1.02rem;
            line-height: 1.65;
            max-width: 32ch;
            color: rgba(255,255,255,.88);
            margin: 0;
        }

        .brand-foot {
            position: relative;
            z-index: 1;
            font-size: .85rem;
            color: rgba(255,255,255,.75);
        }

        /* ---------- Panel kanan (form) ---------- */
        .form-panel {
            padding: 3rem 2.75rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: var(--paper);
        }

        .form-panel h2 {
            font-weight: 800;
            font-size: 1.75rem;
            letter-spacing: -.02em;
            margin-bottom: .35rem;
        }
        .form-panel .sub {
            color: var(--muted);
            margin-bottom: 2rem;
        }

        .field-label {
            font-weight: 600;
            font-size: .9rem;
            margin-bottom: .45rem;
            color: var(--ink);
        }

        .input-wrap {
            position: relative;
        }
        .input-wrap > .lead-icon {
            position: absolute;
            left: 1rem; top: 50%;
            transform: translateY(-50%);
            color: var(--pink);
            font-size: 1.1rem;
            pointer-events: none;
            transition: color .2s;
        }
        .input-wrap .form-control {
            height: 52px;
            padding-left: 2.9rem;
            border-radius: 14px;
            border: 1.5px solid #F3CBD8;
            background: #fff;
            font-size: .98rem;
            color: var(--ink);
            transition: border-color .2s, box-shadow .2s;
        }
        .input-wrap .form-control::placeholder { color: #C9A7B4; }
        .input-wrap .form-control:focus {
            border-color: var(--rose);
            box-shadow: 0 0 0 .25rem rgba(240, 64, 110, .15);
        }
        .input-wrap:focus-within > .lead-icon { color: var(--rose); }

        .toggle-pass {
            position: absolute;
            right: .6rem; top: 50%;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: var(--muted);
            width: 40px; height: 40px;
            border-radius: 10px;
            font-size: 1.15rem;
        }
        .toggle-pass:hover { color: var(--berry); background: var(--blush); }
        .toggle-pass:focus-visible { outline: 2px solid var(--rose); }

        .btn-login {
            height: 54px;
            border: 0;
            border-radius: 14px;
            font-weight: 700;
            font-size: 1rem;
            color: #fff;
            background: linear-gradient(135deg, var(--rose), var(--berry));
            box-shadow: 0 12px 24px -10px rgba(194, 24, 91, .65);
            transition: transform .15s, box-shadow .2s, filter .2s;
        }
        .btn-login:hover {
            color: #fff;
            filter: brightness(1.06);
            transform: translateY(-1px);
            box-shadow: 0 16px 28px -10px rgba(194, 24, 91, .75);
        }
        .btn-login:active { transform: translateY(0); }
        .btn-login:focus-visible { outline: 3px solid var(--pink); outline-offset: 2px; }

        .alert-simpel {
            background: #FFE9EE;
            border: 1px solid #FFC2D1;
            color: #A3123F;
            border-radius: 12px;
            font-size: .9rem;
            padding: .7rem 1rem;
        }

        /* ---------- Responsif ---------- */
        @media (max-width: 767.98px) {
            body { padding: 1rem; }
            .login-shell { grid-template-columns: 1fr; border-radius: 22px; }
            .brand-panel { min-height: auto; padding: 2rem 1.75rem 2.25rem; gap: 1.5rem; }
            .brand-copy h1 { font-size: 2.2rem; margin-bottom: .6rem; }
            .brand-foot { display: none; }
            .form-panel { padding: 2rem 1.75rem 2.25rem; }
        }

        @media (prefers-reduced-motion: reduce) {
            * { transition: none !important; }
        }
    </style>
</head>
<body>

<main class="login-shell">

    {{-- Panel brand --}}
    <section class="brand-panel">
        <div class="brand-logo" aria-hidden="true">
            <i class="bi bi-heart-fill"></i>
        </div>

        <div class="brand-copy">
            <h1>SIMPel</h1>
            <p>Masuk untuk mengelola data dan layanan Anda dengan lebih mudah dan rapi.</p>
        </div>

        <div class="brand-foot">&copy; {{ date('Y') }} SIMPel</div>
    </section>

    {{-- Panel form --}}
    <section class="form-panel">
        <h2>Selamat datang</h2>
        <p class="sub">Masukkan akun Anda untuk melanjutkan.</p>

        @if ($errors->any() || session('error'))
            <div class="alert-simpel mb-3" role="alert">
                {{ session('error') ?? $errors->first() }}
            </div>
        @endif

        <form action="/login" method="POST">
            @csrf

            <div class="mb-3">
                <label for="username" class="field-label">Username</label>
                <div class="input-wrap">
                    <i class="bi bi-person lead-icon"></i>
                    <input type="text" id="username" name="username" class="form-control"
                           placeholder="Masukkan username" value="{{ old('username') }}"
                           autocomplete="username" required autofocus>
                </div>
            </div>

            <div class="mb-4">
                <label for="password" class="field-label">Password</label>
                <div class="input-wrap">
                    <i class="bi bi-lock lead-icon"></i>
                    <input type="password" id="password" name="password" class="form-control"
                           placeholder="Masukkan password" autocomplete="current-password"
                           style="padding-right: 3.2rem;" required>
                    <button type="button" class="toggle-pass" id="togglePass"
                            aria-label="Tampilkan password">
                        <i class="bi bi-eye" id="toggleIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-login w-100">Masuk</button>
        </form>
    </section>

</main>

<script>
    const passInput = document.getElementById('password');
    const toggleBtn = document.getElementById('togglePass');
    const toggleIcon = document.getElementById('toggleIcon');

    toggleBtn.addEventListener('click', () => {
        const show = passInput.type === 'password';
        passInput.type = show ? 'text' : 'password';
        toggleIcon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
        toggleBtn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
    });
</script>

</body>
</html>