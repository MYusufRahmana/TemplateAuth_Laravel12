<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login — Balai Besar K3 Jakarta</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=DM+Mono:wght@400;500&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>

    <style>
        /* ═══════════════════════════
           ROOT
        ═══════════════════════════ */
        :root {
            --navy: #0f1f3d;
            --navy-lt: #15406a;
            --navy-dk: #090f1e;
            --blue: #2563eb;
            --blue-lt: #3b82f6;
            --blue-glow: rgba(37, 99, 235, .35);
            --accent: #06b6d4;
            --border: rgba(255, 255, 255, .11);
            --font: 'Plus Jakarta Sans', sans-serif;
            --mono: 'DM Mono', monospace;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html,
        body {
            width: 100%;
            height: 100%;
            overflow: hidden;
            font-family: var(--font);
            background: var(--navy-dk);
        }

        /* ═══════════════════════════
           LOADING SCREEN
        ═══════════════════════════ */
        #ls {
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: var(--navy-dk);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 1.5rem;
            transition: opacity .5s ease, visibility .5s ease;
        }

        #ls.hidden {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        .ls-logo {
            width: 72px;
            height: 72px;
            background: linear-gradient(135deg, var(--blue), var(--accent));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 40px rgba(37, 99, 235, .4);
        }

        .ls-logo i {
            font-size: 1.85rem;
            color: white;
        }

        .ls-name {
            font-size: 1.5rem;
            font-weight: 800;
            color: white;
            letter-spacing: -.5px;
            text-align: center;
        }

        .ls-sub {
            font-size: .72rem;
            color: rgba(255, 255, 255, .35);
            letter-spacing: 1px;
            text-transform: uppercase;
            text-align: center;
            margin-top: -.75rem;
        }

        .ls-track {
            width: 180px;
            height: 3px;
            background: rgba(255, 255, 255, .08);
            border-radius: 99px;
            overflow: hidden;
        }

        .ls-fill {
            height: 100%;
            width: 0;
            background: linear-gradient(90deg, var(--blue), var(--accent));
            border-radius: 99px;
        }

        /* ═══════════════════════════
           PAGE — NO SCROLL
        ═══════════════════════════ */
        .page {
            width: 100%;
            height: 100vh;
            display: flex;
            overflow: hidden;
            position: relative;
        }

        /* ── LEFT BRAND PANEL ── */
        .panel-l {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: clamp(2rem, 5vw, 5rem);
            position: relative;
            z-index: 1;
            overflow: hidden;
        }

        /* Atmospheric background */
        .panel-l::before {
            content: '';
            position: absolute;
            inset: 0;
            z-index: -1;
            background:
                radial-gradient(ellipse 70% 55% at 15% 30%, rgba(37, 99, 235, .22) 0%, transparent 65%),
                radial-gradient(ellipse 55% 45% at 85% 75%, rgba(6, 182, 212, .10) 0%, transparent 55%),
                linear-gradient(160deg, rgba(15, 31, 61, .95) 0%, var(--navy-dk) 100%);
        }

        /* Subtle grid */
        .panel-l::after {
            content: '';
            position: absolute;
            inset: 0;
            z-index: -1;
            background-image:
                linear-gradient(rgba(255, 255, 255, .025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, .025) 1px, transparent 1px);
            background-size: 52px 52px;
        }

        /* Floating blobs */
        .blob {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            z-index: -1;
        }

        .blob-1 {
            width: 420px;
            height: 420px;
            top: -130px;
            right: -100px;
            background: radial-gradient(circle, rgba(37, 99, 235, .12) 0%, transparent 70%);
        }

        .blob-2 {
            width: 320px;
            height: 320px;
            bottom: -100px;
            left: -80px;
            background: radial-gradient(circle, rgba(6, 182, 212, .09) 0%, transparent 70%);
        }

        /* Pill tag */
        .l-tag {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            background: rgba(255, 255, 255, .07);
            border: 1px solid var(--border);
            border-radius: 99px;
            padding: .35rem .9rem;
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .8px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, .45);
            margin-bottom: 2rem;
            backdrop-filter: blur(12px);
            width: fit-content;
        }

        .l-tag .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--accent);
            animation: dotpulse 2s ease infinite;
        }

        @keyframes dotpulse {

            0%,
            100% {
                opacity: 1;
                transform: scale(1)
            }

            50% {
                opacity: .35;
                transform: scale(.7)
            }
        }

        /* Logo */
        .l-logo {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--blue), var(--accent));
            border-radius: 16px;
            margin-bottom: 1.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 24px rgba(37, 99, 235, .3), 0 0 0 8px rgba(37, 99, 235, .08);
        }

        .l-logo i {
            font-size: 1.6rem;
            color: white;
        }

        /* Heading */
        .l-heading {
            font-size: clamp(1.7rem, 3.2vw, 2.5rem);
            font-weight: 800;
            color: white;
            line-height: 1.15;
            letter-spacing: -.7px;
            margin-bottom: .875rem;
        }

        .l-heading em {
            font-style: normal;
            background: linear-gradient(90deg, var(--blue-lt), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Desc */
        .l-desc {
            font-size: .875rem;
            color: rgba(255, 255, 255, .38);
            line-height: 1.75;
            max-width: 320px;
            margin-bottom: 2.25rem;
        }

        /* Features */
        .l-features {
            display: flex;
            flex-direction: column;
            gap: .7rem;
        }

        .l-feat {
            display: flex;
            align-items: center;
            gap: .75rem;
            color: rgba(255, 255, 255, .45);
            font-size: .8rem;
            font-weight: 500;
        }

        .l-feat i {
            color: var(--accent);
            font-size: .8rem;
            width: 14px;
            text-align: center;
        }

        /* ── RIGHT FORM PANEL ── */
        .panel-r {
            width: min(430px, 45%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: clamp(1.5rem, 3vw, 2.5rem);
            background: rgba(255, 255, 255, .025);
            border-left: 1px solid var(--border);
            backdrop-filter: blur(20px);
            position: relative;
            z-index: 2;
        }

        /* ── LOGIN CARD ── */
        .lcard {
            width: 100%;
            background: rgba(255, 255, 255, .055);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 2.1rem 1.875rem;
            box-shadow: 0 28px 72px rgba(0, 0, 0, .5), 0 6px 20px rgba(0, 0, 0, .3);
            backdrop-filter: blur(28px);
            position: relative;
        }

        /* Top gradient strip */
        .lcard::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            border-radius: 20px 20px 0 0;
            background: linear-gradient(90deg, var(--blue), var(--accent));
        }

        .lc-eyebrow {
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: .4rem;
        }

        .lc-title {
            font-size: 1.4rem;
            font-weight: 800;
            color: white;
            letter-spacing: -.4px;
            margin-bottom: .25rem;
            line-height: 1.2;
        }

        .lc-sub {
            font-size: .78rem;
            color: rgba(255, 255, 255, .3);
            margin-bottom: 1.625rem;
        }

        /* ── ALERTS ── */
        .flash {
            display: flex;
            align-items: flex-start;
            gap: .6rem;
            border-radius: 10px;
            margin-bottom: 1.1rem;
            font-size: .8rem;
            padding: .7rem .9rem;
            border: 1px solid;
        }

        .flash.ok {
            background: rgba(16, 185, 129, .1);
            border-color: rgba(16, 185, 129, .25);
            color: #6ee7b7;
        }

        .flash.er {
            background: rgba(239, 68, 68, .1);
            border-color: rgba(239, 68, 68, .25);
            color: #fca5a5;
        }

        #alert-box {
            display: none;
            flex-direction: row;
            align-items: flex-start;
            gap: .6rem;
            border-radius: 10px;
            margin-bottom: 1.1rem;
            font-size: .8rem;
            padding: .7rem .9rem;
            border: 1px solid;
        }

        #alert-box.show {
            display: flex;
        }

        #alert-box.t-danger {
            background: rgba(239, 68, 68, .1);
            border-color: rgba(239, 68, 68, .25);
            color: #fca5a5;
        }

        #alert-box.t-success {
            background: rgba(16, 185, 129, .1);
            border-color: rgba(16, 185, 129, .25);
            color: #6ee7b7;
        }

        #alert-box.t-info {
            background: rgba(6, 182, 212, .1);
            border-color: rgba(6, 182, 212, .25);
            color: #67e8f9;
        }

        #alert-box.t-warning {
            background: rgba(245, 158, 11, .1);
            border-color: rgba(245, 158, 11, .25);
            color: #fcd34d;
        }

        .alert-x {
            margin-left: auto;
            background: none;
            border: none;
            color: inherit;
            opacity: .55;
            cursor: pointer;
            font-size: 1.1rem;
            padding: 0;
            line-height: 1;
            flex-shrink: 0;
        }

        .alert-x:hover {
            opacity: 1;
        }

        /* ── FORM FIELDS ── */
        .fg {
            margin-bottom: 1rem;
        }

        .fl {
            display: block;
            font-size: .76rem;
            font-weight: 600;
            color: rgba(255, 255, 255, .5);
            margin-bottom: .4rem;
            letter-spacing: .3px;
        }

        .fw {
            display: flex;
            align-items: center;
            background: rgba(255, 255, 255, .055);
            border: 1.5px solid rgba(255, 255, 255, .1);
            border-radius: 11px;
            transition: border-color .2s, background .2s, box-shadow .2s;
            overflow: hidden;
        }

        .fw:focus-within {
            border-color: var(--blue);
            background: rgba(37, 99, 235, .07);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, .14);
        }

        .fw.err {
            border-color: rgba(239, 68, 68, .55);
            background: rgba(239, 68, 68, .055);
        }

        .fw.err:focus-within {
            box-shadow: 0 0 0 4px rgba(239, 68, 68, .14);
        }

        .fi {
            width: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255, 255, 255, .25);
            font-size: .82rem;
            flex-shrink: 0;
            pointer-events: none;
            transition: color .2s;
        }

        .fw:focus-within .fi {
            color: var(--blue-lt);
        }

        .finput {
            flex: 1;
            border: none;
            outline: none;
            background: transparent;
            padding: .72rem 0;
            font-size: .875rem;
            font-weight: 500;
            color: white;
            font-family: var(--font);
            min-width: 0;
        }

        .finput::placeholder {
            color: rgba(255, 255, 255, .18);
            font-weight: 400;
        }

        .finput:-webkit-autofill,
        .finput:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 1000px rgba(37, 99, 235, .08) inset !important;
            -webkit-text-fill-color: white !important;
            caret-color: white;
        }

        .ftoggle {
            width: 42px;
            border: none;
            background: transparent;
            color: rgba(255, 255, 255, .25);
            cursor: pointer;
            font-size: .82rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color .2s;
            flex-shrink: 0;
            padding: 0;
            height: 100%;
        }

        .ftoggle:hover {
            color: rgba(255, 255, 255, .65);
        }

        .ferr {
            font-size: .72rem;
            color: #fca5a5;
            margin-top: .3rem;
            display: none;
            align-items: center;
            gap: .3rem;
        }

        .ferr.show {
            display: flex;
        }

        .ferr i {
            font-size: .68rem;
        }

        /* ── EXTRAS ROW ── */
        .extras {
            display: flex;
            justify-content: flex-end;
            margin: .4rem 0 1.35rem;
        }

        .forgot {
            font-size: .76rem;
            font-weight: 600;
            color: var(--blue-lt);
            text-decoration: none;
            transition: color .2s;
        }

        .forgot:hover {
            color: var(--accent);
        }

        /* ── SUBMIT BUTTON ── */
        .btn-go {
            width: 100%;
            padding: .825rem 1.5rem;
            border: none;
            border-radius: 11px;
            background: linear-gradient(135deg, var(--blue) 0%, #1d4ed8 100%);
            color: white;
            font-family: var(--font);
            font-size: .9rem;
            font-weight: 700;
            letter-spacing: .2px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .6rem;
            transition: all .25s ease;
            box-shadow: 0 4px 20px rgba(37, 99, 235, .35);
            position: relative;
            overflow: hidden;
        }

        .btn-go::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, .08), transparent);
            opacity: 0;
            transition: opacity .25s;
        }

        .btn-go:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(37, 99, 235, .45);
        }

        .btn-go:hover::after {
            opacity: 1;
        }

        .btn-go:active {
            transform: translateY(0);
        }

        .btn-go:disabled {
            opacity: .6;
            cursor: not-allowed;
            transform: none !important;
        }

        .barrow {
            font-size: .78rem;
            transition: transform .25s;
        }

        .btn-go:not(:disabled):hover .barrow {
            transform: translateX(4px);
        }

        .bspinner {
            display: none;
            align-items: center;
            gap: .5rem;
            font-size: .875rem;
        }

        .spin-ring {
            width: 17px;
            height: 17px;
            border: 2.5px solid rgba(255, 255, 255, .3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin .65s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg)
            }
        }

        /* ── FOOTER ── */
        .lc-foot {
            margin-top: 1.5rem;
            padding-top: 1.1rem;
            border-top: 1px solid var(--border);
            text-align: center;
            font-size: .7rem;
            color: rgba(255, 255, 255, .2);
        }

        /* ── VERSION ── */
        .ver {
            position: fixed;
            bottom: .875rem;
            right: .875rem;
            z-index: 50;
            font-size: .65rem;
            font-family: var(--mono);
            color: rgba(255, 255, 255, .18);
            background: rgba(255, 255, 255, .03);
            border: 1px solid rgba(255, 255, 255, .07);
            padding: .28rem .7rem;
            border-radius: 99px;
        }

        /* ── SHAKE ── */
        @keyframes shake {

            0%,
            100% {
                transform: translateX(0)
            }

            15%,
            45%,
            75% {
                transform: translateX(-5px)
            }

            30%,
            60%,
            90% {
                transform: translateX(5px)
            }
        }

        .shake {
            animation: shake .38s ease;
        }

        /* ── RESPONSIVE ── */
        @media (max-width:860px) {
            .panel-l {
                display: none;
            }

            .panel-r {
                width: 100%;
                border-left: none;
                background: var(--navy-dk);
            }

            .lcard {
                max-width: 400px;
                margin: 0 auto;
            }
        }

        @media (max-height:620px) {
            .lcard {
                padding: 1.5rem 1.625rem;
            }

            .lcard::before {
                top: 0;
            }

            .lc-sub {
                margin-bottom: 1.1rem;
            }

            .fg {
                margin-bottom: .75rem;
            }

            .extras {
                margin: .3rem 0 1rem;
            }

            .lc-foot {
                margin-top: 1.1rem;
                padding-top: .875rem;
            }
        }

        /* Prevent iOS zoom */
        @media (max-width:768px) {
            .finput {
                font-size: 16px;
            }
        }
    </style>
