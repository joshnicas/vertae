<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Vertae</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #2d1b69;
            --primary-light: #4a2c8c;
            --accent: #ff6b9d;
            --bg-light: #f8f9fa;
            --text-dark: #1a1a1a;
            --text-gray: #666;
            --shadow: 0 4px 6px rgba(0,0,0,0.07);
            --shadow-lg: 0 10px 30px rgba(0,0,0,0.12);
        }

        body {
            font-family: 'Jost', sans-serif;
            min-height: 100vh;
            background: #0d0a1a;
            display: flex;
            overflow: hidden;
        }

        /* ── LEFT PANEL ── */
        .left-panel {
            flex: 1;
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 3rem;
            background: linear-gradient(145deg, #1a0f3c 0%, #2d1b69 50%, #4a2c8c 100%);
            overflow: hidden;
        }

        /* animated orbs */
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.35;
            animation: drift 8s ease-in-out infinite alternate;
        }
        .orb-1 { width: 320px; height: 320px; background: #ff6b9d; top: -80px; left: -80px; animation-delay: 0s; }
        .orb-2 { width: 240px; height: 240px; background: #8b5cf6; bottom: 60px; right: -60px; animation-delay: 2s; }
        .orb-3 { width: 180px; height: 180px; background: #06b6d4; top: 50%; left: 60%; animation-delay: 4s; }

        @keyframes drift {
            0%   { transform: translate(0, 0) scale(1); }
            100% { transform: translate(30px, 20px) scale(1.08); }
        }

        /* geometric grid lines */
        .grid-lines {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);
            background-size: 60px 60px;
        }

        .left-content {
            position: relative;
            z-index: 2;
            text-align: center;
            color: white;
        }

        .brand-logo {
            width: 80px;
            height: 80px;
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            backdrop-filter: blur(10px);
            animation: logoFloat 4s ease-in-out infinite;
        }

        @keyframes logoFloat {
            0%, 100% { transform: translateY(0); }
            50%       { transform: translateY(-8px); }
        }

        .brand-logo svg { width: 50px; height: 50px; }

        .left-content h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(36px, 5vw, 56px);
            font-weight: 300;
            letter-spacing: 6px;
            text-transform: lowercase;
            line-height: 1;
            margin-bottom: 1rem;
        }

        .left-content .tagline {
            font-size: 13px;
            font-weight: 300;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.55);
            margin-bottom: 3rem;
        }

        .feature-list {
            list-style: none;
            text-align: left;
            display: inline-block;
        }

        .feature-list li {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 14px;
            font-weight: 300;
            color: rgba(255,255,255,0.7);
            margin-bottom: 1rem;
            letter-spacing: 0.5px;
        }

        .feature-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--accent);
            flex-shrink: 0;
        }

        /* decorative diagonal stripe */
        .left-panel::after {
            content: '';
            position: absolute;
            top: 0; right: -1px;
            width: 60px; height: 100%;
            background: #0d0a1a;
            clip-path: polygon(100% 0, 100% 100%, 0 100%);
        }

        /* ── RIGHT PANEL ── */
        .right-panel {
            width: min(480px, 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 3rem 3.5rem;
            background: #0d0a1a;
            position: relative;
        }

        .back-link {
            position: absolute;
            top: 2rem; left: 3.5rem;
            color: rgba(255,255,255,0.35);
            text-decoration: none;
            font-size: 13px;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: color 0.3s;
        }
        .back-link:hover { color: rgba(255,255,255,0.7); }

        .form-header {
            margin-bottom: 2.5rem;
        }

        .form-header h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 38px;
            font-weight: 300;
            color: white;
            letter-spacing: 1px;
            line-height: 1.1;
            margin-bottom: 0.5rem;
        }

        .form-header h2 em {
            font-style: italic;
            color: var(--accent);
        }

        .form-header p {
            font-size: 14px;
            color: rgba(255,255,255,0.4);
            font-weight: 300;
            letter-spacing: 0.3px;
        }

        /* tabs */
        .auth-tabs {
            display: flex;
            gap: 0;
            margin-bottom: 2.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .tab-btn {
            flex: 1;
            background: none;
            border: none;
            padding: 0.75rem 0;
            font-family: 'Jost', sans-serif;
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.35);
            cursor: pointer;
            position: relative;
            transition: color 0.3s;
        }

        .tab-btn::after {
            content: '';
            position: absolute;
            bottom: -1px; left: 0;
            width: 100%; height: 2px;
            background: var(--accent);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .tab-btn.active {
            color: white;
        }

        .tab-btn.active::after {
            transform: scaleX(1);
        }

        /* form */
        .auth-form { display: none; }
        .auth-form.visible { display: block; animation: fadeUp 0.4s ease; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .form-group label {
            display: block;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.45);
            margin-bottom: 0.6rem;
        }

        .form-group input {
            width: 100%;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 10px;
            padding: 0.9rem 1.2rem;
            font-family: 'Jost', sans-serif;
            font-size: 15px;
            font-weight: 300;
            color: white;
            outline: none;
            transition: all 0.3s ease;
        }

        .form-group input::placeholder { color: rgba(255,255,255,0.2); }

        .form-group input:focus {
            border-color: rgba(255,107,157,0.6);
            background: rgba(255,107,157,0.05);
            box-shadow: 0 0 0 3px rgba(255,107,157,0.1);
        }

        .password-wrapper {
            position: relative;
        }

        .toggle-pw {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: rgba(255,255,255,0.3);
            cursor: pointer;
            font-size: 18px;
            transition: color 0.3s;
            line-height: 1;
        }
        .toggle-pw:hover { color: rgba(255,255,255,0.7); }

        .form-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
        }

        .remember-me input[type="checkbox"] {
            width: 16px; height: 16px;
            accent-color: var(--accent);
            cursor: pointer;
        }

        .remember-me span {
            font-size: 13px;
            color: rgba(255,255,255,0.4);
            font-weight: 300;
        }

        .forgot-link {
            font-size: 13px;
            color: rgba(255,107,157,0.7);
            text-decoration: none;
            transition: color 0.3s;
        }
        .forgot-link:hover { color: var(--accent); }

        .submit-btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, var(--accent) 0%, #c44b7a 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-family: 'Jost', sans-serif;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 3px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);
            transition: left 0.5s ease;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255,107,157,0.4);
        }

        .submit-btn:hover::before { left: 100%; }

        .divider {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 1.75rem 0;
        }

        .divider-line {
            flex: 1;
            height: 1px;
            background: rgba(255,255,255,0.08);
        }

        .divider-text {
            font-size: 11px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.25);
        }

        .social-btns {
            display: flex;
            gap: 0.75rem;
        }

        .social-btn {
            flex: 1;
            padding: 0.75rem;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 10px;
            color: rgba(255,255,255,0.6);
            font-family: 'Jost', sans-serif;
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .social-btn:hover {
            background: rgba(255,255,255,0.1);
            border-color: rgba(255,255,255,0.2);
            color: white;
            transform: translateY(-2px);
        }

        /* name row in register */
        .two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }

        /* toast */
        .toast {
            position: fixed;
            bottom: 2rem; right: 2rem;
            background: white;
            color: var(--text-dark);
            padding: 1rem 1.5rem;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 500;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            transform: translateY(80px);
            opacity: 0;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            z-index: 999;
            border-left: 4px solid var(--accent);
        }

        .toast.show { transform: translateY(0); opacity: 1; }

        /* responsive */
        @media (max-width: 768px) {
            .left-panel { display: none; }
            .right-panel { width: 100%; padding: 2rem 1.5rem; }
            .back-link { left: 1.5rem; }
        }
    </style>
