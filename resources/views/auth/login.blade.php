<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login | Hajra Medical Complex</title>
    <link rel="stylesheet" href="{{ asset('assets/vendors/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}" />
    <style>
        :root {
            --c-dark: #0b4f4a;
            --c-main: #0f766e;
            --c-light: #14b8a6;
            --c-sky: #0ea5e9;
        }

        /* Animated gradient background */
        .login-bg {
            position: relative;
            overflow: hidden;
            min-height: 100vh;
            background: linear-gradient(120deg, var(--c-dark), var(--c-main), var(--c-light), var(--c-sky));
            background-size: 300% 300%;
            animation: gradientShift 14s ease infinite;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Floating bubbles */
        .bubble {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, .12);
            animation: floatUp 14s ease-in-out infinite;
        }
        .bubble.b1 { width: 220px; height: 220px; left: -60px; top: 12%; animation-duration: 16s; }
        .bubble.b2 { width: 140px; height: 140px; right: 8%; top: 8%; animation-duration: 12s; animation-delay: -4s; }
        .bubble.b3 { width: 300px; height: 300px; right: -90px; bottom: -80px; animation-duration: 18s; animation-delay: -8s; }
        .bubble.b4 { width: 90px; height: 90px; left: 14%; bottom: 10%; animation-duration: 10s; animation-delay: -2s; }

        @keyframes floatUp {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-28px) scale(1.06); }
        }

        /* ECG heartbeat line */
        .ecg {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 14%;
            width: 100%;
            height: 120px;
            opacity: .35;
            pointer-events: none;
        }
        .ecg path {
            fill: none;
            stroke: #fff;
            stroke-width: 3;
            stroke-linecap: round;
            stroke-linejoin: round;
            stroke-dasharray: 1;
            stroke-dashoffset: 1;
            animation: ecgDraw 5s linear infinite;
        }

        @keyframes ecgDraw {
            0% { stroke-dashoffset: 1; }
            50% { stroke-dashoffset: 0; }
            100% { stroke-dashoffset: -1; }
        }

        .login-bg .row { position: relative; z-index: 2; }

        /* Card */
        .login-card {
            border-radius: 20px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, .25);
            background: rgba(255, 255, 255, .97);
            animation: cardIn .8s cubic-bezier(.2, .8, .2, 1) both;
        }

        @keyframes cardIn {
            from { opacity: 0; transform: translateY(40px) scale(.97); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .login-card .reveal {
            opacity: 0;
            animation: fadeUp .6s ease forwards;
        }
        .login-card .reveal:nth-child(1) { animation-delay: .35s; }
        .login-card .reveal:nth-child(2) { animation-delay: .5s; }
        .login-card .reveal:nth-child(3) { animation-delay: .65s; }
        .login-card .reveal:nth-child(4) { animation-delay: .8s; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Icon with pulse rings */
        .login-icon {
            position: relative;
            width: 76px;
            height: 76px;
            line-height: 76px;
            font-size: 40px;
            border-radius: 50%;
            color: #fff;
            background: linear-gradient(135deg, var(--c-main), var(--c-light));
            display: inline-block;
        }
        .login-icon i { display: inline-block; animation: heartbeat 1.6s ease-in-out infinite; }
        .login-icon::before,
        .login-icon::after {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: 50%;
            border: 2px solid var(--c-light);
            animation: ring 2.4s ease-out infinite;
        }
        .login-icon::after { animation-delay: 1.2s; }

        @keyframes heartbeat {
            0%, 100% { transform: scale(1); }
            15% { transform: scale(1.18); }
            30% { transform: scale(1); }
            45% { transform: scale(1.12); }
        }
        @keyframes ring {
            0% { transform: scale(1); opacity: .7; }
            100% { transform: scale(1.7); opacity: 0; }
        }

        .login-title { color: var(--c-dark); font-weight: 700; }

        /* Inputs */
        .login-card .form-control {
            border: 1.5px solid #dbe5e4;
            border-radius: 10px;
            transition: border-color .2s, box-shadow .2s, transform .2s;
        }
        .login-card .form-control:focus {
            border-color: var(--c-light);
            box-shadow: 0 0 0 4px rgba(20, 184, 166, .18);
            transform: translateY(-1px);
        }
        .pw-wrap { position: relative; }
        .pw-wrap .form-control { padding-right: 48px; }
        .pw-toggle {
            position: absolute;
            right: 6px;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: #7b8a89;
            font-size: 20px;
            padding: 6px 10px;
            cursor: pointer;
        }
        .pw-toggle:hover { color: var(--c-main); }

        /* Button */
        .btn-login {
            border: 0;
            border-radius: 10px;
            color: #fff;
            letter-spacing: .08em;
            background: linear-gradient(135deg, var(--c-main), var(--c-light));
            background-size: 200% 200%;
            transition: transform .2s, box-shadow .2s, background-position .4s;
        }
        .btn-login:hover {
            color: #fff;
            transform: translateY(-2px);
            background-position: 100% 0;
            box-shadow: 0 10px 24px rgba(15, 118, 110, .4);
        }
        .btn-login:active { transform: translateY(0); }
        .btn-login[disabled] { opacity: .8; cursor: wait; }
        .btn-login .spinner {
            display: none;
            width: 18px;
            height: 18px;
            margin-right: 8px;
            border: 2px solid rgba(255, 255, 255, .5);
            border-top-color: #fff;
            border-radius: 50%;
            vertical-align: -3px;
            animation: spin .7s linear infinite;
        }
        .btn-login.loading .spinner { display: inline-block; }
        @keyframes spin { to { transform: rotate(360deg); } }

        .form-check-input:checked { background-color: var(--c-main); border-color: var(--c-main); }

        /* Respect "reduce motion" */
        @media (prefers-reduced-motion: reduce) {
            .login-bg, .bubble, .ecg path, .login-card, .login-card .reveal,
            .login-icon i, .login-icon::before, .login-icon::after {
                animation: none !important;
            }
            .login-card .reveal { opacity: 1; }
            .ecg path { stroke-dashoffset: 0; }
        }
    </style>
</head>

<body>
    <div class="container-scroller">
        <div class="container-fluid page-body-wrapper full-page-wrapper">
            <div class="content-wrapper d-flex align-items-center auth login-bg">

                <span class="bubble b1"></span>
                <span class="bubble b2"></span>
                <span class="bubble b3"></span>
                <span class="bubble b4"></span>

                <svg class="ecg" viewBox="0 0 1200 120" preserveAspectRatio="none" aria-hidden="true">
                    <path pathLength="1" d="M0 60 H180 L210 60 L235 15 L265 105 L290 35 L310 60 H560 L590 60 L615 15 L645 105 L670 35 L690 60 H940 L970 60 L995 15 L1025 105 L1050 35 L1070 60 H1200" />
                </svg>

                <div class="row flex-grow w-100">
                    <div class="col-lg-4 col-md-6 col-sm-10 mx-auto">
                        <div class="auth-form-light text-left p-5 login-card">

                            <div class="text-center mb-4 reveal">
                                <span class="login-icon"><i class="mdi mdi-heart-pulse"></i></span>
                                <h4 class="mt-4 mb-1 login-title">Hajra Medical Complex</h4>
                                <h6 class="font-weight-light mb-0">Sign in to continue</h6>
                            </div>

                            @if (session('status'))
                                <div class="alert alert-success">{{ session('status') }}</div>
                            @endif

                            <form class="pt-2" method="POST" action="{{ route('login') }}" id="login-form">
                                @csrf

                                <div class="form-group reveal">
                                    <label for="email">Email</label>
                                    <input type="email" id="email" name="email"
                                        class="form-control form-control-lg @error('email') is-invalid @enderror"
                                        value="{{ old('email') }}" placeholder="name@example.com"
                                        required autofocus autocomplete="username">
                                    @error('email')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group reveal">
                                    <label for="password">Password</label>
                                    <div class="pw-wrap">
                                        <input type="password" id="password" name="password"
                                            class="form-control form-control-lg @error('password') is-invalid @enderror"
                                            placeholder="Password" required autocomplete="current-password">
                                        <button type="button" class="pw-toggle" id="pw-toggle" aria-label="Show password">
                                            <i class="mdi mdi-eye-outline"></i>
                                        </button>
                                    </div>
                                    @error('password')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="my-3 reveal">
                                    <div class="form-check">
                                        <label class="form-check-label text-muted">
                                            <input type="checkbox" class="form-check-input" name="remember" id="remember_me">
                                            Keep me signed in
                                            <i class="input-helper"></i>
                                        </label>
                                    </div>
                                </div>

                                <div class="mt-3 d-grid gap-2 reveal">
                                    <button type="submit" class="btn btn-block btn-lg font-weight-medium btn-login" id="login-btn">
                                        <span class="spinner"></span><span id="login-text">SIGN IN</span>
                                    </button>
                                    <p class="text-center text-muted mt-3 mb-0 small">
                                        Forgot your password? Ask the admin to reset it.
                                    </p>
                                </div>
                            </form>
                        </div>
                        <p class="text-center text-white mt-3 mb-0 small">
                            Adda Jhal, Faisalabad Road, Jaranwala &middot; 0313-6530553
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/vendors/js/vendor.bundle.base.js') }}"></script>
    <script src="{{ asset('assets/js/off-canvas.js') }}"></script>
    <script src="{{ asset('assets/js/misc.js') }}"></script>
    <script>
        // Show / hide password
        document.getElementById('pw-toggle').addEventListener('click', function () {
            var input = document.getElementById('password');
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            this.querySelector('i').className = show ? 'mdi mdi-eye-off-outline' : 'mdi mdi-eye-outline';
        });

        // Loading state on submit (prevents double clicks)
        document.getElementById('login-form').addEventListener('submit', function () {
            var btn = document.getElementById('login-btn');
            btn.classList.add('loading');
            btn.setAttribute('disabled', 'disabled');
            document.getElementById('login-text').textContent = 'SIGNING IN...';
        });
    </script>
</body>

</html>