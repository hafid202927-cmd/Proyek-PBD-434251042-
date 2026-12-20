<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - PBD</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background-color: #f9fafb;
        }

        .login-card {
            width: 100%;
            max-width: 380px;
            background-color: #ffffff;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .login-brand {
            padding: 16px 24px;
            background-color: #1f2937;
            color: #f9fafb;
            font-size: 1.25rem;
            font-weight: 700;
            letter-spacing: 1px;
            border-bottom: 3px solid #60a5fa;
        }

        .login-card form {
            display: flex;
            flex-direction: column;
            gap: 12px;
            padding: 24px;
        }

        .login-card h1 {
            margin: 0 0 4px;
            font-size: 1.5rem;
        }

        .login-sub {
            margin: 0 0 8px;
            font-size: 15px;
            color: #6b7280;
        }

        .login-card label {
            font-weight: 600;
            font-size: 15px;
        }

        .login-card input {
            width: 100%;
            padding: 8px 10px;
            font-family: inherit;
            font-size: 16px;
            color: #1f2937;
            background-color: #ffffff;
            border: 1px solid #9ca3af;
            border-radius: 4px;
        }

        .login-card input:focus {
            outline: none;
            border-color: #60a5fa;
            box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.3);
        }

        .login-card button {
            margin-top: 8px;
            padding: 9px 12px;
            font-family: inherit;
            font-size: 16px;
            color: #ffffff;
            background-color: #1f2937;
            border: 1px solid #1f2937;
            border-radius: 4px;
            cursor: pointer;
        }

        .login-card button:hover {
            background-color: #374151;
        }
    </style>
</head>
<body>
    <div class="login-page">
        <div class="login-card">
            <div class="login-brand">PBD</div>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div>
                    <h1>Login</h1>
                    <p class="login-sub">Masuk untuk melanjutkan ke sistem.</p>
                </div>

                @if ($errors->any())
                    <p class="alert-err">{{ $errors->first() }}</p>
                @endif

                <label for="username">Username</label>
                <input type="text" name="username" id="username" value="{{ old('username') }}" autocomplete="username" autofocus required>

                <label for="password">Password</label>
                <input type="password" name="password" id="password" autocomplete="current-password" required>

                <button type="submit">Masuk</button>
            </form>
        </div>
    </div>
</body>
</html>
