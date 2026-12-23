<!DOCTYPE html>
<html>
<head>
    <title>Selangor Public Feedback</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        body {
            background: #f4f6f9;
        }

        .stat-card {
            border: 2px solid #e5e5e5;
            border-radius: 10px;
            background: white;
            min-height: 120px;
        }

        .stat-total {
            border-left: 7px solid #d97706;
        }

        .stat-positive {
            border-left: 7px solid #f97316;
        }

        .stat-neutral {
            border-left: 7px solid #a3a3a3;
        }

        .stat-negative {
            border-left: 7px solid #dc2626;
        }

        .sidebar {
            min-height: 100vh;
            background: #31291f;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
        }

        .sidebar .active {
            background: #f97316;
            border-radius: 6px;
        }
    </style>
</head>

<body>
<div class="container-fluid">
    <div class="row">
        <aside class="col-md-2 sidebar p-3">
            <h5 class="text-white text-center mb-4">
                Selangor Public Feedback
            </h5>

            <a href="{{ route('dashboard') }}"
               class="d-block p-2 active mb-2">
                Dashboard
            </a>

            <a href="{{ route('import.facebook') }}"
               class="d-block p-2 mb-2">
                Import Facebook
            </a>

            <a href="{{ route('comments.index') }}"
               class="d-block p-2 mb-2">
                Comments
            </a>

            <a href="#" class="d-block p-2 mb-2">
                Import YouTube
            </a>

            <a href="#" class="d-block p-2 mb-2">
                Import TikTok
            </a>

            <a href="#" class="d-block p-2 mb-2">
                Cleanup
            </a>

            @auth
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="btn btn-outline-light w-100">
                        Log out
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="d-block p-2 mb-2">
                    Admin login
                </a>
            @endauth
        </aside>

        <main class="col-md-10 p-4">
            <h2>Selangor Public Feedback</h2>

            <div class="row g-3 mt-3">
                <div class="col-md-2">
                    <div class="stat-card stat-total p-3">
                        <h6>Total comments</h6>
                        <h1>{{ $total }}</h1>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="stat-card stat-positive p-3">
                        <h6>Positive</h6>
                        <h1>{{ $positive }}</h1>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="stat-card stat-neutral p-3">
                        <h6>Neutral</h6>
                        <h1>{{ $neutral }}</h1>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="stat-card stat-negative p-3">
                        <h6>Negative</h6>
                        <h1>{{ $negative }}</h1>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="stat-card p-3">
                        <h6>Unlabelled</h6>
                        <h1>{{ $unlabelled }}</h1>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header bg-dark text-white">
                            Overall sentiment
                        </div>

                        <div class="card-body">
                            <p>
                                The chart can use Chart.js or ApexCharts.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header bg-dark text-white">
                            Sentiment by post category
                        </div>

                        <div class="card-body">
                            @forelse ($categoryCounts as $category => $count)
                                <div class="mb-2">
                                    <strong>{{ $category }}</strong>
                                    — {{ $count }} comments
                                </div>
                            @empty
                                <p>No category data available.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
</body>
</html>
