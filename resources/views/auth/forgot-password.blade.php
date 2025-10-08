{{-- resources/views/auth/forgot-password.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #fff;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            width: 300px;
            max-width: 92vw;
            text-align: center;
            box-shadow: 0px 6px 16px rgba(0,0,0,0.1);
            background: linear-gradient(135deg, #fbfbfcff, #f9f9faff);
            color: black;
        }
        .card h2 {
            margin-bottom: 10px;
            font-size: 18px;
        }
        .card p {
            font-size: 13px;
            margin-bottom: 14px;
            color: #0a0a0aff;
        }
        .input-box {
            width: 100%;
            padding: 9px;
            margin-bottom: 12px;
            border-radius: 6px;
            border: 1px solid #d1d1d1;
            outline: none;
            font-size: 14px;
        }
        .btn {
            width: 100%;
            padding: 9px;
            border: none;
            background: #2563eb;
            color: white;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: background 0.18s ease;
        }
        .btn:hover {
            background: #1e4fd8;
        }
        .back-link {
            display: block;
            margin-top: 20px;
            color: #030303ff;
            text-decoration: none;
            font-size: 14px;
        }
        .back-link:hover {
            text-decoration: underline;
            color: #0a0a0aff;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>Forgot Password?</h2>
        <p>Enter your email address and we'll send you a link to reset your password.</p>

        {{-- Form Laravel --}}
        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <input type="email" name="email" class="input-box" placeholder="email@contoh.com" required autofocus>
            <button type="submit" class="btn">Send Password Reset Link</button>
        </form>

        <a href="{{ route('login') }}" class="back-link">Back to login</a>
    </div>
</body>
</html>