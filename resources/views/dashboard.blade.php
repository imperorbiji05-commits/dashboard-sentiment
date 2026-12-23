<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Public Dashboard</title>
    <style>
        :root {
            --amber: #f59e0b;
            --amber-dark: #d97706;
            --positive: #22c55e;
            --neutral: #94a3b8;
            --negative: #dc2626;
            --line: #e5e7eb;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background:
                radial-gradient(circle at 82% 18%, rgba(245, 158, 11, 0.08), transparent 24rem),
                linear-gradient(145deg, #ffffff 0%, #f8fafc 62%, #f3f4f6 100%);
            color: #111827;
            font-family: Inter, ui-sans-serif, system-ui, sans-serif;
        }
        a { color: inherit; text-decoration: none; }
        .shell { min-height: 100vh; display: grid; grid-template-columns: 248px 1fr; }
        .sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            padding: 0 16px 16px;
            border-right: 1px solid #e5e7eb;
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
            padding: 0 26px;
            margin: 0 -16px 18px;
            border-bottom: 1px solid #e5e7eb;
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
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            color: #92400e;
            background: #fff;
            font-weight: 750;
        }
        main { min-width: 0; padding: 34px 38px 48px; }
        .heading { display: flex; align-items: end; justify-content: space-between; margin-bottom: 24px; }
        h1 { margin: 0; font-size: 32px; letter-spacing: -0.04em; }
        .status { color: #6b7280; font-size: 13px; }
        .stats { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 14px; margin-bottom: 18px; }
        .stat { min-height: 118px; padding: 18px; border: 1px solid var(--line); border-radius: 12px; background: #fff; box-shadow: 0 4px 16px rgba(17,24,39,0.04); }
        .stat-accent { height: 4px; width: 38px; border-radius: 99px; margin-bottom: 14px; background: #d1d5db; }
        .stat.positive .stat-accent { background: var(--positive); }
        .stat.neutral .stat-accent { background: var(--neutral); }
        .stat.negative .stat-accent { background: var(--negative); }
        .stat.total .stat-accent { background: var(--amber); }
        .stat-label { color: #6b7280; font-size: 13px; font-weight: 700; }
        .stat-value { margin-top: 7px; font-size: 34px; line-height: 1; letter-spacing: -0.05em; }
        .grid { display: grid; grid-template-columns: 360px 1fr; gap: 18px; }
        .card { border: 1px solid var(--line); border-radius: 12px; background: #fff; box-shadow: 0 4px 16px rgba(17,24,39,0.04); }
        .card-header { display: flex; align-items: center; justify-content: space-between; min-height: 58px; padding: 0 20px; border-bottom: 1px solid var(--line); }
        .card-header h2 { margin: 0; font-size: 16px; }
        .card-body { padding: 20px; }
        .donut-wrap { display: flex; align-items: center; justify-content: center; min-height: 280px; }
        .donut {
            --p-positive: {{ $total ? round($positive / $total * 100) : 0 }};
            --p-neutral: {{ $total ? round($neutral / $total * 100) : 0 }};
            --p-negative: {{ $total ? round($negative / $total * 100) : 0 }};
            width: 210px;
            height: 210px;
            border-radius: 50%;
            background: conic-gradient(
                var(--positive) 0 calc(var(--p-positive) * 1%),
                var(--neutral) calc(var(--p-positive) * 1%) calc((var(--p-positive) + var(--p-neutral)) * 1%),
                var(--negative) calc((var(--p-positive) + var(--p-neutral)) * 1%) 100%
            );
            position: relative;
        }
        .donut::after { content: "{{ $total }}"; position: absolute; inset: 48px; display: grid; place-items: center; border-radius: 50%; background: #fff; font-size: 30px; font-weight: 850; }
        .legend { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-top: 12px; }
        .legend-item { text-align: center; color: #6b7280; font-size: 12px; }
        .legend-dot { display: inline-block; width: 8px; height: 8px; border-radius: 50%; margin-right: 5px; }
        .category-row { display: grid; grid-template-columns: 210px 1fr; align-items: center; gap: 14px; padding: 14px 0; border-bottom: 1px solid #f0f1f3; }
        .category-row:last-child { border-bottom: 0; }
        .category-name { font-size: 13px; font-weight: 800; }
        .category-comment-count { margin-top: 5px; color: #6b7280; font-size: 12px; }
        .guest-category-details { display: grid; gap: 8px; }
        .guest-category-badges { display: flex; flex-wrap: wrap; gap: 6px; }
        .guest-category-badge { display: inline-flex; align-items: center; gap: 6px; min-height: 28px; padding: 4px 9px; border-radius: 999px; font-size: 12px; font-weight: 700; }
        .guest-category-badge strong { min-width: 20px; height: 20px; display: inline-grid; place-items: center; border-radius: 999px; background: rgba(255,255,255,.75); font-size: 11px; }
        .guest-positive { color: #166534; background: #dcfce7; }
        .guest-neutral { color: #475569; background: #e2e8f0; }
        .guest-negative { color: #991b1b; background: #fee2e2; }
        .stack { height: 18px; display: flex; overflow: hidden; border-radius: 999px; background: #f3f4f6; }
        .segment { min-width: 0; }
        .segment.positive { background: var(--positive); }
        .segment.neutral { background: var(--neutral); }
        .segment.negative { background: var(--negative); }
        .category-total { text-align: right; color: #6b7280; font-size: 13px; font-weight: 800; }
        @media (max-width: 1100px) { .stats { grid-template-columns: repeat(3, 1fr); } .grid { grid-template-columns: 1fr; } }
        @media (max-width: 760px) {
            .shell { display: block; }
            .sidebar { position: relative; height: auto; }
            .brand { margin-bottom: 12px; }
            .sidebar nav { display: flex; gap: 6px; }
            .nav-link { flex: 1; justify-content: center; }
            .nav-label { display: none; }
            .login-link { position: static; margin-top: 10px; }
            main { padding: 24px 16px; }
            .stats { grid-template-columns: repeat(2, 1fr); }
            .category-row { grid-template-columns: 1fr; gap: 8px; }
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
            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}"><span class="nav-icon">⌂</span>Homepage</a>
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><span class="nav-icon">▦</span>Dashboard</a>
        </nav>
        <a class="login-link" href="/admin/login"><span>↗</span>Login as Admin</a>
    </aside>
    <main>
        <div class="heading">
            <h1>Public Feedback Dashboard</h1>
            <span class="status">{{ $total }} comments analysed</span>
        </div>
        <section class="stats">
            <div class="stat total"><div class="stat-accent"></div><div class="stat-label">Total comments</div><div class="stat-value">{{ $total }}</div></div>
            <div class="stat positive"><div class="stat-accent"></div><div class="stat-label">Positive</div><div class="stat-value">{{ $positive }}</div></div>
            <div class="stat neutral"><div class="stat-accent"></div><div class="stat-label">Neutral</div><div class="stat-value">{{ $neutral }}</div></div>
            <div class="stat negative"><div class="stat-accent"></div><div class="stat-label">Negative</div><div class="stat-value">{{ $negative }}</div></div>
            <div class="stat"><div class="stat-accent"></div><div class="stat-label">Unlabelled</div><div class="stat-value">{{ $unlabelled }}</div></div>
        </section>
        <section class="grid">
            <div class="card">
                <div class="card-header"><h2>Overall sentiment</h2></div>
                <div class="card-body">
                    <div class="donut-wrap"><div class="donut"></div></div>
                    <div class="legend">
                        <div class="legend-item"><span class="legend-dot" style="background:var(--positive)"></span>Positive {{ $positive }}</div>
                        <div class="legend-item"><span class="legend-dot" style="background:var(--neutral)"></span>Neutral {{ $neutral }}</div>
                        <div class="legend-item"><span class="legend-dot" style="background:var(--negative)"></span>Negative {{ $negative }}</div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header"><h2>Sentiment by post category</h2></div>
                <div class="card-body">
                    @forelse ($categoryCounts as $category => $counts)
                        @php
                            $categoryTotal = $counts['total'];
                        @endphp
                        <div class="category-row">
                            <div>
                                <div class="category-name">{{ $category }}</div>
                                <div class="category-comment-count">{{ $categoryTotal }} comments</div>
                            </div>
                            <div class="guest-category-details">
                                <div class="stack">
                                    @foreach (['positive', 'neutral', 'negative'] as $sentiment)
                                        @php $width = $categoryTotal ? ($counts[$sentiment] / $categoryTotal * 100) : 0; @endphp
                                        <div class="segment {{ $sentiment }}" style="width: {{ $width }}%"></div>
                                    @endforeach
                                </div>
                                <div class="guest-category-badges">
                                    <span class="guest-category-badge guest-positive">Positive <strong>{{ $counts['positive'] }}</strong></span>
                                    <span class="guest-category-badge guest-neutral">Neutral <strong>{{ $counts['neutral'] }}</strong></span>
                                    <span class="guest-category-badge guest-negative">Negative <strong>{{ $counts['negative'] }}</strong></span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p style="color:#6b7280">No category data available.</p>
                    @endforelse
                </div>
            </div>
        </section>
    </main>
</div>
</body>
</html>
