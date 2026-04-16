<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Rokid Brasil – Óculos de IA')</title>
    <meta name="description" content="@yield('description', 'Compre os óculos de inteligência artificial Rokid no Brasil. AR Lite, Max Pro e Station 2 com entrega em todo o país.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:        #0a0a0f;
            --bg2:       #111118;
            --bg3:       #1a1a24;
            --border:    rgba(255,255,255,.08);
            --accent:    #7c6aff;
            --accent2:   #a78bfa;
            --text:      #f0f0f5;
            --muted:     #888;
            --radius:    12px;
        }

        body { background: var(--bg); color: var(--text); font-family: 'Inter', sans-serif; line-height: 1.6; }
        a { color: inherit; text-decoration: none; }

        /* ── NAV ─────────────────────────────────────────── */
        nav {
            position: sticky; top: 0; z-index: 100;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 5%; height: 68px;
            background: rgba(10,10,15,.85);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
        }
        .nav-logo { font-size: 1.4rem; font-weight: 800; letter-spacing: .04em; }
        .nav-logo span { color: var(--accent2); }
        .nav-links { display: flex; gap: 2rem; align-items: center; }
        .nav-links a { font-size: .9rem; color: var(--muted); transition: color .2s; }
        .nav-links a:hover, .nav-links a.active { color: var(--text); }
        .nav-btn {
            background: var(--accent); color: #fff;
            padding: .45rem 1.2rem; border-radius: 8px;
            font-size: .85rem; font-weight: 600;
            transition: background .2s, transform .15s;
        }
        .nav-btn:hover { background: var(--accent2); transform: translateY(-1px); }

        /* ── FOOTER ─────────────────────────────────────── */
        footer {
            border-top: 1px solid var(--border);
            padding: 3rem 5%;
            display: flex; flex-wrap: wrap; gap: 2rem;
            justify-content: space-between; align-items: center;
            color: var(--muted); font-size: .85rem;
        }
        footer .footer-links { display: flex; gap: 1.5rem; }
        footer .footer-links a:hover { color: var(--text); }

        /* ── BUTTONS ─────────────────────────────────────── */
        .btn-primary {
            display: inline-block;
            background: var(--accent); color: #fff;
            padding: .75rem 2rem; border-radius: var(--radius);
            font-weight: 700; font-size: 1rem; border: none; cursor: pointer;
            transition: background .2s, transform .15s;
        }
        .btn-primary:hover { background: var(--accent2); transform: translateY(-2px); }
        .btn-outline {
            display: inline-block;
            border: 1px solid var(--accent); color: var(--accent2);
            padding: .7rem 1.8rem; border-radius: var(--radius);
            font-weight: 600; font-size: .95rem; background: transparent; cursor: pointer;
            transition: background .2s;
        }
        .btn-outline:hover { background: rgba(124,106,255,.12); }

        /* ── FORMS ─────────────────────────────────────── */
        .form-group { margin-bottom: 1.2rem; }
        .form-group label { display: block; font-size: .85rem; color: var(--muted); margin-bottom: .4rem; }
        .form-control {
            width: 100%; padding: .7rem 1rem;
            background: var(--bg3); border: 1px solid var(--border);
            border-radius: 8px; color: var(--text); font-size: .95rem;
            transition: border-color .2s;
        }
        .form-control:focus { outline: none; border-color: var(--accent); }
        .invalid-feedback { color: #f87171; font-size: .8rem; margin-top: .3rem; }

        /* ── ALERTS ─────────────────────────────────────── */
        .alert-error {
            background: rgba(239,68,68,.1); border: 1px solid rgba(239,68,68,.3);
            color: #fca5a5; border-radius: 8px; padding: .8rem 1rem; margin-bottom: 1rem;
        }

        /* ── CONTAINER ────────────────────────────────── */
        .container { max-width: 1200px; margin: 0 auto; padding: 0 5%; }
        .section { padding: 5rem 0; }
    </style>
    @stack('styles')
</head>
<body>

<nav>
    <a href="{{ route('home') }}" class="nav-logo">ROKID<span>.</span>BR</a>
    <div class="nav-links">
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Produtos</a>
        <a href="{{ route('tracking.index') }}" class="{{ request()->routeIs('tracking.*') ? 'active' : '' }}">Rastrear Pedido</a>
        <a href="{{ route('checkout.show') }}" class="nav-btn">Comprar Agora</a>
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer>
    <div>
        <div class="nav-logo" style="margin-bottom:.5rem">ROKID<span style="color:var(--accent2)">.</span>BR</div>
        <div>© {{ date('Y') }} Rokid Brasil. Todos os direitos reservados.</div>
    </div>
    <div class="footer-links">
        <a href="{{ route('home') }}">Produtos</a>
        <a href="{{ route('tracking.index') }}">Rastrear Pedido</a>
        <a href="#">Suporte</a>
        <a href="#">Política de Privacidade</a>
    </div>
</footer>

@stack('scripts')
</body>
</html>
