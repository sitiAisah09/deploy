<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login - Sistem Mail Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background: #f3f3f3;
        }
        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-logo {
            display: flex;
            gap: 10px; /* logo di atas, teks di bawah */
            align-items: center;
            justify-content: center;
            margin-bottom: 30px;
        }
        .login-logo img {
            height: 50px; /* ukuran logo */
            background: transparent; /* pastikan transparan */
        }
        .company-name {
            margin-top: 10px;
            font-size: 1.4rem;
            font-weight: 500;
            color: #000000; /* hitam */
            text-align: center;
        }
        .login-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
            padding: 40px 32px 30px 32px;
            width: 100%;
            max-width: 420px;
            margin: auto;
            position: relative;
        }
        .login-card h2 {
            font-size: 1.4rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 20px;
            color: #222;
        }
        .form-label {
            font-weight: 500;
            font-size: 0.95rem;
            color: #222;
        }
        .form-control {
            border-radius: 6px;
            font-size: 0.98rem;
            padding: 10px 40px 10px 12px; /* space untuk icon mata */
            margin-bottom: 16px;
        }
        .password-wrapper {
            position: relative;
        }
        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #666;
            font-size: 1.1rem;
        }
        .btn-login {
            background: #2563eb;
            color: #fff;
            font-weight: 600;
            border-radius: 6px;
            padding: 10px 0;
            width: 100%;
            border: none;
            margin-top: 8px;
            transition: background 0.2s;
        }
        .btn-login:hover {
            background: #1e40af;
        }
        .forgot-link {
            display: block;
            text-align: center;
            font-size: 0.95rem;
            color: #2563eb;
            text-decoration: none;
            margin-top: 10px;
        }
        .forgot-link:hover {
            text-decoration: underline;
        }
        .error-message {
            color: #dc3545;
            font-size: 0.88rem;
            margin-bottom: 8px;
        }
        @media (max-width: 576px) {
            .login-card {
                padding: 24px 16px 18px 16px;
                max-width: 95%;
            }
            .company-name {
                font-size: 1.2rem; /* biar pas di layar kecil */
            }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div>
            <!-- Logo + Nama PT di bawahnya -->
            <div class="login-logo">
                <img src="logo-owl-transparent.png" alt="Logo Median Talenta Raya">
                <span class="company-name">PT Median Talenta Raya</span>
            </div>

            <div class="login-card">
                <h2>Sign In</h2>
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <label for="email" class="form-label">Email</label>
                    <input
                        type="email"
                        class="form-control @error('email') is-invalid @enderror"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                    >
                    @error('email')
                        <div class="error-message">{{ $message }}</div>
                    @enderror

                    <label for="password" class="form-label">Password</label>
                    <div class="password-wrapper">
                        <input
                            type="password"
                            class="form-control @error('password') is-invalid @enderror"
                            id="password"
                            name="password"
                            required
                        >
                        <i class="fa fa-eye toggle-password" id="toggleIcon" onclick="togglePassword()"></i>
                    </div>
                    @error('password')
                        <div class="error-message">{{ $message }}</div>
                    @enderror

                    <button type="submit" class="btn-login">Sign In</button>
                    <a href="{{ route('password.request') }}" class="forgot-link">Forgot your password?</a>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
    <script>
        function togglePassword() {
            var passwordInput = document.getElementById('password');
            var icon = document.getElementById('toggleIcon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>
