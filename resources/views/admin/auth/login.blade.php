<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Pantaloons Control Panel</title>
    <link rel="icon" type="image/png" href="{{ asset('uploads/branding/ndk-fashion-logo.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Figtree', sans-serif;
            background: radial-gradient(circle at 15% 15%, #00b0b5 0%, #172554 48%, #0f172a 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            width: 100%;
            max-width: 430px;
            background: #ffffff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 30px 70px rgba(0, 0, 0, 0.35);
        }
        .login-top-bar {
            height: 12px;
            background: linear-gradient(90deg, #00b0b5 0%, #6366f1 50%, #f9c922 100%);
        }
        .login-body {
            padding: 36px 34px 34px;
        }
        .brand-pill {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
        }
        .brand-icon {
            width: 44px;
            height: 44px;
            border-radius: 13px;
            background: linear-gradient(135deg, #00b0b5, #6366f1);
            color: #fff;
            font-size: 22px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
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
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        input:focus {
            border-color: #00b0b5;
            box-shadow: 0 0 0 4px rgba(0, 176, 181, 0.15);
        }
        .submit-btn {
            width: 100%;
            border: none;
            border-radius: 12px;
            padding: 13px;
            font-size: 14.5px;
            font-weight: 700;
            letter-spacing: 0.6px;
            color: #ffffff;
            background: linear-gradient(135deg, #00b0b5 0%, #0284c7 50%, #6366f1 100%);
            cursor: pointer;
            margin-top: 8px;
            box-shadow: 0 10px 24px rgba(0, 176, 181, 0.35);
        }
        .submit-btn:hover { filter: brightness(1.06); }
        .err-box {
            background: #fee2e2;
            color: #991b1b;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-top-bar"></div>
        <div class="login-body">
            <div class="brand-pill">
                <img src="{{ asset('uploads/branding/ndk-fashion-logo.png') }}" alt="NDK Fashion" style="width:52px;height:52px;border-radius:50%;object-fit:contain;display:block;flex-shrink:0;">
                <div>
                    <div style="font-size:19px;font-weight:800;color:#0f172a;letter-spacing:0.6px;">PANTALOONS</div>
                    <div style="font-size:12px;color:#00b0b5;font-weight:700;">Admin Control Dashboard</div>
                </div>
            </div>

            <h1 style="font-size:22px;font-weight:800;margin:0 0 6px;color:#0f172a;">Sign in to Dashboard</h1>
            <p style="font-size:13px;color:#64748b;margin:0 0 22px;">Enter your admin username &amp; password to manage the storefront.</p>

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
                    <input type="text" id="username" name="username" value="{{ old('username') }}" required autofocus placeholder="Enter username">
                </div>
                <div style="margin-bottom:14px;">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required placeholder="Enter password">
                </div>
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;font-size:13px;">
                    <label style="display:flex;align-items:center;gap:6px;margin:0;font-weight:500;cursor:pointer;">
                        <input type="checkbox" name="remember"> Keep me signed in
                    </label>
                    <a href="{{ route('home') }}" style="color:#00b0b5;font-weight:600;">&larr; Storefront</a>
                </div>
                <button type="submit" class="submit-btn">LOGIN TO ADMIN PANEL</button>
            </form>
        </div>
    </div>
</body>
</html>
