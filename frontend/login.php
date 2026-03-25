<?php
require_once __DIR__ . '/../backend/config.php';

if (isLoggedIn()) {
    redirect(isAdmin()
        ? 'frontend/admin/dashboard.php'
        : 'frontend/customer/dashboard.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Autonova</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy:   #0d1117;
            --navy2:  #161b27;
            --navy3:  #1e2536;
            --accent: #c9a84c;
            --accent2:#e8c97a;
            --muted:  #8892a4;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: var(--navy);
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            overflow: hidden;
        }

        .left-panel {
            width: 55%;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .left-panel::before {
            content: '';
            position: absolute; inset: 0;
            background:
                radial-gradient(ellipse 80% 60% at 30% 50%, #1a2540 0%, transparent 70%),
                radial-gradient(ellipse 60% 80% at 70% 80%, #0f1a2e 0%, transparent 60%);
        }
        .wave-svg {
            position: absolute; bottom: 0; left: 0; width: 100%;
            opacity: .18;
        }
        .wave-svg2 {
            position: absolute; bottom: 30px; left: 0; width: 100%;
            opacity: .10;
        }
        .brand-block {
            position: relative; z-index: 2; padding: 3rem;
            text-align: left;
        }
        .brand-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(3.5rem, 6vw, 5.5rem);
            font-weight: 300;
            color: #fff;
            letter-spacing: .12em;
            line-height: 1;
        }
        .brand-tagline {
            font-size: .8rem;
            font-weight: 300;
            color: var(--muted);
            letter-spacing: .3em;
            text-transform: uppercase;
            margin-top: .9rem;
        }
        .gold-line {
            width: 60px; height: 1px;
            background: linear-gradient(90deg, var(--accent), transparent);
            margin: 1.5rem 0;
        }
        .brand-desc {
            font-size: .85rem;
            color: var(--muted);
            line-height: 1.8;
            max-width: 300px;
        }
        .decorative-circle {
            position: absolute;
            border-radius: 50%;
            border: 1px solid rgba(201,168,76,.08);
        }

        .right-panel {
            width: 45%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background: var(--navy2);
            position: relative;
        }
        .right-panel::before {
            content: '';
            position: absolute; top: 0; left: 0;
            width: 1px; height: 100%;
            background: linear-gradient(180deg,
                transparent 0%,
                rgba(201,168,76,.3) 30%,
                rgba(201,168,76,.3) 70%,
                transparent 100%);
        }

        .form-card {
            width: 100%;
            max-width: 380px;
        }
        .form-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.2rem;
            font-weight: 300;
            color: #fff;
            letter-spacing: .04em;
            margin-bottom: .4rem;
        }
        .form-subtitle {
            font-size: .78rem;
            color: var(--muted);
            letter-spacing: .15em;
            text-transform: uppercase;
            margin-bottom: 2.5rem;
        }

        .input-group { margin-bottom: 1.25rem; }
        .input-label {
            display: block;
            font-size: .7rem;
            font-weight: 500;
            color: var(--muted);
            letter-spacing: .2em;
            text-transform: uppercase;
            margin-bottom: .5rem;
        }
        .input-field {
            width: 100%;
            background: var(--navy3);
            border: 1px solid rgba(255,255,255,.07);
            color: #fff;
            font-family: 'DM Sans', sans-serif;
            font-size: .88rem;
            padding: .75rem 1rem;
            border-radius: 4px;
            outline: none;
            transition: border-color .25s, box-shadow .25s;
        }
        .input-field:focus {
            border-color: rgba(201,168,76,.5);
            box-shadow: 0 0 0 3px rgba(201,168,76,.07);
        }
        .input-field::placeholder { color: #3d4657; }

        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent2) 100%);
            color: var(--navy);
            font-family: 'DM Sans', sans-serif;
            font-size: .8rem;
            font-weight: 500;
            letter-spacing: .2em;
            text-transform: uppercase;
            padding: .85rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: .5rem;
            transition: opacity .2s, transform .15s;
        }
        .btn-login:hover  { opacity: .9; transform: translateY(-1px); }
        .btn-login:active { transform: translateY(0); }
        .btn-login:disabled { opacity: .5; cursor: not-allowed; }

        .divider {
            display: flex; align-items: center; gap: 1rem;
            margin: 1.5rem 0;
        }
        .divider-line { flex: 1; height: 1px; background: rgba(255,255,255,.07); }
        .divider-text  { font-size: .7rem; color: var(--muted); letter-spacing: .1em; }

        .link-register {
            display: block; text-align: center;
            font-size: .8rem; color: var(--muted);
        }
        .link-register a {
            color: var(--accent2);
            text-decoration: none;
            transition: color .2s;
        }
        .link-register a:hover { color: #fff; }

        .forgot-link {
            font-size: .72rem; color: var(--muted);
            text-decoration: none; float: right;
            margin-top: -.8rem; margin-bottom: .8rem;
            transition: color .2s;
        }
        .forgot-link:hover { color: var(--accent2); }

        .input-wrap { position: relative; }
        .eye-btn {
            position: absolute; right: .85rem; top: 50%; transform: translateY(-50%);
            background: none; border: none; cursor: pointer;
            color: var(--muted); padding: 0; line-height: 1; transition: color .2s;
        }
        .eye-btn:hover { color: var(--accent2); }
        .eye-btn svg { width: 17px; height: 17px; display: block; }
        .input-field.has-eye { padding-right: 2.8rem; }

        .alert {
            padding: .75rem 1rem;
            border-radius: 4px;
            font-size: .8rem;
            margin-bottom: 1.25rem;
            display: none;
        }
        .alert-error {
            background: rgba(220,53,69,.12);
            border: 1px solid rgba(220,53,69,.3);
            color: #f08080;
        }
        .alert-success {
            background: rgba(201,168,76,.1);
            border: 1px solid rgba(201,168,76,.3);
            color: var(--accent2);
        }

        .spinner {
            display: inline-block; width: 14px; height: 14px;
            border: 2px solid rgba(13,17,23,.3);
            border-top-color: var(--navy);
            border-radius: 50%;
            animation: spin .6s linear infinite;
            margin-right: .4rem; vertical-align: middle;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        .form-card { animation: fadeUp .5s ease both; }
        .brand-block { animation: fadeUp .5s ease .15s both; }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0);    }
        }

        @media (max-width: 768px) {
            body { flex-direction: column; }
            .left-panel  { width: 100%; min-height: 200px; padding: 2rem; }
            .right-panel { width: 100%; border-top: 1px solid rgba(201,168,76,.15); }
            .right-panel::before { display: none; }
            .brand-name  { font-size: 3rem; }
        }
    </style>
