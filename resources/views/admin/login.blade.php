<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Login Admin — PsyCare UM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; background: linear-gradient(135deg, #fff0f3 0%, #ffe4ec 50%, #ffd6e8 100%); }
        .login-card { border: none; border-radius: 1rem; box-shadow: 0 0.5rem 2rem rgba(245, 100, 169, 0.15); }
        .brand { color: #d63384; font-weight: 700; letter-spacing: -0.02em; }
    </style>
</head>
<body class="d-flex align-items-center py-4 py-md-5">
    <div class="container px-3 px-sm-4">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-md-8 col-lg-5 col-xl-4">
                <div class="card login-card">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <h1 class="h3 brand mb-1">PsyCare UM</h1>
                            <p class="text-muted small mb-0">Masuk ke panel admin</p>
                        </div>

                        @if (session('failed'))
                            <div class="alert alert-danger py-2 small">{{ session('failed') }}</div>
                        @endif
                        @if (session('success'))
                            <div class="alert alert-success py-2 small">{{ session('success') }}</div>
                        @endif

                        <form method="post" action="{{ route('admin.login.store') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}"
                                    class="form-control @error('email') is-invalid @enderror" required autofocus autocomplete="username">
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-4">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" name="password" id="password"
                                    class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password">
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-2" style="background-color:#d63384;border-color:#d63384;">
                                Masuk
                            </button>
                        </form>

                        <p class="text-center text-muted small mt-4 mb-0">
                            <a href="{{ url('/') }}" class="text-decoration-none">← Kembali ke beranda</a>
                        </p>
                    </div>
                </div>
               
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
