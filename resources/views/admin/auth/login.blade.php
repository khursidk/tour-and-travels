<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | White Odisha Travels</title>
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --brand-blue:    #2233cc;
            --brand-purple:  #5533dd;
            --brand-green:   #39e642;
            --brand-amber:   #f5b942;
            --brand-dark:    #0f0a2e;
            --brand-mid:     #1a1050;
            --white:         #ffffff;
            --white-70:      rgba(255,255,255,0.70);
            --white-40:      rgba(255,255,255,0.40);
            --white-15:      rgba(255,255,255,0.15);
            --white-08:      rgba(255,255,255,0.08);
        }

        html, body {
            height: 100%;
            font-family: 'DM Sans', sans-serif;
            background: var(--brand-dark);
            color: var(--white);
        }

        /* ─── LAYOUT ─── */
        .page {
            display: flex;
            min-height: 100vh;
        }

        /* ─── LEFT VISUAL PANEL ─── */
        .visual {
            flex: 1.2;
            position: relative;
            overflow: hidden;
            background: var(--brand-blue);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 3rem;
        }

        .visual-bg {
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 80% 60% at 50% 0%, #5533dd 0%, transparent 70%),
                radial-gradient(ellipse 60% 80% at 100% 100%, #3a1fbb 0%, transparent 60%),
                #2233cc;
        }

        /* Decorative road lines */
        .road-svg {
            position: absolute;
            inset: 0;
            width: 100%; height: 100%;
            opacity: 0.18;
        }

        /* Floating green circles (sun echo) */
        .orb-green {
            position: absolute;
            top: -60px; right: -60px;
            width: 300px; height: 300px;
            border-radius: 50%;
            background: var(--brand-green);
            opacity: 0.12;
        }

        .orb-amber {
            position: absolute;
            bottom: 80px; right: 60px;
            width: 140px; height: 140px;
            border-radius: 50%;
            background: var(--brand-amber);
            opacity: 0.10;
        }

        /* Logo mark in visual */
        .visual-logo {
            position: relative;
            z-index: 2;
            margin-bottom: 2rem;
        }

        .visual-logo img {
            height: 90px;
            width: auto;
        }

        /* Fallback SVG logo if img not available */
        .logo-svg-fallback {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .logo-icon {
            width: 64px; height: 64px;
            background: var(--brand-green);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .logo-icon::after {
            content: '';
            position: absolute;
            bottom: -14px;
            left: 50%; transform: translateX(-50%);
            width: 0; height: 0;
            border-left: 32px solid transparent;
            border-right: 32px solid transparent;
            border-top: 20px solid var(--brand-amber);
        }

        .visual-brand-name {
            font-family: 'Rajdhani', sans-serif;
            font-size: 2.6rem;
            font-weight: 700;
            color: var(--white);
            line-height: 1;
            position: relative;
            z-index: 2;
            margin-bottom: 0.5rem;
        }

        .visual-brand-name span { color: var(--brand-green); }

        .visual-tagline {
            font-size: 0.82rem;
            color: var(--brand-amber);
            letter-spacing: 0.15em;
            text-transform: uppercase;
            font-weight: 500;
            position: relative;
            z-index: 2;
            margin-bottom: 1.5rem;
        }

        .visual-desc {
            font-size: 0.875rem;
            color: var(--white-70);
            line-height: 1.7;
            max-width: 340px;
            position: relative;
            z-index: 2;
        }

        /* Destination chips */
        .dest-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 1.5rem;
            position: relative;
            z-index: 2;
        }

        .chip {
            padding: 5px 12px;
            border: 1px solid var(--white-15);
            border-radius: 20px;
            font-size: 11px;
            color: var(--white-70);
            letter-spacing: 0.04em;
        }

        /* ─── RIGHT FORM PANEL ─── */
        .form-panel {
            width: 420px;
            flex-shrink: 0;
            background: var(--brand-mid);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 3rem 2.5rem;
            border-left: 1px solid var(--white-08);
        }

        /* Secure badge */
        .secure-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(57, 230, 66, 0.10);
            border: 1px solid rgba(57, 230, 66, 0.25);
            color: var(--brand-green);
            font-size: 10px;
            font-weight: 500;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            padding: 5px 12px;
            border-radius: 20px;
            width: fit-content;
            margin-bottom: 2rem;
        }

        .badge-dot {
            width: 6px; height: 6px;
            background: var(--brand-green);
            border-radius: 50%;
            animation: blink 2s ease-in-out infinite;
        }

        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.25; }
        }

        /* Headings */
        .form-title {
            font-family: 'Rajdhani', sans-serif;
            font-size: 2rem;
            font-weight: 700;
            color: var(--white);
            line-height: 1.1;
            margin-bottom: 0.4rem;
        }

        .form-title span { color: var(--brand-green); }

        .form-sub {
            font-size: 13px;
            color: var(--white-70);
            margin-bottom: 2rem;
        }

        /* Alert */
        .alert-error {
            background: rgba(220, 38, 38, 0.10);
            border: 1px solid rgba(220, 38, 38, 0.30);
            color: #fca5a5;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 13px;
            margin-bottom: 1.5rem;
        }

        .alert-error ul { padding-left: 1rem; }

        /* Form fields */
        .field { margin-bottom: 1.25rem; }

        .field label {
            display: block;
            font-size: 10px;
            font-weight: 500;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--brand-amber);
            margin-bottom: 7px;
        }

        .field input {
            width: 100%;
            padding: 13px 16px;
            background: var(--white-08);
            border: 1px solid var(--white-15);
            border-radius: 10px;
            color: var(--white);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s, background 0.2s;
        }

        .field input::placeholder { color: var(--white-40); }

        .field input:focus {
            border-color: var(--brand-green);
            background: rgba(57, 230, 66, 0.05);
            box-shadow: 0 0 0 3px rgba(57, 230, 66, 0.12);
        }

        /* Remember row */
        .remember-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 1.75rem;
        }

        .remember-row input[type="checkbox"] {
            width: 16px; height: 16px;
            accent-color: var(--brand-green);
            cursor: pointer;
        }

        .remember-row label {
            font-size: 12px;
            color: var(--white-70);
            cursor: pointer;
        }

        /* Submit button */
        .btn-submit {
            width: 100%;
            padding: 14px;
            background: var(--brand-green);
            color: var(--brand-dark);
            border: none;
            border-radius: 10px;
            font-family: 'Rajdhani', sans-serif;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-submit:hover {
            background: #5af05c;
            transform: translateY(-2px);
        }

        .btn-submit:active { transform: translateY(0); }

        /* Arrow icon */
        .btn-arrow {
            width: 18px; height: 18px;
            border: 2px solid var(--brand-dark);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 1.5rem 0;
        }

        .divider-line {
            flex: 1;
            height: 1px;
            background: var(--white-08);
        }

        .divider-text {
            font-size: 10px;
            color: var(--white-40);
            letter-spacing: 0.08em;
        }

        /* Security row */
        .security-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
        }

        .sec-item {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 10px;
            color: var(--white-40);
            letter-spacing: 0.05em;
        }

        .sec-item svg { opacity: 0.5; }

        /* Footer note */
        .footer-note {
            text-align: center;
            font-size: 10px;
            color: var(--white-40);
            line-height: 1.7;
            margin-top: 1.5rem;
        }

        /* ─── RESPONSIVE ─── */
        @media (max-width: 768px) {
            .visual { display: none; }
            .form-panel {
                width: 100%;
                padding: 2rem 1.5rem;
            }
        }
    </style>
