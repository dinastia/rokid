<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Rokid Brasil – Óculos de IA')</title>
    <meta name="description" content="@yield('description', 'Compre os óculos de inteligência artificial Rokid no Brasil. Rokid AI Glasses Style com entrega em todo o país.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --accent:   #7c6aff;
            --accent2:  #a78bfa;
            --radius:   12px;
            --black:    #000000;
            --white:    #ffffff;
            --gray1:    #f5f5f5;
            --gray2:    #e8e8e8;
            --gray3:    #999999;
            --gray4:    #555555;
        }

        body { background: var(--white); color: var(--black); font-family: 'Inter', sans-serif; line-height: 1.6; }
        a { color: inherit; text-decoration: none; }

        /* ── NAV ─────────────────────────────────────────── */
        nav {
            position: sticky; top: 0; z-index: 100;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 5%; height: 64px;
            background: rgba(255,255,255,.92);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid #e8e8e8;
        }
        .nav-logo {
            font-size: 1.25rem; font-weight: 900; letter-spacing: .06em;
            color: var(--black);
        }
        .nav-logo span { color: var(--accent); }
        .nav-links { display: flex; gap: 2rem; align-items: center; }
        .nav-links a { font-size: .85rem; color: var(--gray4); transition: color .2s; font-weight: 500; }
        .nav-links a:hover, .nav-links a.active { color: var(--black); }
        .nav-btn {
            background: var(--black); color: var(--white);
            padding: .45rem 1.3rem; border-radius: 100px;
            font-size: .82rem; font-weight: 700;
            transition: background .2s, transform .15s;
            letter-spacing: .02em;
        }
        .nav-btn:hover { background: var(--accent); }
        .nav-btn.pre { background: var(--accent); }
        .nav-btn.pre:hover { background: #6454e8; }

        /* ── FOOTER ─────────────────────────────────────── */
        footer {
            background: var(--black); color: #aaa;
            padding: 3.5rem 5%;
            display: flex; flex-wrap: wrap; gap: 2rem;
            justify-content: space-between; align-items: center;
            font-size: .82rem;
        }
        .footer-logo { font-size: 1.1rem; font-weight: 900; color: var(--white); letter-spacing: .06em; margin-bottom: .4rem; }
        .footer-logo span { color: var(--accent2); }
        footer .footer-links { display: flex; gap: 1.5rem; flex-wrap: wrap; }
        footer .footer-links a:hover { color: var(--white); }

        /* ── BUTTONS ─────────────────────────────────────── */
        .btn-black {
            display: inline-block;
            background: var(--black); color: var(--white);
            padding: .8rem 2.2rem; border-radius: 100px;
            font-weight: 700; font-size: .95rem; border: none; cursor: pointer;
            transition: background .2s, transform .15s;
            letter-spacing: .02em;
        }
        .btn-black:hover { background: #222; transform: translateY(-1px); }
        .btn-white {
            display: inline-block;
            background: var(--white); color: var(--black);
            padding: .8rem 2.2rem; border-radius: 100px;
            font-weight: 700; font-size: .95rem; border: none; cursor: pointer;
            transition: background .2s, transform .15s;
            letter-spacing: .02em;
        }
        .btn-white:hover { background: #e8e8e8; transform: translateY(-1px); }
        .btn-outline-white {
            display: inline-block;
            border: 1.5px solid rgba(255,255,255,.5); color: var(--white);
            padding: .75rem 2rem; border-radius: 100px;
            font-weight: 600; font-size: .95rem; background: transparent; cursor: pointer;
            transition: border-color .2s, background .2s;
        }
        .btn-outline-white:hover { border-color: var(--white); background: rgba(255,255,255,.1); }
        .btn-outline-black {
            display: inline-block;
            border: 1.5px solid var(--black); color: var(--black);
            padding: .75rem 2rem; border-radius: 100px;
            font-weight: 600; font-size: .95rem; background: transparent; cursor: pointer;
            transition: background .2s;
        }
        .btn-outline-black:hover { background: rgba(0,0,0,.06); }

        /* ── FORMS ─────────────────────────────────────── */
        .form-group { margin-bottom: 1.2rem; }
        .form-group label { display: block; font-size: .82rem; color: var(--gray4); margin-bottom: .4rem; font-weight: 500; }
        .form-control {
            width: 100%; padding: .75rem 1rem;
            background: var(--gray1); border: 1px solid var(--gray2);
            border-radius: 10px; color: var(--black); font-size: .95rem;
            transition: border-color .2s;
        }
        .form-control:focus { outline: none; border-color: var(--black); background: var(--white); }
        .invalid-feedback { color: #e53e3e; font-size: .8rem; margin-top: .3rem; }
        .alert-error {
            background: #fff5f5; border: 1px solid #fed7d7;
            color: #c53030; border-radius: 10px; padding: .8rem 1rem; margin-bottom: 1rem;
        }

        /* ── UTILS ────────────────────────────────── */
        .container { max-width: 1200px; margin: 0 auto; padding: 0 5%; }
        .text-muted { color: var(--gray3); }
        .label-tag {
            display: inline-block;
            font-size: .72rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase;
            margin-bottom: .75rem;
        }
    </style>
    @stack('styles')
</head>
<body>

<nav>
    <a href="{{ route('home') }}" class="nav-logo">ROKID<span>.</span>BR</a>
    <div class="nav-links">
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Produto</a>
        <a href="{{ route('tracking.index') }}" class="{{ request()->routeIs('tracking.*') ? 'active' : '' }}">Rastrear Pedido</a>
        <a href="{{ route('preorder.show') }}" class="nav-btn pre {{ request()->routeIs('preorder.*') ? 'active' : '' }}">Pré-venda</a>
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer>
    <div>
        <div class="footer-logo">ROKID<span>.</span>BR</div>
        <div>© {{ date('Y') }} Rokid Brasil. Todos os direitos reservados.</div>
    </div>
    <div class="footer-links">
        <a href="{{ route('home') }}">Produto</a>
        <a href="{{ route('preorder.show') }}">Pré-venda</a>
        <a href="{{ route('tracking.index') }}">Rastrear Pedido</a>
        <a href="#">Suporte</a>
        <a href="#">Privacidade</a>
    </div>
</footer>

@stack('scripts')
</body>
</html>
