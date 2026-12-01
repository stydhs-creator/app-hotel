<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Reservasi Hotel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/hotel-ui.css') }}" rel="stylesheet">
</head>
<body class="login-shell">
    <div class="container-fluid p-0">
        <div class="row g-0 min-vh-100">
            <!-- Left Hospitality Brand Panel -->
            <div class="col-lg-6 d-none d-lg-flex login-brand-panel flex-column justify-content-between p-5">
                <div class="d-flex align-items-center gap-3">
                    <span class="brand-icon" style="width:44px;height:44px;font-size:1.3rem;">
                        <i class="bi bi-buildings-fill"></i>
                    </span>
                    <div>
                        <div class="fw-bold fs-5 text-white">HotelApp</div>
                        <div class="small text-secondary">Front Desk &amp; Reservation System</div>
                    </div>
                </div>

                <div class="my-auto py-4" style="max-width: 480px;">
                    <span class="badge rounded-pill px-3 py-2 mb-3" style="background: rgba(245, 158, 11, 0.16); color: #fbbf24; font-size: 0.76rem;">
                        <i class="bi bi-stars me-1"></i> Manajemen Operasional Terpadu
                    </span>
                    <h1 class="display-6 fw-bold text-white mb-3" style="letter-spacing: -0.03em;">
                        Kelola reservasi, kamar, dan tamu dalam satu sistem cepat.
                    </h1>
                    <p class="text-slate-300 mb-4" style="color: #94a3b8; line-height: 1.65;">
                        Pantau ketersediaan kamar secara real-time, proses check-in dan check-out lebih efisien, serta akses laporan operasional dengan mudah.
                    </p>

                    <div class="d-flex flex-column gap-3">
                        <div class="login-feature-item">
                            <div class="login-feature-icon">
                                <i class="bi bi-calendar2-check"></i>
                            </div>
                            <div>
                                <div class="fw-semibold text-white small">Alur Check-In &amp; Check-Out Instan</div>
                                <div class="small" style="color:#94a3b8;">Status kamar otomatis terbarui saat tamu masuk maupun keluar.</div>
                            </div>
                        </div>
                        <div class="login-feature-item">
                            <div class="login-feature-icon">
                                <i class="bi bi-bar-chart-line"></i>
                            </div>
                            <div>
                                <div class="fw-semibold text-white small">Monitoring Okupansi &amp; Laporan API</div>
                                <div class="small" style="color:#94a3b8;">Ringkasan pendapatan dan tingkat hunian kamar tersaji rapi.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="small" style="color: #64748b;">
                </div>
            </div>

            <!-- Right Login Form Panel -->
            <div class="col-lg-6 d-flex align-items-center justify-content-center p-4 p-sm-5">
                <div class="w-100" style="max-width: 430px;">
                    <div class="d-flex d-lg-none align-items-center justify-content-center gap-2 mb-4">
                        <span class="brand-icon">
                            <i class="bi bi-buildings-fill"></i>
                        </span>
                        <span class="fw-bold fs-4">HotelApp</span>
                    </div>

                    <div class="hotel-card p-4 p-sm-5">
                        <div class="mb-4">
                            <h3 class="fw-bold mb-1" style="letter-spacing: -0.02em;">Selamat Datang</h3>
                            <p class="text-muted small mb-0">Masuk menggunakan akun admin atau petugas hotel</p>
                        </div>

                        @if($errors->any())
                            <div class="alert alert-danger hotel-alert py-2 px-3 small d-flex align-items-center gap-2 mb-3">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                <span>{{ $errors->first() }}</span>
                            </div>
                        @endif

                        <form action="{{ route('login.post') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label" for="emailInput">Alamat Email</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 text-muted" style="border-radius: 10px 0 0 10px;">
                                        <i class="bi bi-envelope"></i>
                                    </span>
                                    <input type="email" id="emailInput" name="email" class="form-control border-start-0" style="border-radius: 0 10px 10px 0;" value="{{ old('email') }}" placeholder="admin@hotel.test" required autofocus>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="passwordInput">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 text-muted" style="border-radius: 10px 0 0 10px;">
                                        <i class="bi bi-lock"></i>
                                    </span>
                                    <input type="password" id="passwordInput" name="password" class="form-control border-start-0 border-end-0" placeholder="••••••••" required>
                                    <button class="btn btn-light border border-start-0 text-muted" type="button" id="togglePasswordBtn" style="border-radius: 0 10px 10px 0;" title="Tampilkan Password">
                                        <i class="bi bi-eye" id="togglePasswordIcon"></i>
                                    </button>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-2">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Sistem
                            </button>
                        </form>

                        <hr class="my-4">

                        <div class="small">
                            <div class="text-muted fw-semibold mb-2">Akun Demo (klik untuk mengisi):</div>
                            <div class="d-flex flex-column gap-2">
                                <button type="button" class="btn btn-light border text-start btn-sm d-flex justify-content-between align-items-center fill-demo-btn" data-email="admin@hotel.test" data-password="password">
                                    <span><strong class="text-dark">Admin:</strong> <code class="font-mono-code">admin@hotel.test</code></span>
                                    <span class="badge bg-primary-subtle text-primary">Isi</span>
                                </button>
                                <button type="button" class="btn btn-light border text-start btn-sm d-flex justify-content-between align-items-center fill-demo-btn" data-email="petugas@hotel.test" data-password="password">
                                    <span><strong class="text-dark">Petugas:</strong> <code class="font-mono-code">petugas@hotel.test</code></span>
                                    <span class="badge bg-secondary-subtle text-secondary">Isi</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const toggleBtn = document.getElementById('togglePasswordBtn');
            const passwordInput = document.getElementById('passwordInput');
            const toggleIcon = document.getElementById('togglePasswordIcon');
            const emailInput = document.getElementById('emailInput');

            if (toggleBtn && passwordInput) {
                toggleBtn.addEventListener('click', function () {
                    const isPassword = passwordInput.type === 'password';
                    passwordInput.type = isPassword ? 'text' : 'password';
                    toggleIcon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
                });
            }

            document.querySelectorAll('.fill-demo-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    emailInput.value = btn.dataset.email;
                    passwordInput.value = btn.dataset.password;
                    emailInput.focus();
                });
            });
        })();
    </script>
</body>
</html>
