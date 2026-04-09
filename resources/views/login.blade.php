<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – Twinkle Charms</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --cream: #FDF8F2;
            --cream-dark: #F5EDE0;
            --blush: #E8C9B0;
            --rose: #D4A0A0;
            --rose-dark: #B87878;
            --gold: #C9A96E;
            --text: #5C4A3A;
            --text-light: #9E8A78;
            --white: #FFFDF9;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-image: radial-gradient(circle at 20% 50%, rgba(232,201,176,0.3) 0%, transparent 50%),
                              radial-gradient(circle at 80% 20%, rgba(212,160,160,0.2) 0%, transparent 40%),
                              radial-gradient(circle at 60% 80%, rgba(201,169,110,0.15) 0%, transparent 40%);
        }
        .bow-deco {
            position: fixed;
            font-size: 120px;
            opacity: 0.05;
            user-select: none;
        }
        .bow-deco.top-left { top: -20px; left: -20px; transform: rotate(-20deg); }
        .bow-deco.bottom-right { bottom: -20px; right: -20px; transform: rotate(20deg); }

        .card {
            background: var(--white);
            border-radius: 24px;
            padding: 48px 44px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 8px 40px rgba(180,130,100,0.12), 0 2px 8px rgba(180,130,100,0.08);
            border: 1px solid rgba(232,201,176,0.4);
            position: relative;
            overflow: hidden;
        }
        .card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--blush), var(--rose), var(--gold), var(--blush));
        }
        .logo-area {
            text-align: center;
            margin-bottom: 32px;
        }
        .logo-bow {
            font-size: 48px;
            margin-bottom: 8px;
            display: block;
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }
        .logo-title {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            color: var(--text);
            letter-spacing: 2px;
        }
        .logo-sub {
            font-size: 11px;
            color: var(--text-light);
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-top: 4px;
        }
        h2 {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            color: var(--text);
            margin-bottom: 24px;
            text-align: center;
        }
        .form-group { margin-bottom: 18px; }
        label {
            display: block;
            font-size: 12px;
            font-weight: 500;
            color: var(--text-light);
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 6px;
        }
        input {
            width: 100%;
            padding: 12px 16px;
            border: 1.5px solid var(--blush);
            border-radius: 12px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: var(--text);
            background: var(--cream);
            transition: all 0.2s;
            outline: none;
        }
        input:focus {
            border-color: var(--rose);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(212,160,160,0.15);
        }
        .btn-primary {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, var(--rose), var(--rose-dark));
            color: white;
            border: none;
            border-radius: 12px;
            font-family: 'DM Sans', sans-serif;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 8px;
            letter-spacing: 0.5px;
        }
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(212,160,160,0.4);
        }
        .link-area {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: var(--text-light);
        }
        .link-area a {
            color: var(--rose-dark);
            text-decoration: none;
            font-weight: 500;
        }
        .link-area a:hover { text-decoration: underline; }
        .error-msg {
            background: #FFF0F0;
            border: 1px solid #F5C6C6;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 13px;
            color: #C0392B;
            margin-bottom: 16px;
        }
        .alert-success {
            background: #F0FAF4;
            border: 1px solid #A8D5B5;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 13px;
            color: #2E7D52;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>
    <span class="bow-deco top-left">🎀</span>
    <span class="bow-deco bottom-right">🎀</span>

    <div class="card">
        <div class="logo-area">
            <span class="logo-bow">🎀</span>
            <div class="logo-title">TWINKLE CHARMS</div>
            <div class="logo-sub">by irma</div>
        </div>

        <h2>Selamat Datang ✨</h2>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="error-msg">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="hello@twinkle.com" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-primary">Masuk 🌸</button>
        </form>

        <div class="link-area">
            Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
        </div>
    </div>
</body>
</html>
