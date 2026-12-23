<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Selangor Public Feedback</title>
    <style>
        :root {
            --amber: #f59e0b;
            --amber-strong: #d97706;
            --ink: #111827;
            --muted: #6b7280;
            --panel: #ffffff;
            --panel-soft: #f9fafb;
            --line: #e5e7eb;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            color: var(--ink);
            background:
                radial-gradient(circle at 82% 18%, rgba(245, 158, 11, 0.10), transparent 24rem),
                linear-gradient(145deg, #ffffff 0%, #f8fafc 62%, #f3f4f6 100%);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
        }
        a { color: inherit; text-decoration: none; }
        .shell { min-height: 100vh; display: grid; grid-template-columns: 248px 1fr; }
        .sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            padding: 0 16px 16px;
            border-right: 1px solid var(--line);
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(18px);
            display: flex;
            flex-direction: column;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            height: 70px;
            margin: 0 -16px 18px;
            padding: 0 26px;
            border-bottom: 1px solid var(--line);
            font-size: 15px;
            font-weight: 800;
            letter-spacing: -0.01em;
        }
        .guest-navigation { flex: 1; }
        .brand-mark {
            width: 28px;
            height: 28px;
            display: grid;
            place-items: center;
            border-radius: 8px;
            background: linear-gradient(135deg, #fbbf24, #d97706);
            color: #18181b;
            font-size: 13px;
        }
        .nav-label {
            margin: 18px 10px 8px;
            color: #71717a;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.12em;
        }
        .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 4px 0;
            min-height: 42px;
            padding: 10px 12px;
            border-radius: 8px;
            color: #6b7280;
            font-size: 14px;
            font-weight: 650;
        }
        .nav-link:hover { background: #f9fafb; color: #111827; }
        .nav-link.active {
            background: #fff7e8;
            color: #111827;
            box-shadow: inset 3px 0 0 var(--amber);
        }
        .nav-icon {
            width: 18px;
            height: 18px;
            display: grid;
            place-items: center;
            color: var(--amber);
            font-size: 14px;
        }
        .login-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 44px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            color: #92400e;
            background: #fff;
            font-weight: 750;
        }
        .login-link:hover { border-color: #f59e0b; background: #fff7e8; }
        main {
            min-width: 0;
            display: flex;
            align-items: center;
            min-height: 100vh;
            padding: 64px clamp(36px, 7vw, 110px);
        }
        .hero { max-width: 900px; }
        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 24px;
            color: #fbbf24;
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.16em;
        }
        .eyebrow::before {
            content: "";
            width: 28px;
            height: 2px;
            background: var(--amber);
        }
        h1 {
            max-width: 820px;
            margin: 0;
            font-size: clamp(52px, 7vw, 92px);
            line-height: 0.98;
            letter-spacing: -0.065em;
        }
        .accent { color: #fbbf24; }
        .subtitle {
            max-width: 650px;
            margin: 28px 0 36px;
            color: #6b7280;
            font-size: clamp(18px, 2vw, 23px);
            line-height: 1.55;
        }
        .actions { display: flex; gap: 12px; }
        .button {
            height: 48px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 0 20px;
            border-radius: 9px;
            font-weight: 800;
        }
        .button-primary { color: #ffffff; background: #111827; }
        .button-primary:hover { background: #fbbf24; }
        .button-secondary { border: 1px solid var(--line); background: #ffffff; color: #374151; }
        .button-secondary:hover { border-color: rgba(245, 158, 11, 0.5); }
        .mobile-menu { display: none; }
        @media (max-width: 780px) {
            .shell { display: block; }
            .sidebar { position: relative; width: 100%; height: auto; border-right: 0; border-bottom: 1px solid var(--line); }
            .brand { margin: 0 0 12px; }
            .nav-label { display: none; }
            .sidebar nav { display: flex; gap: 6px; }
            .nav-link { flex: 1; justify-content: center; }
            .login-link { position: static; width: 100%; margin-top: 10px; }
            main { min-height: calc(100vh - 180px); padding: 52px 24px; }
            h1 { font-size: clamp(46px, 14vw, 68px); }
        }
    </style>
</head>
<body>
<div class="shell">
    <aside class="sidebar">
        <a class="brand" href="{{ route('home') }}">
            <span class="brand-mark">SP</span>
            <span>Selangor Public Feedback</span>
        </a>
        <div class="nav-label">Menu</div>
        <nav class="guest-navigation">
            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                <span class="nav-icon">⌂</span>
                Homepage
            </a>
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <span class="nav-icon">▦</span>
                Dashboard
            </a>
        </nav>
        <a class="login-link" href="/admin/login">
            <span>↗</span>
            Login as Admin
        </a>
    </aside>
    <main>
        <section class="hero">
            <div class="eyebrow">Public sentiment platform</div>
            <h1>Selangor <span class="accent">Public Feedback</span></h1>
            <p class="subtitle">
                View public feedback analysis, sentiment trends, and category insights from imported Facebook comments.
            </p>
            <div class="actions">
                <a class="button button-primary" href="{{ route('dashboard') }}">View dashboard →</a>
                <a class="button button-secondary" href="/admin/login">Admin login</a>
            </div>
        </section>
    </main>
</div>
</body>
</html>
