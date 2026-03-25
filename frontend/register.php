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
    <title>Create Account — Autonova</title>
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
            overflow-x: hidden;
        }

        .left-panel {
            width: 42%;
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
        .brand-block {
            position: relative; z-index: 2; padding: 3rem;
        }
        .brand-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(3rem, 5vw, 4.5rem);
            font-weight: 300;
            color: #fff;
            letter-spacing: .12em;
            line-height: 1;
        }
        .brand-tagline {
            font-size: .75rem;
            font-weight: 300;
            color: var(--muted);
            letter-spacing: .3em;
            text-transform: uppercase;
            margin-top: .8rem;
        }
        .gold-line {
            width: 50px; height: 1px;
            background: linear-gradient(90deg, var(--accent), transparent);
            margin: 1.2rem 0;
        }
        .steps-list { margin-top: 2rem; }
        .step-item {
            display: flex; align-items: flex-start; gap: 1rem;
            margin-bottom: 1.2rem;
        }
        .step-num {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.4rem;
            font-weight: 300;
            color: var(--accent);
            line-height: 1;
            min-width: 24px;
        }
        .step-text {
            font-size: .78rem;
            color: var(--muted);
            line-height: 1.6;
        }
        .step-text strong {
            color: rgba(255,255,255,.7);
            font-weight: 400;
        }

        .right-panel {
            width: 58%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background: var(--navy2);
            position: relative;
            overflow-y: auto;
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
            max-width: 480px;
            padding: 2rem 0;
        }
        .form-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 300;
            color: #fff;
            letter-spacing: .04em;
            margin-bottom: .35rem;
        }
        .form-subtitle {
            font-size: .75rem;
            color: var(--muted);
            letter-spacing: .15em;
            text-transform: uppercase;
            margin-bottom: 2rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        .col-span-2 { grid-column: span 2; }

        .input-group { margin-bottom: 0; }
        .input-label {
            display: block;
            font-size: .68rem;
            font-weight: 500;
            color: var(--muted);
            letter-spacing: .2em;
            text-transform: uppercase;
            margin-bottom: .45rem;
        }
        .input-field {
            width: 100%;
            background: var(--navy3);
            border: 1px solid rgba(255,255,255,.07);
            color: #fff;
            font-family: 'DM Sans', sans-serif;
            font-size: .87rem;
            padding: .7rem .95rem;
            border-radius: 4px;
            outline: none;
            transition: border-color .25s, box-shadow .25s;
        }
        .input-field:focus {
            border-color: rgba(201,168,76,.5);
            box-shadow: 0 0 0 3px rgba(201,168,76,.07);
        }
        .input-field::placeholder { color: #3d4657; }
        .input-field.error { border-color: rgba(220,53,69,.5); }

        .input-wrap { position: relative; }
        .eye-btn {
            position: absolute; right: .8rem; top: 50%; transform: translateY(-50%);
            background: none; border: none; cursor: pointer;
            color: var(--muted); padding: 0; line-height: 1; transition: color .2s;
        }
        .eye-btn:hover { color: var(--accent2); }
        .eye-btn svg { width: 16px; height: 16px; display: block; }
        .input-field.has-eye { padding-right: 2.7rem; }

        .strength-bar-wrap {
            margin-top: .4rem;
            height: 3px;
            background: rgba(255,255,255,.06);
            border-radius: 2px;
            overflow: hidden;
        }
        .strength-bar {
            height: 100%; width: 0%;
            border-radius: 2px;
            transition: width .3s, background .3s;
        }
        .strength-label {
            font-size: .65rem;
            color: var(--muted);
            margin-top: .3rem;
        }

        .terms-row {
            display: flex; align-items: flex-start; gap: .7rem;
            margin-top: 1.2rem;
        }
        .checkbox {
            width: 15px; height: 15px; flex-shrink: 0;
            margin-top: 2px;
            accent-color: var(--accent);
        }
        .terms-text {
            font-size: .75rem; color: var(--muted); line-height: 1.5;
        }
        .terms-text a { color: var(--accent2); text-decoration: underline; cursor: pointer; transition: color .2s; }
        .terms-text a:hover { color: #fff; }

        .btn-register {
            width: 100%;
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent2) 100%);
            color: var(--navy);
            font-family: 'DM Sans', sans-serif;
            font-size: .78rem;
            font-weight: 500;
            letter-spacing: .2em;
            text-transform: uppercase;
            padding: .85rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 1.2rem;
            transition: opacity .2s, transform .15s;
        }
        .btn-register:hover  { opacity: .9; transform: translateY(-1px); }
        .btn-register:active { transform: translateY(0); }
        .btn-register:disabled { opacity: .5; cursor: not-allowed; }

        .link-login {
            display: block; text-align: center;
            font-size: .78rem; color: var(--muted);
            margin-top: 1.2rem;
        }
        .link-login a {
            color: var(--accent2);
            text-decoration: none;
            transition: color .2s;
        }
        .link-login a:hover { color: #fff; }

        .alert {
            padding: .75rem 1rem; border-radius: 4px;
            font-size: .8rem; margin-bottom: 1.2rem;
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
            to   { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            body { flex-direction: column; }
            .left-panel  { width: 100%; min-height: 180px; padding: 2rem; }
            .right-panel { width: 100%; }
            .right-panel::before { display: none; }
            .form-grid { grid-template-columns: 1fr; }
            .col-span-2 { grid-column: span 1; }
        }
    </style>
</head>
<body>

<div class="left-panel">
    <svg class="wave-svg" viewBox="0 0 1440 200" xmlns="http://www.w3.org/2000/svg">
        <path fill="#c9a84c" d="M0,100 C360,160 1080,40 1440,100 L1440,200 L0,200 Z"/>
    </svg>

    <div class="brand-block">
        <div class="brand-name">AUTONOVA</div>
        <div class="brand-tagline">Create Your Account</div>
        <div class="gold-line"></div>

        <div class="steps-list">
            <div class="step-item">
                <span class="step-num">01</span>
                <div class="step-text">
                    <strong>Register for free</strong><br>
                    Create your account in under a minute.
                </div>
            </div>
            <div class="step-item">
                <span class="step-num">02</span>
                <div class="step-text">
                    <strong>Browse services</strong><br>
                    Choose from our range of expert repair services.
                </div>
            </div>
            <div class="step-item">
                <span class="step-num">03</span>
                <div class="step-text">
                    <strong>Book & pay online</strong><br>
                    Select your slot and pay securely in one step.
                </div>
            </div>
            <div class="step-item">
                <span class="step-num">04</span>
                <div class="step-text">
                    <strong>Track your repair</strong><br>
                    Follow every stage of your vehicle's service live.
                </div>
            </div>
        </div>
    </div>
</div>

<div class="right-panel">
    <div class="form-card">
        <div class="form-title">Create account</div>
        <div class="form-subtitle">Join Autonova today</div>

        <div class="alert alert-error"   id="alertError"></div>
        <div class="alert alert-success" id="alertSuccess"></div>

        <div class="form-grid">
            <div class="input-group">
                <label class="input-label" for="full_name">Full Name</label>
                <input class="input-field" type="text" id="full_name"
                       placeholder="Hadi Khalil" required>
            </div>

            <div class="input-group">
                <label class="input-label" for="phone">Phone Number</label>
                <input class="input-field" type="tel" id="phone"
                       placeholder="+961 xx xxx xxx">
            </div>

            <div class="input-group col-span-2">
                <label class="input-label" for="email">Email Address</label>
                <input class="input-field" type="email" id="email"
                       placeholder="you@example.com" required>
            </div>

            <div class="input-group">
                <label class="input-label" for="password">Password</label>
                <div class="input-wrap">
                    <input class="input-field has-eye" type="password" id="password"
                           placeholder="Min. 8 characters"
                           oninput="checkStrength(this.value)" required>
                    <button class="eye-btn" type="button" onclick="toggleEye('password','eyePass1','eyePass1c')">
                        <svg id="eyePass1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                        </svg>
                        <svg id="eyePass1c" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:none;">
                            <path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94"/>
                            <path d="M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19"/>
                            <line x1="1" y1="1" x2="23" y2="23"/>
                        </svg>
                    </button>
                </div>
                <div class="strength-bar-wrap">
                    <div class="strength-bar" id="strengthBar"></div>
                </div>
                <div class="strength-label" id="strengthLabel"></div>
            </div>

            <div class="input-group">
                <label class="input-label" for="confirm_password">Confirm Password</label>
                <div class="input-wrap">
                    <input class="input-field has-eye" type="password" id="confirm_password"
                           placeholder="Repeat password" required>
                    <button class="eye-btn" type="button" onclick="toggleEye('confirm_password','eyePass2','eyePass2c')">
                        <svg id="eyePass2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                        </svg>
                        <svg id="eyePass2c" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:none;">
                            <path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94"/>
                            <path d="M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19"/>
                            <line x1="1" y1="1" x2="23" y2="23"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div class="terms-row">
            <input class="checkbox" type="checkbox" id="terms">
            <label class="terms-text" for="terms">
                I agree to the <a href="terms.php">Terms of Service</a> and
                <a href="privacy.php">Privacy Policy</a>
            </label>
        </div>

        <button class="btn-register" id="btnRegister" onclick="handleRegister()">
            Create Account
        </button>

        <p class="link-login">
            Already have an account? <a href="login.php">Sign in</a>
        </p>
    </div>
</div>

<script>
function toggleEye(inputId, openId, closedId) {
    const input  = document.getElementById(inputId);
    const open   = document.getElementById(openId);
    const closed = document.getElementById(closedId);
    const show   = input.type === 'password';
    input.type        = show ? 'text' : 'password';
    open.style.display   = show ? 'none'  : 'block';
    closed.style.display = show ? 'block' : 'none';
}

function checkStrength(pw) {
    const bar   = document.getElementById('strengthBar');
    const label = document.getElementById('strengthLabel');
    let score   = 0;
    if (pw.length >= 8)              score++;
    if (/[A-Z]/.test(pw))            score++;
    if (/[0-9]/.test(pw))            score++;
    if (/[^A-Za-z0-9]/.test(pw))     score++;

    const levels = [
        { pct: '0%',   color: 'transparent', text: '' },
        { pct: '25%',  color: '#e74c3c',     text: 'Weak' },
        { pct: '50%',  color: '#e67e22',     text: 'Fair' },
        { pct: '75%',  color: '#f1c40f',     text: 'Good' },
        { pct: '100%', color: '#2ecc71',     text: 'Strong' },
    ];
    bar.style.width      = levels[score].pct;
    bar.style.background = levels[score].color;
    label.textContent    = levels[score].text;
    label.style.color    = levels[score].color;
}

async function handleRegister() {
    const full_name        = document.getElementById('full_name').value.trim();
    const phone            = document.getElementById('phone').value.trim();
    const email            = document.getElementById('email').value.trim();
    const password         = document.getElementById('password').value;
    const confirm_password = document.getElementById('confirm_password').value;
    const terms            = document.getElementById('terms').checked;
    const btn              = document.getElementById('btnRegister');

    hideAlerts();

    if (!full_name || !email || !password || !confirm_password) {
        showAlert('error', 'Please fill in all required fields.');
        return;
    }
    if (password !== confirm_password) {
        showAlert('error', 'Passwords do not match.');
        return;
    }
    if (password.length < 8) {
        showAlert('error', 'Password must be at least 8 characters.');
        return;
    }
    if (!terms) {
        showAlert('error', 'Please accept the Terms of Service to continue.');
        return;
    }

    btn.disabled = true;
    btn.innerHTML = '<span class="spinner"></span> Creating account...';

    const formData = new FormData();
    formData.append('action',           'register');
    formData.append('full_name',        full_name);
    formData.append('phone',            phone);
    formData.append('email',            email);
    formData.append('password',         password);
    formData.append('confirm_password', confirm_password);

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
        showAlert('success', 'Account created! Redirecting to login...');
        setTimeout(() => window.location.href = data.redirect, 1200);
    } else {
        showAlert('error', data.message || 'Registration failed. Please try again.');
        btn.disabled = false;
        btn.innerHTML = 'Create Account';
    }
}

function showAlert(type, msg) {
    const el = document.getElementById(type === 'error' ? 'alertError' : 'alertSuccess');
    el.textContent = msg;
    el.style.display = 'block';
    el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}
function hideAlerts() {
    document.getElementById('alertError').style.display   = 'none';
    document.getElementById('alertSuccess').style.display = 'none';
}
</script>
</body>
</html>
