<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — {{ $adminSiteSettings['site_name'] ?? 'NDK Fashion' }}</title>
    <link rel="icon" type="image/png" href="{{ \App\Support\MediaUrl::resolve($adminSiteSettings['logo_url'] ?? 'uploads/branding/ndk-fashion-logo.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: radial-gradient(circle at 12% 18%, #06b6d4 0%, transparent 42%),
                        radial-gradient(circle at 88% 82%, #ec4899 0%, transparent 40%),
                        linear-gradient(135deg, #0f172a 0%, #1e1b4b 52%, #0f3f4c 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-shell {
            width: 100%;
            max-width: 440px;
            background: rgba(255, 255, 255, 0.98);
            border-radius: 26px;
            overflow: hidden;
            box-shadow: 0 32px 80px rgba(0, 0, 0, 0.42);
            border: 1px solid rgba(255, 255, 255, 0.25);
        }
        .login-top-bar {
            height: 8px;
            background: linear-gradient(90deg, #06b6d4 0%, #6366f1 50%, #ec4899 100%);
        }
        .login-body {
            padding: 36px 34px 34px;
        }
        .brand-pill {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 22px;
        }
        .brand-logo {
            width: 54px;
            height: 54px;
            border-radius: 16px;
            object-fit: contain;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 5px;
            flex-shrink: 0;
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.16);
        }
        label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            border: 1.5px solid #cbd5e1;
            border-radius: 13px;
            padding: 12px 15px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            background: #f8fafc;
        }
        input:focus {
            border-color: #6366f1;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.16);
        }
        .submit-btn {
            width: 100%;
            border: none;
            border-radius: 13px;
            padding: 14px;
            font-size: 14.5px;
            font-weight: 800;
            letter-spacing: 0.5px;
            color: #ffffff;
            background: linear-gradient(135deg, #06b6d4 0%, #6366f1 55%, #ec4899 100%);
            cursor: pointer;
            margin-top: 8px;
            box-shadow: 0 12px 26px rgba(99, 102, 241, 0.35);
            transition: transform 0.15s, filter 0.15s;
        }
        .submit-btn:hover { filter: brightness(1.06); transform: translateY(-1px); }
        .err-box {
            background: #fee2e2;
            color: #991b1b;
            padding: 11px 14px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 16px;
            border: 1px solid #fecaca;
        }
    </style>
</head>
<body>
    <div class="login-shell">
        <div class="login-top-bar"></div>
        <div class="login-body">
            <div class="brand-pill">
                <img src="{{ \App\Support\MediaUrl::resolve($adminSiteSettings['logo_url'] ?? 'uploads/branding/ndk-fashion-logo.png') }}" alt="Logo" class="brand-logo">
                <div>
                    <div style="font-size:19px;font-weight:800;color:#0f172a;letter-spacing:0.4px;">{{ strtoupper($adminSiteSettings['site_name'] ?? 'NDK FASHION') }}</div>
                    <div style="font-size:12px;color:#6366f1;font-weight:700;">Premium Store Control Panel</div>
                </div>
            </div>

            <h1 style="font-size:23px;font-weight:800;margin:0 0 6px;color:#0f172a;">Welcome Back</h1>
            <p style="font-size:13.5px;color:#64748b;margin:0 0 22px;">Sign in to manage products, orders, Razorpay, Shiprocket &amp; store appearance.</p>

            @if(session('error'))
                <div class="err-box">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="err-box">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST">
                @csrf
                <div style="margin-bottom:14px;">
                    <label for="username">Admin Username</label>
                    <input type="text" id="username" name="username" value="{{ old('username') }}" required autofocus placeholder="Enter admin username">
                </div>
                <div style="margin-bottom:16px;">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required placeholder="Enter password">
                </div>
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;font-size:13px;">
                    <label style="display:flex;align-items:center;gap:6px;margin:0;font-weight:600;cursor:pointer;color:#475569;">
                        <input type="checkbox" name="remember"> Keep me signed in
                    </label>
                    <a href="{{ route('home') }}" style="color:#06b6d4;font-weight:700;text-decoration:none;">&larr; Storefront</a>
                </div>
                <button type="submit" class="submit-btn">SIGN IN TO DASHBOARD &rarr;</button>
            </form>
        </div>
    </div>
</body>
</html>
