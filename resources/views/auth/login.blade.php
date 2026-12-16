<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - SportField</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #101d35, #1d4260, #172033);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            padding: 38px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 55px rgba(0,0,0,.25);
            animation: fadeIn .6s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .brand-icon {
            width: 75px;
            height: 75px;
            background: #e6f7ef;
            color: #16a36a;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            margin: 0 auto 15px;
        }

        .brand {
            color: #16a36a;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .brand-description {
            color: #8490a3;
            font-size: 13px;
        }

        .login-title {
            color: #172033;
            font-weight: 700;
        }

        .form-label {
            font-weight: 600;
            color: #26344d;
            font-size: 14px;
        }

        .form-control {
            padding: 12px 14px;
            border-radius: 9px;
            border-color: #dce2ec;
        }

        .form-control:focus {
            border-color: #16a36a;
            box-shadow: 0 0 0 .2rem rgba(22,163,106,.12);
        }

        .input-group-text {
            background: #f7f9fc;
            border-color: #dce2ec;
            color: #718096;
        }

        .password-toggle {
            cursor: pointer;
            user-select: none;
        }

        .password-toggle:hover {
            color: #16a36a;
        }

        .btn-login {
            background: #16a36a;
            color: white;
            border: none;
            padding: 13px;
            font-weight: bold;
            border-radius: 9px;
            transition: .2s;
        }

        .btn-login:hover {
            background: #128353;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(22,163,106,.2);
        }

        .security-info {
            background: #f2faf6;
            border-radius: 9px;
            padding: 12px;
            font-size: 12px;
            color: #397b5c;
        }

        .footer-text {
            color: #9aa4b2;
            font-size: 12px;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 28px 22px;
            }
        }
    </style>
</head>

<body>

<div class="login-card">
    
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-1"></i>
        {{ session('success') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>
@endif
    <!-- Brand -->
    <div class="text-center mb-4">

        <div class="brand-icon">
            <i class="bi bi-dribbble"></i>
        </div>

        <h2 class="brand mb-1">SPORTFIELD</h2>

        <p class="brand-description mb-0">
            Sistem Informasi Manajemen Lapangan Olahraga
        </p>

        <hr class="my-4">

        <h5 class="login-title">Login Administrator</h5>

        <p class="text-muted small mb-0">
            Silakan masuk untuk mengelola data lapangan.
        </p>

    </div>

    <!-- Session Error -->
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle me-1"></i>
            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Validation Error -->
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle me-1"></i>
            {{ $errors->first() }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Login Form -->
    <form action="{{ route('login.process') }}" method="POST">

        @csrf

        <!-- Username -->
        <div class="mb-3">

            <label class="form-label">
                Username
            </label>

            <div class="input-group">

                <span class="input-group-text">
                    <i class="bi bi-person"></i>
                </span>

                <input
                    type="text"
                    name="username"
                    class="form-control @error('username') is-invalid @enderror"
                    placeholder="Masukkan username"
                    value="{{ old('username') }}"
                    autocomplete="username"
                    required
                    autofocus
                >

            </div>

            @error('username')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror

        </div>

        <!-- Password -->
        <div class="mb-4">

            <label class="form-label">
                Password
            </label>

            <div class="input-group">

                <span class="input-group-text">
                    <i class="bi bi-lock"></i>
                </span>

                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required
                >

                <span class="input-group-text password-toggle"
                      onclick="togglePassword()"
                      title="Tampilkan password">
                    <i class="bi bi-eye" id="eyeIcon"></i>
                </span>

            </div>

            @error('password')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror

        </div>

        <!-- Button -->
        <button type="submit" class="btn btn-login w-100">
            <i class="bi bi-box-arrow-in-right me-2"></i>
            Login Sekarang
        </button>

    </form>

    <!-- Security Info -->
    <div class="security-info mt-4">
        <i class="bi bi-shield-lock-fill me-1"></i>
        Halaman ini khusus untuk administrator SportField.
        Jaga kerahasiaan akun Anda.
    </div>

    <!-- Footer -->
    <div class="text-center mt-4 footer-text">
        &copy; {{ date('Y') }} SportField. All Rights Reserved.
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        if (password.type === 'password') {
            password.type = 'text';
            eyeIcon.classList.remove('bi-eye');
            eyeIcon.classList.add('bi-eye-slash');
        } else {
            password.type = 'password';
            eyeIcon.classList.remove('bi-eye-slash');
            eyeIcon.classList.add('bi-eye');
        }
    }
</script>

</body>
</html>
