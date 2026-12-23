<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: #f4f6f9;
        }

        .login-shell {
            min-height: 100vh;
        }

        .sidebar {
            min-height: 100vh;
            background: #31291f;
        }

        .login-card {
            max-width: 520px;
            border: 2px solid #e5e5e5;
            border-radius: 10px;
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row login-shell">
        <aside class="col-md-2 sidebar p-3 text-white">
            <h5 class="text-center mb-4">Selangor Public Feedback</h5>
            <a href="{{ route('home') }}" class="d-block p-2 mb-2 rounded text-white text-decoration-none">
                Dashboard
            </a>
            <a href="{{ route('login') }}" class="d-block p-2 rounded text-white text-decoration-none bg-warning text-dark">
                Admin login
            </a>
        </aside>

        <main class="col-md-10 d-flex align-items-center justify-content-center p-4">
            <div class="card login-card w-100">
                <div class="card-header bg-danger text-white fs-4 fw-bold">
                    Admin login
                </div>
                <div class="card-body p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.submit') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold">Email</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                class="form-control @error('email') is-invalid @enderror"
                                placeholder="admin@example.com"
                                required
                                autofocus
                            >
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-bold">Password</label>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                class="form-control @error('password') is-invalid @enderror"
                                required
                            >
                        </div>

                        <div class="form-check mb-3">
                            <input
                                id="remember"
                                name="remember"
                                type="checkbox"
                                value="1"
                                class="form-check-input"
                            >
                            <label for="remember" class="form-check-label">Remember me</label>
                        </div>

                        <button type="submit" class="btn btn-danger px-4">Log in</button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>
</body>
</html>
