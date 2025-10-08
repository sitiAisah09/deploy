<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #667eea, #764ba2);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .register-container {
            background: #ffffff;
            padding: 2.5rem 2rem;
            border-radius: 1rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 480px;
        }

        .register-title {
            text-align: center;
            font-size: 2rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 1rem;
        }

        label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
            display: block;
        }

        input, select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            font-size: 1rem;
            margin-bottom: 1.25rem;
            background: #fff;
            color: #111827;
            transition: 0.3s;
        }

        input:focus, select:focus {
            border-color: #6366f1;
            outline: none;
            box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.3);
        }

        .register-button {
            background: linear-gradient(to right, #6366f1, #7c3aed);
            color: white;
            font-weight: 600;
            border: none;
            border-radius: 0.5rem;
            padding: 0.75rem;
            width: 100%;
            cursor: pointer;
            transition: background 0.3s;
        }

        .register-button:hover {
            background: linear-gradient(to right, #7c3aed, #4f46e5);
        }

        .text-sm {
            font-size: 0.875rem;
            text-align: center;
            margin-top: 1rem;
        }

        .text-sm a {
            color: #6366f1;
            text-decoration: none;
        }

        .text-sm a:hover {
            text-decoration: underline;
        }

        .alert {
            color: red;
            font-size: 0.875rem;
            background-color: #f8d7da;
            border-color: #f5c6cb;
            padding: 0.75rem;
            border-radius: 0.5rem;
            margin-bottom: 1.25rem;
        }

        .alert ul {
            padding-left: 1.25rem;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-title">Daftar</div>

        <!-- Error messages -->
        @if ($errors->any())
            <div class="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <label for="name">Nama</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>

            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required>

            <label for="password">Password</label>
            <input id="password" type="password" name="password" required pattern=".{8,}" title="Password should be at least 8 characters">

            <label for="password_confirmation">Konfirmasi Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required>

            <label for="role">Role</label>
            <select id="role" name="role" required>
                <option value="superadmin">Super admin</option>
                <option value="admindepartemen">Admin departemen</option>
                <option value="karyawan">Karyawan</option>
            </select>

            <button type="submit" class="register-button">Register</button>
        </form>

        <div class="text-sm">
            Sudah punya akun? <a href="{{ route('login') }}">Login disini</a>
        </div>
    </div>
</body>
</html>
