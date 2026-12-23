<x-filament-panels::page>
    <div class="admin-dashboard">
        <div class="admin-dashboard-heading">
            <div>
                <p class="admin-dashboard-eyebrow">Analytics overview</p>
                <h1>Public Feedback Dashboard</h1>
            </div>
            <span class="admin-dashboard-status">{{ $total }} comments analysed</span>
        </div>

        <section class="admin-dashboard-stats">
            <article class="admin-stat admin-stat-total">
                <div class="admin-stat-accent"></div>
                <p>Total comments</p>
                <strong>{{ $total }}</strong>
            </article>
            <article class="admin-stat admin-stat-positive">
                <div class="admin-stat-accent"></div>
                <p>Positive</p>
                <strong>{{ $positive }}</strong>
            </article>
            <article class="admin-stat admin-stat-neutral">
                <div class="admin-stat-accent"></div>
                <p>Neutral</p>
                <strong>{{ $neutral }}</strong>
            </article>
            <article class="admin-stat admin-stat-negative">
                <div class="admin-stat-accent"></div>
                <p>Negative</p>
                <strong>{{ $negative }}</strong>
            </article>
            <article class="admin-stat">
                <div class="admin-stat-accent"></div>
                <p>Unlabelled</p>
                <strong>{{ $unlabelled }}</strong>
            </article>
        </section>

        <section class="admin-dashboard-grid">
            <article class="admin-dashboard-card">
                <header>
                    <h2>Overall sentiment</h2>
                </header>
                <div class="admin-dashboard-card-body">
                    @php
                        $positivePercent = $total ? round($positive / $total * 100) : 0;
                        $neutralPercent = $total ? round($neutral / $total * 100) : 0;
                    @endphp
                    <div class="admin-donut-wrap">
                        <div class="admin-donut"
                            style="--positive-percent: {{ $positivePercent }}%; --neutral-percent: {{ $neutralPercent }}%; --total-label: '{{ $total }}';">
                        </div>
                    </div>
                    <div class="admin-donut-legend">
                        <span><i class="dot positive"></i>Positive {{ $positive }}</span>
                        <span><i class="dot neutral"></i>Neutral {{ $neutral }}</span>
                        <span><i class="dot negative"></i>Negative {{ $negative }}</span>
                    </div>
                </div>
            </article>

            <article class="admin-dashboard-card">
                <header>
                    <h2>Sentiment by post category</h2>
                </header>
                <div class="admin-dashboard-card-body">
                    @forelse ($categoryCounts as $category => $counts)
                        @php $categoryTotal = $counts['total']; @endphp
                        <div class="admin-category-row">
                            <div>
                                <strong>{{ $category }}</strong>
                                <span class="admin-category-total-inline">{{ $categoryTotal }} comments</span>
                            </div>
                            <div class="admin-category-details">
                                <div class="admin-category-stack">
                                    @foreach (['positive', 'neutral', 'negative'] as $sentiment)
                                        @php $width = $categoryTotal ? ($counts[$sentiment] / $categoryTotal * 100) : 0; @endphp
                                        <span class="segment {{ $sentiment }}" style="width: {{ $width }}%"></span>
                                    @endforeach
                                </div>
                                <div class="admin-category-badges">
                                    <span class="category-badge positive-badge">Positive <strong>{{ $counts['positive'] }}</strong></span>
                                    <span class="category-badge neutral-badge">Neutral <strong>{{ $counts['neutral'] }}</strong></span>
                                    <span class="category-badge negative-badge">Negative <strong>{{ $counts['negative'] }}</strong></span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="admin-empty">No category data available.</p>
                    @endforelse
                </div>
            </article>
        </section>

        <article class="admin-dashboard-card admin-ai-card">
            <header>
                <div class="admin-ai-heading">
                    <span class="admin-ai-icon">AI</span>
                    <div>
                        <h2>AI Analysis</h2>
                        <p>{{ $aiConfigured ? 'Generated using Gemini' : 'Local summary' }}</p>
                    </div>
                </div>
            </header>
            <div class="admin-dashboard-card-body admin-ai-body">
                {{ $aiAnalysis }}
            </div>
        </article>
    </div>

    <style>
        .admin-dashboard { width: 100%; }
        .admin-dashboard-heading { display: flex; align-items: flex-end; justify-content: space-between; margin-bottom: 22px; }
        .admin-dashboard-heading h1 { margin: 3px 0 0; font-size: 30px; line-height: 1.1; letter-spacing: -0.04em; color: rgb(17 24 39); }
        .dark .admin-dashboard-heading h1 { color: rgb(243 244 246); }
        .admin-dashboard-eyebrow { margin: 0; color: #d97706; font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.12em; }
        .admin-dashboard-status { color: rgb(107 114 128); font-size: 13px; }
        .admin-dashboard-stats { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 14px; margin-bottom: 18px; }
        .admin-stat { min-height: 118px; padding: 18px; border: 1px solid rgb(229 231 235); border-radius: 12px; background: #fff; box-shadow: 0 4px 16px rgb(17 24 39 / 0.04); }
        .dark .admin-stat { border-color: rgb(55 65 81); background: rgb(24 24 27); }
        .admin-stat-accent { width: 38px; height: 4px; margin-bottom: 14px; border-radius: 999px; background: rgb(209 213 219); }
        .admin-stat-total .admin-stat-accent { background: #f59e0b; }
        .admin-stat-positive .admin-stat-accent { background: #22c55e; }
        .admin-stat-neutral .admin-stat-accent { background: #94a3b8; }
        .admin-stat-negative .admin-stat-accent { background: #dc2626; }
        .admin-stat p { margin: 0; color: rgb(107 114 128); font-size: 13px; font-weight: 700; }
        .admin-stat strong { display: block; margin-top: 7px; color: rgb(17 24 39); font-size: 34px; line-height: 1; letter-spacing: -0.05em; }
        .dark .admin-stat strong { color: rgb(243 244 246); }
        .admin-dashboard-grid { display: grid; grid-template-columns: 360px minmax(0, 1fr); gap: 18px; }
        .admin-dashboard-card { overflow: hidden; border: 1px solid rgb(229 231 235); border-radius: 12px; background: #fff; box-shadow: 0 4px 16px rgb(17 24 39 / 0.04); }
        .dark .admin-dashboard-card { border-color: rgb(55 65 81); background: rgb(24 24 27); }
        .admin-dashboard-card header { min-height: 58px; display: flex; align-items: center; padding: 0 20px; border-bottom: 1px solid rgb(229 231 235); }
        .dark .admin-dashboard-card header { border-bottom-color: rgb(55 65 81); }
        .admin-dashboard-card header h2 { margin: 0; font-size: 16px; color: rgb(17 24 39); }
        .dark .admin-dashboard-card header h2 { color: rgb(243 244 246); }
        .admin-dashboard-card-body { padding: 20px; }
        .admin-donut-wrap { min-height: 280px; display: flex; align-items: center; justify-content: center; }
        .admin-donut {
            width: 210px;
            height: 210px;
            position: relative;
            border-radius: 50%;
            background: conic-gradient(
                #22c55e 0 var(--positive-percent),
                #94a3b8 var(--positive-percent) calc(var(--positive-percent) + var(--neutral-percent)),
                #dc2626 calc(var(--positive-percent) + var(--neutral-percent)) 100%
            );
        }
        .admin-donut::after {
            content: var(--total-label);
            position: absolute;
            inset: 48px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #fff;
            color: rgb(17 24 39);
            font-size: 30px;
            font-weight: 850;
        }
        .dark .admin-donut::after { background: rgb(24 24 27); color: rgb(243 244 246); }
        .admin-donut-legend { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-top: 12px; color: rgb(107 114 128); font-size: 12px; text-align: center; }
        .dot { width: 8px; height: 8px; display: inline-block; margin-right: 5px; border-radius: 50%; }
        .dot.positive { background: #22c55e; }
        .dot.neutral { background: #94a3b8; }
        .dot.negative { background: #dc2626; }
        .admin-category-row { display: grid; grid-template-columns: 210px minmax(0, 1fr); align-items: center; gap: 18px; min-height: 82px; border-bottom: 1px solid rgb(243 244 246); }
        .dark .admin-category-row { border-bottom-color: rgb(55 65 81); }
        .admin-category-row:last-child { border-bottom: 0; }
        .admin-category-row strong { color: rgb(31 41 55); font-size: 13px; }
        .dark .admin-category-row strong { color: rgb(229 231 235); }
        .admin-category-stack { height: 18px; display: flex; overflow: hidden; border-radius: 999px; background: rgb(243 244 246); }
        .admin-category-stack .segment.positive { background: #22c55e; }
        .admin-category-stack .segment.neutral { background: #94a3b8; }
        .admin-category-stack .segment.negative { background: #dc2626; }
        .admin-category-details { display: grid; gap: 8px; }
        .admin-category-badges { display: flex; flex-wrap: wrap; gap: 6px; }
        .category-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            min-height: 28px;
            padding: 4px 9px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }
        .category-badge strong {
            min-width: 20px;
            height: 20px;
            display: inline-grid;
            place-items: center;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.75);
            font-size: 11px;
        }
        .positive-badge { color: #166534; background: #dcfce7; }
        .neutral-badge { color: #475569; background: #e2e8f0; }
        .negative-badge { color: #991b1b; background: #fee2e2; }
        .admin-category-total-inline { display: block; margin-top: 5px; color: rgb(107 114 128); font-size: 12px; }
        .admin-empty { color: rgb(107 114 128); }
        .admin-ai-card { margin-top: 18px; }
        .admin-ai-heading { display: flex; align-items: center; gap: 10px; }
        .admin-ai-heading p { margin: 2px 0 0; color: rgb(107 114 128); font-size: 12px; }
        .admin-ai-icon {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 10px;
            background: linear-gradient(135deg, #fbbf24, #d97706);
            color: #1f2937;
            font-size: 12px;
            font-weight: 900;
        }
        .admin-ai-body {
            min-height: 92px;
            color: rgb(55 65 81);
            font-size: 15px;
            line-height: 1.75;
        }
        @media (max-width: 1100px) {
            .admin-dashboard-stats { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .admin-dashboard-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 700px) {
            .admin-dashboard-heading { align-items: flex-start; flex-direction: column; gap: 10px; }
            .admin-dashboard-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .admin-category-row { grid-template-columns: 1fr; gap: 8px; padding: 12px 0; }
            .admin-category-total { text-align: left; }
        }
    </style>
</x-filament-panels::page>