</head>
<body>

<div class="left-panel">
    <div class="decorative-circle" style="width:400px;height:400px;top:-100px;left:-100px;"></div>
    <div class="decorative-circle" style="width:250px;height:250px;bottom:80px;right:40px;border-color:rgba(201,168,76,.05)"></div>

    <svg class="wave-svg" viewBox="0 0 1440 200" xmlns="http://www.w3.org/2000/svg">
        <path fill="#c9a84c" d="M0,100 C360,160 1080,40 1440,100 L1440,200 L0,200 Z"/>
    </svg>
    <svg class="wave-svg2" viewBox="0 0 1440 200" xmlns="http://www.w3.org/2000/svg">
        <path fill="#c9a84c" d="M0,80 C480,140 960,20 1440,80 L1440,200 L0,200 Z"/>
    </svg>

    <div class="brand-block">
        <div class="brand-name">AUTONOVA</div>
        <div class="brand-tagline">Precision Vehicle Services</div>
        <div class="gold-line"></div>
        <p class="brand-desc">
            A modern platform connecting car owners with expert repair services.
            Book, track, and manage your vehicle care — all in one place.
        </p>
        <div style="margin-top:2.5rem; display:flex; gap:2rem;">
            <div>
                <div style="font-family:'Cormorant Garamond',serif;font-size:1.8rem;color:#fff;font-weight:300;">7+</div>
                <div style="font-size:.65rem;color:var(--muted);letter-spacing:.2em;text-transform:uppercase;">Services</div>
            </div>
            <div style="width:1px;background:rgba(255,255,255,.07)"></div>
            <div>
                <div style="font-family:'Cormorant Garamond',serif;font-size:1.8rem;color:#fff;font-weight:300;">24/7</div>
                <div style="font-size:.65rem;color:var(--muted);letter-spacing:.2em;text-transform:uppercase;">Booking</div>
            </div>
            <div style="width:1px;background:rgba(255,255,255,.07)"></div>
            <div>
                <div style="font-family:'Cormorant Garamond',serif;font-size:1.8rem;color:#fff;font-weight:300;">Live</div>
                <div style="font-size:.65rem;color:var(--muted);letter-spacing:.2em;text-transform:uppercase;">Tracking</div>
            </div>
        </div>
    </div>