</head>
<body>

    <!-- LEFT PANEL -->
    <div class="left-panel">
        <div class="grid-lines"></div>
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>

        <div class="left-content">
            <div class="brand-logo">
                <!-- shield icon matching Vertae logo shape -->
                <svg viewBox="0 0 195 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M191.16 0H0V116.68C0.78 131.3 5.11 145.52 12.62 158.09C19.71 170.02 29.79 179.89 41.86 186.73C57 195.34 75.66 199.81 97.47 200H97.53C119.34 199.81 138.05 195.34 153.14 186.73C165.21 179.89 175.29 170.02 182.38 158.09C189.88 145.53 194.21 131.34 195 116.73V0H191.16Z" fill="white" fill-opacity="0.9"/>
                </svg>
            </div>
            <h1>vertae</h1>
            <p class="tagline">Luxury Redefined</p>

            <ul class="feature-list">
                <li><span class="feature-dot"></span>Curated luxury fashion collections</li>
                <li><span class="feature-dot"></span>Exclusive member-only drops</li>
                <li><span class="feature-dot"></span>Personal styling consultations</li>
                <li><span class="feature-dot"></span>Priority order & delivery tracking</li>
            </ul>
        </div>
    </div>

    <!-- RIGHT PANEL -->
    <div class="right-panel">
        <a href="{{ route('clienthome') }}" class="back-link">← Back to store</a>

        <div class="form-header">
            <h2>Welcome <em>back.</em></h2>
            <p>Sign in to your Vertae account to continue.</p>
        </div>

        <!-- Tabs -->
        <div class="auth-tabs">
            <button class="tab-btn active" data-tab="login">Sign In</button>
            <button class="tab-btn" data-tab="register">Create Account</button>
        </div>

        <!-- LOGIN FORM -->
        <form class="auth-form visible" id="login-form" action="{{ route('ClientLogin') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="login-email">Email Address</label>
                <input type="email" id="login-email" name="email" placeholder="your@email.com" required>
            </div>
            <div class="form-group">
                <label for="login-password">Password</label>
                <div class="password-wrapper">
                    <input type="password" id="login-password" name="password" placeholder="••••••••" required>
                    <button type="button" class="toggle-pw" data-target="login-password">👁</button>
                </div>
            </div>
            <div class="form-row">
                <label class="remember-me">
                    <input type="checkbox">
                    <span>Remember me</span>
                </label>
                <a href="#" class="forgot-link">Forgot password?</a>
            </div>
            <button type="submit" class="submit-btn">Sign In</button>

            <div class="divider">
                <div class="divider-line"></div>
                <span class="divider-text">or continue with</span>
                <div class="divider-line"></div>
            </div>

            <div class="social-btns">
                <button type="button" class="social-btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
                    Google
                </button>
                <button type="button" class="social-btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    Facebook
                </button>
            </div>
        </form>

        <!-- REGISTER FORM -->
        <form class="auth-form" id="register-form" action="{{ route('Clientregister') }}" method="POST">
            @csrf
            <div class="two-col">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" placeholder="Jane" required>
                </div>
                
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="jane@email.com" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <div class="password-wrapper">
                    <input type="password" id="reg-password" name="password" placeholder="Min. 8 characters" required>
                    <button type="button" class="toggle-pw" data-target="reg-password">👁</button>
                </div>
            </div>
            <div class="form-group">
                <label>Confirm Password</label>
                <div class="password-wrapper">
                    <input type="password" id="reg-confirm" name="password_confirmation" placeholder="Repeat password" required>
                    <button type="button" class="toggle-pw" data-target="reg-confirm">👁</button>
                </div>
            </div>
            <button type="submit" class="submit-btn" style="margin-top:0.5rem;">Create Account</button>
        </form>
        @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li style="color: red; margin-top: 1rem;">{{ $error }}</li>
                @endforeach
            </ul>

        @endif
    </div>

    <!-- Toast -->
    <div class="toast" id="toast"></div>

    <script>
        // Tab switching
        const tabBtns = document.querySelectorAll('.tab-btn');
        const forms   = document.querySelectorAll('.auth-form');

        tabBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                tabBtns.forEach(b => b.classList.remove('active'));
                forms.forEach(f => f.classList.remove('visible'));
                btn.classList.add('active');
                document.getElementById(btn.dataset.tab + '-form').classList.add('visible');
            });
        });

        // Password visibility toggle
        document.querySelectorAll('.toggle-pw').forEach(btn => {
            btn.addEventListener('click', () => {
                const input = document.getElementById(btn.dataset.target);
                input.type = input.type === 'password' ? 'text' : 'password';
                btn.textContent = input.type === 'password' ? '👁' : '🙈';
            });
        });

        // Toast helper
        function showToast(msg) {
            const t = document.getElementById('toast');
            t.textContent = msg;
            t.classList.add('show');
            setTimeout(() => t.classList.remove('show'), 3500);
        }

        // Login
       

        // Register
    
    </script>
</body>
</html>