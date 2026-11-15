<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Reservasi Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h4 class="fw-bold text-center mb-1">Sistem Reservasi Hotel</h4>
                        <p class="text-muted text-center small mb-4">Silakan masuk menggunakan akun petugas atau admin</p>

                        @if($errors->any())
                            <div class="alert alert-danger py-2 small">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form action="{{ route('login.post') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="admin@hotel.test" required autofocus>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                            </div>
                            <button type="submit" class="btn btn-dark w-100">Masuk</button>
                        </form>

                        <hr class="my-4">
                        <div class="small text-muted">
                            <strong>Akun Demo:</strong><br>
                            Admin: <code>admin@hotel.test</code> / <code>password</code><br>
                            Petugas: <code>petugas@hotel.test</code> / <code>password</code>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>