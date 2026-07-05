<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The RuMa | Login</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

<div class="bg-image"></div>
<div class="bg-overlay"></div>

<div class="login-content">
    <div class="login-box">

        <div style="display: flex; align-items: center; justify-content: center; gap: 15px; margin-bottom: 25px;">
            <img src="{{ asset('assets/logo.png') }}" alt="Logo" style="width: 100px; height: auto;">
            <div style="display: flex; flex-direction: column; text-align: left;">
                <h2 class="gold-text" style="margin: 0; line-height: 1.1; font-size: 28px; letter-spacing: 3px; font-weight: bold;">
                    THE RUMA
                </h2>
                <span style="color: #c5a059; font-size: 10px; letter-spacing: 2px; text-transform: uppercase;">
                    HOTEL AND RESIDENCES
                </span>
            </div>
        </div>

        <p style="font-size: 13px; margin-bottom: 30px; color: #ccc; letter-spacing: 1px;">
            STAFF BILLING SYSTEM PORTAL
        </p>

        <!-- 🔥 IMPORTANT: autocomplete off -->
        <form action="/login" method="POST" autocomplete="off" class="login-form">
            @csrf

            <input type="text"
                name="username"
                class="form-input"
                placeholder="Username"
                required
                autocomplete="off">

            <input type="password"
                name="password"
                class="form-input"
                placeholder="Password"
                required
                autocomplete="new-password">

            <button type="submit" class="btn-gold full-width">
                LOGIN TO SYSTEM
            </button>

            <a href="{{ route('register') }}" style="color: #cd7f32; text-decoration: none; display: block; margin-top: 15px;">
                Don't have an account? Register here
            </a>
        </form>

        @if(session('error'))
            <p style="color: #ff4d4d; font-size: 12px; margin-top: 15px; font-weight: bold;">
                {{ session('error') }}
            </p>
        @endif

        <p style="font-size: 11px; color: #777; margin-top: 25px;">
            Protected Area. Authorized Access Only.
        </p>

    </div>
</div>
</body>
<footer style="text-align: center; padding: 20px; font-size: 12px; color: #888; position: fixed; bottom: 0; width: 100%; background-color: #000000; border-top: 1px solid #c5a059;">
    &copy; 2026 The RuMa Hotel and Residences | Developed by Hani Wafiyyah | All rights reserved.
</footer>
</html>