</head>
<body>

<div class="page">

    <!-- ── LEFT: Visual Panel ── -->
    <div class="visual">
        <div class="visual-bg"></div>
        <div class="orb-green"></div>
        <div class="orb-amber"></div>

        <!-- Road / route SVG decoration -->
        <svg class="road-svg" viewBox="0 0 600 700" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice">
            <path d="M -20 500 Q 150 400 300 350 Q 450 300 620 200" stroke="#f5b942" stroke-width="2" fill="none"/>
            <path d="M -20 550 Q 200 450 380 400 Q 500 370 620 300" stroke="#39e642" stroke-width="1.5" fill="none"/>
            <circle cx="300" cy="350" r="6" fill="#f5b942"/>
            <circle cx="200" cy="430" r="4" fill="#39e642"/>
            <circle cx="420" cy="320" r="4" fill="#f5b942"/>
            <circle cx="500" cy="270" r="3" fill="#39e642"/>
            <!-- Grid dots -->
            <circle cx="80" cy="150" r="2" fill="#ffffff"/>
            <circle cx="180" cy="200" r="1.5" fill="#ffffff"/>
            <circle cx="350" cy="120" r="2" fill="#ffffff"/>
            <circle cx="480" cy="180" r="1.5" fill="#ffffff"/>
            <circle cx="100" cy="300" r="1.5" fill="#ffffff"/>
            <circle cx="550" cy="100" r="2" fill="#ffffff"/>
        </svg>

        <!-- Content -->
        <div class="visual-logo" style="position:relative;z-index:2;">
            <img src="{{ asset('img/logo.png') }}" alt="White Odisha Travels"
                 onerror="this.style.display='none'; document.getElementById('logo-fallback').style.display='flex';">
            <div class="logo-svg-fallback" id="logo-fallback" style="display:none;">
                <div class="logo-icon">
                    <svg width="30" height="20" viewBox="0 0 30 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M2 14 Q8 8 15 9 Q22 10 28 6" stroke="#1a1050" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                        <circle cx="8" cy="16" r="3" fill="#1a1050"/>
                        <circle cx="22" cy="16" r="3" fill="#1a1050"/>
                    </svg>
                </div>
            </div>
        </div>

        <h1 class="visual-brand-name" style="position:relative;z-index:2;">
            White <span>Odisha</span><br>Travels
        </h1>
        <p class="visual-tagline" style="position:relative;z-index:2;">Travel Service in Odisha</p>
        <p class="visual-desc" style="position:relative;z-index:2;">
            Your complete admin command centre. Manage bookings, messages, and travel services securely from one place.
        </p>

        <div class="dest-chips">
            <span class="chip">Puri</span>
            <span class="chip">Konark</span>
            <span class="chip">Bhubaneswar</span>
            <span class="chip">Chilika Lake</span>
            <span class="chip">Daringbadi</span>
            <span class="chip">Simlipal</span>
        </div>
    </div>

    <!-- ── RIGHT: Form Panel ── -->
    <div class="form-panel">

        <div class="secure-badge">
            <div class="badge-dot"></div>
            Secure Admin Portal
        </div>

        <h2 class="form-title">Welcome<br><span>Back</span></h2>
        <p class="form-sub">Enter your authorization credentials to continue.</p>

        @if($errors->any())
        <div class="alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf

            <div class="field">
                <label for="email">Admin Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="admin@whiteodishatravels.com"
                    required
                    autofocus>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="••••••••••••"
                    required>
            </div>

            <div class="remember-row">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Keep me signed in</label>
            </div>

            <button type="submit" class="btn-submit">
                Authenticate Session
                <div class="btn-arrow">
                    <svg width="10" height="10" viewBox="0 0 10 10" fill="none">
                        <path d="M2 5h6M6 3l2 2-2 2" stroke="#0f0a2e" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
            </button>
        </form>

        <div class="divider">
            <div class="divider-line"></div>
            <span class="divider-text">SECURED CONNECTION</span>
            <div class="divider-line"></div>
        </div>

        <div class="security-row">
            <div class="sec-item">
                <svg width="12" height="12" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="3" y="7" width="10" height="7" rx="1.5" stroke="rgba(255,255,255,0.6)" stroke-width="1.3"/>
                    <path d="M5 7V5a3 3 0 016 0v2" stroke="rgba(255,255,255,0.6)" stroke-width="1.3" stroke-linecap="round"/>
                </svg>
                256-bit SSL
            </div>
            <div class="sec-item">
                <svg width="12" height="12" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="8" cy="8" r="5.5" stroke="rgba(255,255,255,0.6)" stroke-width="1.3"/>
                    <path d="M8 5v3l2 1.5" stroke="rgba(255,255,255,0.6)" stroke-width="1.3" stroke-linecap="round"/>
                </svg>
                Session Logged
            </div>
            <div class="sec-item">
                <svg width="12" height="12" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8 2L3 4.5v4C3 11.5 5.5 13.5 8 14c2.5-.5 5-2.5 5-5.5v-4L8 2z" stroke="rgba(255,255,255,0.6)" stroke-width="1.3"/>
                </svg>
                Restricted
            </div>
        </div>

        <p class="footer-note">
            Strictly for authorized personnel only.<br>
            All activity is monitored &amp; recorded.
        </p>

    </div>
</div>

</body>
</html>