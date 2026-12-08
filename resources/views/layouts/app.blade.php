<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dark" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SMH Gym Center')</title>
    <script>
        (function () {
            const savedTheme = localStorage.getItem('smh_theme') || 'dark';
            document.documentElement.setAttribute('data-theme', savedTheme);
            document.documentElement.setAttribute('data-bs-theme', savedTheme);
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        :root,
        [data-theme="dark"] {
            --bg-base: #07090d;
            --bg-elevated: #0f131b;
            --bg-glass: rgba(15, 19, 27, 0.86);
            --bg-subtle: #161c28;
            --text-main: #f4f1ea;
            --text-muted: #9ca3af;
            --border-color: rgba(212, 175, 55, 0.22);
            --border-soft: rgba(255, 255, 255, 0.08);
            --gold: #d4af37;
            --gold-bright: #f3d27a;
            --gold-deep: #9f7918;
            --gold-soft: rgba(212, 175, 55, 0.14);
            --gym-accent: #d4af37;
            --gym-coral: #f87171;
            --nav-bg: rgba(7, 9, 13, 0.88);
            --shadow-card: 0 22px 55px rgba(0, 0, 0, 0.55);
            --chart-grid: rgba(255, 255, 255, 0.08);
            --chart-text: #cbd5e1;
        }

        [data-theme="light"] {
            --bg-base: #f7f4ed;
            --bg-elevated: #ffffff;
            --bg-glass: rgba(255, 255, 255, 0.92);
            --bg-subtle: #efeae0;
            --text-main: #14171f;
            --text-muted: #5b6372;
            --border-color: rgba(176, 132, 24, 0.24);
            --border-soft: rgba(20, 23, 31, 0.08);
            --gold: #b88918;
            --gold-bright: #d4af37;
            --gold-deep: #8a6409;
            --gold-soft: rgba(184, 137, 24, 0.12);
            --gym-accent: #b88918;
            --gym-coral: #dc2626;
            --nav-bg: rgba(255, 255, 255, 0.9);
            --shadow-card: 0 18px 45px rgba(20, 23, 31, 0.08);
            --chart-grid: rgba(15, 23, 42, 0.08);
            --chart-text: #475569;
        }

        html { scroll-behavior: smooth; }

        body {
            background:
                radial-gradient(circle at 12% 6%, rgba(212, 175, 55, 0.11), transparent 34%),
                radial-gradient(circle at 88% 2%, rgba(243, 210, 122, 0.08), transparent 28%),
                var(--bg-base);
            color: var(--text-main);
            font-family: "Plus Jakarta Sans", system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        main.container { flex: 1 0 auto; }

        h1, h2, .font-luxury {
            letter-spacing: -0.02em;
        }

        .navbar-gym {
            position: sticky;
            top: 0;
            z-index: 1030;
            background: var(--nav-bg);
            border-bottom: 1px solid var(--border-color);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.22);
            backdrop-filter: blur(18px);
        }

        .navbar-gym .navbar-brand,
        .navbar-gym .nav-link {
            color: var(--text-main);
        }

        .navbar-gym .nav-link:hover,
        .navbar-gym .nav-link:focus {
            color: var(--gold-bright);
        }

        .brand-badge {
            width: 36px;
            height: 36px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--gold-bright), var(--gold-deep));
            color: #090b10;
            font-weight: 800;
            font-size: 0.85rem;
            margin-right: 8px;
            box-shadow: 0 8px 20px rgba(212, 175, 55, 0.28);
        }

        .theme-toggle-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.42rem 0.9rem;
            border-radius: 999px;
            border: 1px solid var(--border-color);
            background: var(--bg-subtle);
            color: var(--text-main);
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .theme-toggle-btn:hover {
            border-color: var(--gold-bright);
            color: var(--gold-bright);
            transform: translateY(-1px);
        }

        .page-title {
            margin: 28px 0 20px;
            font-weight: 800;
            color: var(--text-main);
        }

        .text-gym {
            color: var(--gold-bright) !important;
        }

        .text-muted {
            color: var(--text-muted) !important;
        }

        .card {
            border: 1px solid var(--border-color);
            border-radius: 24px;
            box-shadow: var(--shadow-card);
            overflow: hidden;
            background: var(--bg-glass);
            color: var(--text-main);
            backdrop-filter: blur(12px);
        }

        .card-header {
            background: var(--bg-subtle);
            border-bottom: 1px solid var(--border-color);
            font-weight: 700;
            padding: 1rem 1.25rem;
            color: var(--text-main);
        }

        .card-body { padding: 1.35rem; }

        .btn, .form-control, .form-select, .alert, .badge, .dropdown-menu {
            border-radius: 999px;
        }

        .dropdown-menu {
            border-radius: 18px;
            background: var(--bg-elevated);
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-card);
        }

        .alert { border-radius: 18px; }
        textarea.form-control { border-radius: 20px; }

        .form-control, .form-select {
            background-color: var(--bg-subtle);
            border: 1px solid var(--border-soft);
            color: var(--text-main);
            padding: 0.72rem 1rem;
        }

        .form-control:focus, .form-select:focus {
            background-color: var(--bg-subtle);
            color: var(--text-main);
            border-color: var(--gold);
            box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.18);
        }

        .form-control:disabled {
            opacity: 0.75;
            background-color: var(--bg-subtle);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--gold-bright), var(--gold));
            border: 1px solid rgba(243, 210, 122, 0.45);
            color: #090b10 !important;
            font-weight: 700;
            box-shadow: 0 10px 24px rgba(212, 175, 55, 0.22);
        }

        .btn-success:hover, .btn-success:focus {
            background: linear-gradient(135deg, #fbe29c, var(--gold-bright));
            color: #090b10 !important;
            transform: translateY(-1px);
        }

        .bg-success {
            background: linear-gradient(135deg, var(--gold-bright), var(--gold)) !important;
            color: #090b10 !important;
        }

        .btn-primary {
            background: linear-gradient(135deg, #1e293b, #0f172a);
            border: 1px solid var(--border-color);
            color: var(--gold-bright);
            font-weight: 600;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #273549, #151f33);
            border-color: var(--gold-bright);
            color: #fff;
        }

        .btn-outline-success {
            color: var(--gold-bright);
            border-color: var(--border-color);
            background: var(--gold-soft);
            font-weight: 600;
        }

        .btn-outline-success:hover {
            background: linear-gradient(135deg, var(--gold-bright), var(--gold));
            border-color: transparent;
            color: #090b10;
        }

        .btn-outline-adaptive {
            color: var(--text-main);
            border: 1px solid var(--border-color);
            background: var(--bg-subtle);
            font-weight: 600;
        }

        .btn-outline-adaptive:hover {
            border-color: var(--gold-bright);
            color: var(--gold-bright);
        }

        .metric-card {
            background: linear-gradient(160deg, var(--bg-elevated), var(--bg-subtle));
        }

        .hero {
            min-height: 540px;
            background:
                linear-gradient(95deg, rgba(7, 9, 13, 0.95) 0%, rgba(7, 9, 13, 0.78) 55%, rgba(7, 9, 13, 0.55) 100%),
                url('https://images.unsplash.com/photo-1540497077202-7c8a3999166f?auto=format&fit=crop&w=1600&q=80');
            background-size: cover;
            background-position: center;
            color: #f8fafc;
            border-bottom: 1px solid var(--border-color);
            border-radius: 0 0 38px 38px;
        }

        .glass-panel {
            background: rgba(12, 15, 22, 0.72);
            border: 1px solid rgba(212, 175, 55, 0.3);
            border-radius: 26px;
            backdrop-filter: blur(16px);
            color: #f8fafc;
        }

        .table {
            --bs-table-bg: transparent;
            --bs-table-color: var(--text-main);
            --bs-table-striped-bg: var(--bg-subtle);
            --bs-table-hover-bg: var(--gold-soft);
            border-color: var(--border-soft);
        }

        .table > :not(caption) > * > * {
            vertical-align: middle;
            padding: 0.9rem 1rem;
        }

        .table thead th {
            color: var(--text-muted);
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            border-bottom: 1px solid var(--border-color);
        }

        .list-group-item {
            background: transparent;
            color: var(--text-main);
            border-color: var(--border-soft);
            padding: 1rem 1.25rem;
        }

        .rounded-panel {
            border-radius: 20px;
            border: 1px solid var(--border-color);
            background: var(--bg-subtle);
            color: var(--text-main);
        }

        .soft-pill {
            background: var(--gold-soft);
            color: var(--gold-bright);
            border: 1px solid var(--border-color);
        }

        .chart-box { min-height: 260px; position: relative; }

        .auth-shell { min-height: calc(100vh - 120px); display: flex; align-items: center; padding: 36px 0; }
        .auth-card { border-radius: 28px; overflow: hidden; }
        .auth-visual {
            min-height: 100%;
            background:
                linear-gradient(135deg, rgba(7, 9, 13, 0.94), rgba(159, 121, 24, 0.35)),
                url('https://images.unsplash.com/photo-1593079831268-3381b0db4a77?auto=format&fit=crop&w=1200&q=80');
            background-size: cover;
            background-position: center;
            color: #f8fafc;
        }

        .auth-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            border-radius: 999px;
            padding: 0.45rem 0.85rem;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(212, 175, 55, 0.35);
        }

        .auth-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--gold-bright), var(--gold-deep));
            color: #090b10;
            box-shadow: 0 12px 26px rgba(212, 175, 55, 0.25);
        }

        .auth-form-panel { padding: clamp(1.5rem, 4vw, 3rem); }

        .section-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            border-radius: 999px;
            padding: 0.42rem 0.9rem;
            background: var(--gold-soft);
            border: 1px solid var(--border-color);
            color: var(--gold-bright);
            font-weight: 700;
            font-size: 0.85rem;
        }

        .feature-band {
            border-radius: 28px;
            border: 1px solid var(--border-color);
            background:
                linear-gradient(135deg, rgba(7, 9, 13, 0.95), rgba(15, 19, 27, 0.85)),
                url('https://images.unsplash.com/photo-1571902943202-507ec2618e8f?auto=format&fit=crop&w=1400&q=80');
            background-size: cover;
            background-position: center;
            color: #f8fafc;
            overflow: hidden;
        }

        .story-media {
            min-height: 210px;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .story-media::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(7, 9, 13, 0.15), rgba(7, 9, 13, 0.65));
        }

        .play-button {
            position: absolute;
            z-index: 1;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 56px;
            height: 56px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--gold-bright), var(--gold-deep));
            color: #090b10;
            box-shadow: 0 14px 30px rgba(212, 175, 55, 0.35);
        }

        .filter-pill {
            border: 1px solid var(--border-color);
            background: var(--bg-subtle);
            color: var(--text-main);
            padding: 0.65rem 1.25rem;
            border-radius: 999px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .filter-pill.active,
        .filter-pill:hover {
            background: linear-gradient(135deg, var(--gold-bright), var(--gold));
            color: #090b10;
            border-color: transparent;
        }

        .lost-card .lost-photo {
            height: 165px;
            background-size: cover;
            background-position: center;
        }

        .site-footer {
            margin-top: 48px;
            border-top: 1px solid var(--border-color);
            border-radius: 32px 32px 0 0;
            background:
                radial-gradient(circle at 16% 18%, rgba(212, 175, 55, 0.12), transparent 30%),
                linear-gradient(135deg, #06080c, #0d1119);
            color: #e5e7eb;
        }

        .site-footer a { color: #e2e8f0; text-decoration: none; }
        .site-footer a:hover { color: var(--gold-bright); }

        .footer-logo {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--gold-bright), var(--gold-deep));
            color: #090b10;
            font-weight: 900;
        }

        .footer-social {
            width: 42px;
            height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            border: 1px solid rgba(212, 175, 55, 0.28);
            background: rgba(255, 255, 255, 0.04);
        }

        @media (max-width: 767.98px) {
            .hero { min-height: auto; padding: 1.5rem 0; border-radius: 0 0 26px 26px; }
            .card { border-radius: 20px; }
            .page-title { font-size: 1.45rem; }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-gym">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ url('/') }}">
                <span class="brand-badge">UIN</span>
                <span>SMH <span class="text-gym">Gym</span></span>
            </a>
            <div class="d-flex align-items-center gap-2 d-lg-none">
                <button type="button" class="theme-toggle-btn" data-theme-toggle aria-label="Ganti tema">
                    <i class="bi bi-moon-stars-fill" data-theme-icon></i>
                </button>
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1 mt-2 mt-lg-0">
                    @auth
                        @if(Auth::user()->isAdmin())
                            <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i> Admin</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('members.index') }}"><i class="bi bi-people"></i> Member</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('gym-stories.index') }}"><i class="bi bi-play-circle"></i> Story</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('visits.index') }}"><i class="bi bi-activity"></i> Check-in</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('lost-found.index') }}"><i class="bi bi-tools"></i> Pengaduan</a></li>
                        @else
                            <li class="nav-item"><a class="nav-link" href="{{ route('user.dashboard') }}"><i class="bi bi-house-heart"></i> Dashboard Saya</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('landing') }}#membership"><i class="bi bi-credit-card"></i> Membership</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('landing') }}#bmi"><i class="bi bi-calculator"></i> BMI</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('landing') }}#pengaduan"><i class="bi bi-tools"></i> Pengaduan</a></li>
                        @endif
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle text-gym"></i> {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><span class="dropdown-item-text small text-muted">{{ Auth::user()->email }}</span></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('auth.logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right"></i> Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                        <li class="nav-item"><a class="btn btn-success btn-sm px-3 my-1 my-lg-0" href="{{ route('auth.register.show') }}">Register</a></li>
                    @endauth
                    <li class="nav-item d-none d-lg-block ms-lg-2">
                        <button type="button" class="theme-toggle-btn" data-theme-toggle aria-label="Ganti tema">
                            <i class="bi bi-moon-stars-fill" data-theme-icon></i>
                            <span data-theme-label>Dark</span>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    @yield('hero')

    <main class="container pb-5">
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                <strong>Periksa kembali data:</strong>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @foreach (['success', 'error', 'warning'] as $message)
            @if(session($message))
                <div class="alert alert-{{ $message === 'error' ? 'danger' : $message }} alert-dismissible fade show mt-3" role="alert">
                    {{ session($message) }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        @endforeach

        @yield('content')
    </main>

    @yield('footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const applyTheme = (theme) => {
                document.documentElement.setAttribute('data-theme', theme);
                document.documentElement.setAttribute('data-bs-theme', theme);
                localStorage.setItem('smh_theme', theme);

                document.querySelectorAll('[data-theme-icon]').forEach((icon) => {
                    icon.className = theme === 'dark' ? 'bi bi-moon-stars-fill text-gym' : 'bi bi-sun-fill text-gym';
                });
                document.querySelectorAll('[data-theme-label]').forEach((label) => {
                    label.textContent = theme === 'dark' ? 'Dark' : 'Light';
                });

                window.dispatchEvent(new CustomEvent('smh:themechange', { detail: { theme } }));
            };

            applyTheme(localStorage.getItem('smh_theme') || 'dark');

            document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const current = document.documentElement.getAttribute('data-theme') || 'dark';
                    applyTheme(current === 'dark' ? 'light' : 'dark');
                });
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