</head>

<body>

    {{-- ═════ LOADING SCREEN ═════ --}}
    <div id="ls">
        <div class="ls-logo"><i class="fas fa-shield-alt"></i></div>
        <div class="ls-name">BubuhanWeb</div>
        <div class="ls-sub">Admin Portal</div>
        <div class="ls-track">
            <div class="ls-fill" id="lsfill"></div>
        </div>
    </div>

    {{-- ═════ MAIN PAGE ═════ --}}
    <div class="page" id="mainPage" style="opacity:0">

        {{-- LEFT PANEL --}}
        <div class="panel-l">
            <div class="blob blob-1"></div>
            <div class="blob blob-2"></div>

            <div class="l-tag">
                <div class="dot"></div>Admin Portal
            </div>

            <div class="l-logo"><i class="fas fa-shield-alt"></i></div>

            <h1 class="l-heading">BubuhanWeb<br></h1>

            <div class="l-features">
                <div class="l-feat"><i class="fas fa-lock"></i> Akses aman berbasis role</div>
                <div class="l-feat"><i class="fas fa-chart-line"></i> Dashboard statistik real-time</div>
                <div class="l-feat"><i class="fas fa-users-cog"></i> Manajemen tim &amp; konten</div>
                <div class="l-feat"><i class="fas fa-history"></i> Log aktivitas teraudit</div>
            </div>
        </div>

        {{-- RIGHT PANEL --}}
        <div class="panel-r">
            <div class="lcard" id="lcard">

                <div class="lc-eyebrow">Selamat datang kembali</div>
                <h2 class="lc-title">Masuk ke Portal</h2>
                <p class="lc-sub">Gunakan kredensial akun admin Anda</p>

                {{-- Laravel flash --}}
                @if (session('success'))
                    <div class="flash ok"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="flash er"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
                @endif

                {{-- JS Alert --}}
                <div id="alert-box" role="alert">
                    <i id="alert-ico" class="fas fa-exclamation-circle" style="margin-top:.05rem;flex-shrink:0"></i>
                    <span id="alert-msg" style="flex:1"></span>
                    <button class="alert-x" onclick="closeAlert()" aria-label="Tutup">×</button>
                </div>

                {{-- FORM --}}
                <form id="loginForm" action="{{ route('login.post') }}" method="POST" novalidate autocomplete="off">
                    @csrf

                    {{-- EMAIL --}}
                    <div class="fg">
                        <label class="fl" for="email">Alamat Email</label>
                        <div class="fw" id="fw-email">
                            <span class="fi"><i class="fas fa-envelope"></i></span>
                            <input type="email" id="email" name="email" class="finput"
                                value="{{ old('email') }}" placeholder="admin@bbk3jakarta.go.id" required
                                autocomplete="username">
                        </div>
                        <div class="ferr" id="ferr-email">
                            <i class="fas fa-circle-exclamation"></i>
                            <span id="ferr-email-txt">
                                @error('email')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>

                    {{-- PASSWORD --}}
                    <div class="fg">
                        <label class="fl" for="password">Password</label>
                        <div class="fw" id="fw-password">
                            <span class="fi"><i class="fas fa-lock"></i></span>
                            <input type="password" id="password" name="password" class="finput" placeholder="••••••••"
                                required autocomplete="current-password">
                            <button type="button" class="ftoggle" id="pwBtn" aria-label="Tampilkan password">
                                <i class="fas fa-eye" id="pwIco"></i>
                            </button>
                        </div>
                        <div class="ferr" id="ferr-password">
                            <i class="fas fa-circle-exclamation"></i>
                            <span id="ferr-password-txt">
                                @error('password')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>

                    {{-- FORGOT --}}
                    <div class="extras">
                        <a href="#" class="forgot" id="forgotLink">
                            <i class="fas fa-circle-question" style="margin-right:.3rem"></i>Lupa password?
                        </a>
                    </div>

                    {{-- SUBMIT --}}
                    <button type="submit" class="btn-go" id="loginBtn">
                        <span id="btext">Masuk ke Portal</span>
                        <i class="fas fa-arrow-right barrow" id="barrow"></i>
                        <span class="bspinner" id="bspinner">
                            <span class="spin-ring"></span> Memproses...
                        </span>
                    </button>
                </form>

                <div class="lc-foot">
                    © {{ date('Y') }} BubuhanWeb &nbsp;·&nbsp; All rights reserved.
                </div>
            </div>
        </div>
    </div>

    <div class="ver"><i class="fas fa-code-branch" style="margin-right:.3rem"></i>v2.1.0</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        /* ══════════════════════════════════════
                               UTILS
                            ══════════════════════════════════════ */
        const $ = id => document.getElementById(id);

        const ALERT_ICONS = {
            danger: 'fa-exclamation-circle',
            success: 'fa-check-circle',
            info: 'fa-info-circle',
            warning: 'fa-exclamation-triangle'
        };

        function csrf() {
            return document.querySelector('meta[name="csrf-token"]')?.content || '';
        }

        /* ── Alert ── */
        function showAlert(type, msg) {
            const box = $('alert-box');
            const ico = $('alert-ico');
            $('alert-msg').textContent = msg;
            ico.className = `fas ${ALERT_ICONS[type] || ALERT_ICONS.info}`;
            box.className = `show t-${type}`;
            gsap.fromTo(box, {
                y: -10,
                opacity: 0
            }, {
                y: 0,
                opacity: 1,
                duration: .3,
                ease: 'power3.out'
            });
            if (type === 'success') setTimeout(closeAlert, 3500);
        }

        function closeAlert() {
            const box = $('alert-box');
            gsap.to(box, {
                y: -8,
                opacity: 0,
                duration: .22,
                ease: 'power2.in',
                onComplete: () => {
                    box.className = '';
                }
            });
        }

        /* ── Field errors ── */
        function setErr(field, msg) {
            $(`fw-${field}`)?.classList.add('err');
            const txt = $(`ferr-${field}-txt`);
            const div = $(`ferr-${field}`);
            if (txt) txt.textContent = msg;
            div?.classList.add('show');
        }

        function clearErr(field) {
            $(`fw-${field}`)?.classList.remove('err');
            $(`ferr-${field}`)?.classList.remove('show');
        }

        /* ── Button state ── */
        function setLoading(on) {
            const btn = $('loginBtn');
            btn.disabled = on;
            $('btext').style.display = on ? 'none' : '';
            $('barrow').style.display = on ? 'none' : '';
            $('bspinner').style.display = on ? 'flex' : 'none';
        }

        /* ── Shake ── */
        function shakeCard() {
            const c = $('lcard');
            c.classList.remove('shake');
            void c.offsetWidth;
            c.classList.add('shake');
            setTimeout(() => c.classList.remove('shake'), 420);
        }

        /* ══════════════════════════════════════
           LOADING SCREEN → REVEAL
        ══════════════════════════════════════ */
        gsap.to('#lsfill', {
            width: '100%',
            duration: 1.3,
            ease: 'power2.inOut',
            onComplete() {
                setTimeout(() => {
                    $('ls').classList.add('hidden');
                    revealPage();
                }, 280);
            }
        });

        function revealPage() {
            const page = $('mainPage');
            page.style.opacity = '1';

            const tl = gsap.timeline();
            tl.from('.panel-l > *:not(.blob)', {
                    y: 28,
                    opacity: 0,
                    duration: .65,
                    stagger: .11,
                    ease: 'power3.out'
                })
                .from('#lcard', {
                    y: 40,
                    opacity: 0,
                    duration: .75,
                    ease: 'power3.out'
                }, '-=.55')
                .from('#lcard > *', {
                    y: 18,
                    opacity: 0,
                    duration: .5,
                    stagger: .065,
                    ease: 'power2.out'
                }, '-=.5');

            // Blob floats
            gsap.to('.blob-1', {
                x: 22,
                y: 18,
                duration: 9,
                repeat: -1,
                yoyo: true,
                ease: 'sine.inOut'
            });
            gsap.to('.blob-2', {
                x: -16,
                y: -14,
                duration: 11,
                repeat: -1,
                yoyo: true,
                ease: 'sine.inOut'
            });

            // Auto-show Laravel field errors
            ['email', 'password'].forEach(f => {
                const t = $(`ferr-${f}-txt`);
                if (t?.textContent.trim()) setErr(f, t.textContent.trim());
            });
        }

        /* ══════════════════════════════════════
           PASSWORD TOGGLE
        ══════════════════════════════════════ */
        $('pwBtn').addEventListener('click', () => {
            const inp = $('password');
            const icon = $('pwIco');
            const show = inp.type === 'password';
            inp.type = show ? 'text' : 'password';
            icon.className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
            gsap.fromTo($('pwBtn'), {
                scale: .8
            }, {
                scale: 1,
                duration: .22,
                ease: 'back.out'
            });
            inp.focus();
        });

        /* ══════════════════════════════════════
           FORGOT PASSWORD
        ══════════════════════════════════════ */
        $('forgotLink').addEventListener('click', e => {
            e.preventDefault();
            showAlert('info', 'Silakan hubungi administrator IT untuk mereset password Anda.');
        });

        /* ══════════════════════════════════════
           INPUT INTERACTIONS
        ══════════════════════════════════════ */
        ['email', 'password'].forEach(f => {
            $(f)?.addEventListener('input', () => clearErr(f));
            $(f)?.addEventListener('focus', () => gsap.to($(`fw-${f}`), {
                scale: 1.012,
                duration: .18,
                ease: 'power2.out'
            }));
            $(f)?.addEventListener('blur', () => gsap.to($(`fw-${f}`), {
                scale: 1,
                duration: .18,
                ease: 'power2.out'
            }));
        });

        /* ══════════════════════════════════════
           FORM SUBMIT — AJAX
        ══════════════════════════════════════ */
        $('loginForm').addEventListener('submit', async e => {
            e.preventDefault();

            // Clear previous state
            clearErr('email');
            clearErr('password');
            closeAlert();

            const email = $('email').value.trim();
            const pass = $('password').value;

            // Client validation
            let hasErr = false;
            if (!email) {
                setErr('email', 'Email wajib diisi.');
                hasErr = true;
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                setErr('email', 'Format email tidak valid.');
                hasErr = true;
            }
            if (!pass) {
                setErr('password', 'Password wajib diisi.');
                hasErr = true;
            } else if (pass.length < 6) {
                setErr('password', 'Password minimal 6 karakter.');
                hasErr = true;
            }

            if (hasErr) {
                shakeCard();
                return;
            }

            setLoading(true);

            try {
                const res = await fetch($('loginForm').action, {
                    method: 'POST',
                    body: new FormData($('loginForm')),
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrf(),
                        'Accept': 'application/json'
                    }
                });

                // Handle 419 CSRF expired
                if (res.status === 419) {
                    showAlert('warning', 'Sesi berakhir. Halaman akan direfresh...');
                    shakeCard();
                    setTimeout(() => window.location.reload(), 2200);
                    setLoading(false);
                    return;
                }

                const data = await res.json();

                if (res.ok && data.success) {
                    showAlert('success', data.message || 'Login berhasil! Mengalihkan...');
                    gsap.to('#lcard', {
                        scale: .98,
                        duration: .12,
                        yoyo: true,
                        repeat: 1
                    });
                    setTimeout(() => {
                        window.location.href = data.redirect || '/admin/dashboard';
                    }, 800);
                    return; // keep button loading until redirect
                }

                // Server-side validation errors
                if (data.errors) {
                    if (data.errors.email) setErr('email', data.errors.email[0]);
                    if (data.errors.password) setErr('password', data.errors.password[0]);
                }
                showAlert('danger', data.message || 'Email atau password salah.');
                shakeCard();
                setLoading(false);

            } catch (err) {
                showAlert('danger', 'Gagal terhubung ke server. Periksa koneksi Anda.');
                shakeCard();
                setLoading(false);
            }
        });

        /* ══════════════════════════════════════
           KEYBOARD SHORTCUTS
        ══════════════════════════════════════ */
        document.addEventListener('keydown', e => {
            // Ctrl/Cmd+Enter = submit
            if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
                $('loginForm').dispatchEvent(new Event('submit', {
                    cancelable: true,
                    bubbles: true
                }));
            }
            // Escape = tutup alert
            if (e.key === 'Escape') closeAlert();
        });
    </script>
</body>

</html>