</div>

<div class="right-panel">
    <div class="form-card">
        <div class="form-title">Welcome back</div>
        <div class="form-subtitle">Sign in to your account</div>

        <div class="alert alert-error"   id="alertError"></div>
        <div class="alert alert-success" id="alertSuccess"></div>

        <div class="input-group">
            <label class="input-label" for="email">Email Address</label>
            <input class="input-field" type="email" id="email"
                   placeholder="you@example.com" autocomplete="email" required>
        </div>

        <div class="input-group">
            <label class="input-label" for="password">Password</label>
            <div class="input-wrap">
                <input class="input-field has-eye" type="password" id="password"
                       placeholder="••••••••" autocomplete="current-password" required>
                <button class="eye-btn" type="button" id="eyeBtn" onclick="togglePassword()">
                    <svg id="eyeOpen" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                    </svg>
                    <svg id="eyeClosed" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:none;">
                        <path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94"/>
                        <path d="M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19"/>
                        <line x1="1" y1="1" x2="23" y2="23"/>
                    </svg>
                </button>
            </div>
        </div>

        <a href="forgot_password.php" class="forgot-link">Forgot password?</a>

        <button class="btn-login" id="btnLogin" onclick="handleLogin()">
            Sign In
        </button>

        <div class="divider">
            <div class="divider-line"></div>
            <span class="divider-text">or</span>
            <div class="divider-line"></div>
        </div>

        <p class="link-register">
            Don't have an account? <a href="register.php">Create one</a>
        </p>


    </div>
</div>

<script>
async function handleLogin() {
    const email    = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    const btn      = document.getElementById('btnLogin');

    hideAlerts();

    if (!email || !password) {
        showAlert('error', 'Please enter your email and password.');
        return;
    }

    btn.disabled = true;
    btn.innerHTML = '<span class="spinner"></span> Signing in...';

    const formData = new FormData();
    formData.append('action',   'login');
    formData.append('email',    email);
    formData.append('password', password);

    const res  = await fetch('../backend/auth.php', { method: 'POST', body: formData });
    const text = await res.text();
    let data;
    try {
        const j = text.indexOf('{');
        data = JSON.parse(j >= 0 ? text.slice(j) : '{}');
    } catch (_) {
        data = { success: false, message: 'Something went wrong. Please try again.' };
    }
    if (data.success) {
        showAlert('success', 'Login successful! Redirecting...');
        setTimeout(() => window.location.href = data.redirect, 800);
    } else {
        showAlert('error', data.message || 'Invalid email or password.');
        btn.disabled = false;
        btn.innerHTML = 'Sign In';
    }
}

function togglePassword() {
    const input  = document.getElementById('password');
    const open   = document.getElementById('eyeOpen');
    const closed = document.getElementById('eyeClosed');
    const show   = input.type === 'password';
    input.type        = show ? 'text' : 'password';
    open.style.display   = show ? 'none'  : 'block';
    closed.style.display = show ? 'block' : 'none';
}

document.addEventListener('keydown', e => {
    if (e.key === 'Enter') handleLogin();
});

function showAlert(type, msg) {
    const el = document.getElementById(type === 'error' ? 'alertError' : 'alertSuccess');
    el.textContent = msg;
    el.style.display = 'block';
}
function hideAlerts() {
    document.getElementById('alertError').style.display   = 'none';
    document.getElementById('alertSuccess').style.display = 'none';
}
</script>
</body>
</html>
