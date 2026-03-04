<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Vertae</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --primary: #2d1b69;
            --primary-light: #4a2c8c;
            --accent: #ff6b9d;
            --dark: #0d0a1a;
            --surface: rgba(255,255,255,0.04);
            --border: rgba(255,255,255,0.08);
            --text-muted: rgba(255,255,255,0.4);
            --text-soft: rgba(255,255,255,0.7);
        }

        body {
            font-family: 'Jost', sans-serif;
            background: var(--dark);
            color: white;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ── AMBIENT BG ── */
        .bg-orbs { position: fixed; inset: 0; pointer-events: none; z-index: 0; overflow: hidden; }
        .orb {
            position: absolute; border-radius: 50%;
            filter: blur(80px); opacity: 0.18;
            animation: drift 10s ease-in-out infinite alternate;
        }
        .orb-1 { width: 500px; height: 500px; background: #ff6b9d; top: -150px; left: -150px; }
        .orb-2 { width: 400px; height: 400px; background: #8b5cf6; bottom: 100px; right: -100px; animation-delay: 3s; }
        .orb-3 { width: 300px; height: 300px; background: #06b6d4; top: 40%; left: 55%; animation-delay: 6s; }

        @keyframes drift {
            0%   { transform: translate(0,0) scale(1); }
            100% { transform: translate(40px,30px) scale(1.1); }
        }

        .grid-overlay {
            position: fixed; inset: 0; pointer-events: none; z-index: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.025) 1px, transparent 1px);
            background-size: 60px 60px;
        }

        /* ── NAVBAR ── */
        #top {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 3rem; height: 72px;
            background: rgba(13,10,26,0.85);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
        }

        .brand { display: flex; align-items: center; gap: 0.75rem; text-decoration: none; }

        .logo-icon {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            border: 1px solid rgba(255,255,255,0.15);
        }
        .logo-icon svg { width: 22px; height: 22px; }

        .brand_name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 26px; font-weight: 400;
            letter-spacing: 4px; color: white;
        }

        .search_bar { flex: 1; max-width: 380px; margin: 0 2rem; }
        .search {
            width: 100%;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 50px;
            padding: 0.6rem 1.25rem;
            font-family: 'Jost', sans-serif;
            font-size: 14px; font-weight: 300; color: white;
            outline: none; transition: all 0.3s ease;
        }
        .search::placeholder { color: var(--text-muted); }
        .search:focus {
            border-color: rgba(255,107,157,0.5);
            background: rgba(255,107,157,0.04);
            box-shadow: 0 0 0 3px rgba(255,107,157,0.08);
        }

        .nav_links { display: flex; align-items: center; gap: 2rem; }
        .nav_links a {
            color: var(--text-soft); text-decoration: none;
            font-size: 13px; font-weight: 400;
            letter-spacing: 1.5px; text-transform: uppercase;
            position: relative; transition: color 0.3s;
        }
        .nav_links a::after {
            content: ''; position: absolute; bottom: -4px; left: 0;
            width: 0; height: 1px; background: var(--accent);
            transition: width 0.3s ease;
        }
        .nav_links a:hover { color: white; }
        .nav_links a:hover::after { width: 100%; }
        .nav-login {
            padding: 0.5rem 1.25rem;
            background: linear-gradient(135deg, var(--accent) 0%, #c44b7a 100%);
            border-radius: 50px; color: white !important; font-weight: 500;
        }
        .nav-login::after { display: none !important; }

        .option_bar { display: none; cursor: pointer; flex-direction: column; gap: 5px; }
        .option_bar span { display: block; width: 22px; height: 2px; background: white; border-radius: 2px; }

        /* ── PROGRESS BAR ── */
        .checkout-progress {
            position: relative; z-index: 1;
            margin-top: 72px;
            background: rgba(13,10,26,0.6);
            border-bottom: 1px solid var(--border);
            padding: 1.25rem 3rem;
            display: flex; align-items: center; justify-content: center;
            gap: 0;
        }

        .progress-step {
            display: flex; align-items: center; gap: 0.6rem;
        }

        .step-circle {
            width: 32px; height: 32px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: 600;
            border: 1px solid var(--border);
            background: var(--surface);
            color: var(--text-muted);
            transition: all 0.3s ease;
            flex-shrink: 0;
        }

        .step-circle.done {
            background: linear-gradient(135deg, var(--accent) 0%, #c44b7a 100%);
            border-color: transparent;
            color: white;
        }

        .step-circle.active {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            border-color: rgba(255,107,157,0.4);
            color: white;
            box-shadow: 0 0 0 3px rgba(255,107,157,0.15);
        }

        .step-label {
            font-size: 11px; font-weight: 500;
            letter-spacing: 1.5px; text-transform: uppercase;
            color: var(--text-muted);
        }
        .step-label.active { color: white; }
        .step-label.done { color: var(--accent); }

        .step-line {
            width: 60px; height: 1px;
            background: var(--border);
            margin: 0 0.75rem;
        }
        .step-line.done { background: var(--accent); }

        /* ── PAGE ── */
        .content {
            position: relative; z-index: 1;
            max-width: 1300px; margin: 0 auto;
            padding: 3rem 3rem 5rem;
        }

        .page-header { margin-bottom: 2.5rem; }
        .page-eyebrow {
            font-size: 10px; font-weight: 600;
            letter-spacing: 4px; text-transform: uppercase;
            color: var(--accent); margin-bottom: 0.5rem;
        }
        .page-header h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(32px, 4vw, 50px);
            font-weight: 300; line-height: 1.05;
        }
        .page-header h1 em { font-style: italic; color: var(--accent); }

        /* ── MAIN GRID ── */
        .checkout-grid {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 2.5rem;
            align-items: start;
        }

        /* ── LEFT COLUMN ── */
        .checkout-left { display: flex; flex-direction: column; gap: 1.5rem; }

        /* section card */
        .checkout-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 2rem;
            transition: border-color 0.3s;
        }
        .checkout-card:focus-within { border-color: rgba(255,107,157,0.2); }

        .card-header { margin-bottom: 1.5rem; }
        .card-eyebrow {
            font-size: 10px; font-weight: 600;
            letter-spacing: 3px; text-transform: uppercase;
            color: var(--accent); margin-bottom: 0.3rem;
        }
        .card-header h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 24px; font-weight: 300; color: white;
        }
        .card-header h2 em { font-style: italic; color: var(--accent); }

        /* form elements */
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .form-row-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem; }

        .form-group { margin-bottom: 1rem; }
        .form-group:last-child { margin-bottom: 0; }

        .form-group label {
            display: block;
            font-size: 10px; font-weight: 600;
            letter-spacing: 2px; text-transform: uppercase;
            color: var(--text-muted); margin-bottom: 0.55rem;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            background: rgba(255,255,255,0.05);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0.8rem 1rem;
            font-family: 'Jost', sans-serif;
            font-size: 14px; font-weight: 300; color: white;
            outline: none; transition: all 0.3s ease;
            appearance: none;
        }
        .form-group input::placeholder { color: var(--text-muted); }
        .form-group select { cursor: pointer; }
        .form-group select option { background: #1a0f3c; }
        .form-group input:focus,
        .form-group select:focus {
            border-color: rgba(255,107,157,0.5);
            background: rgba(255,107,157,0.04);
            box-shadow: 0 0 0 3px rgba(255,107,157,0.08);
        }

        /* shipping options */
        .shipping-options { display: flex; flex-direction: column; gap: 0.75rem; }

        .shipping-option {
            display: flex; align-items: center; justify-content: space-between;
            padding: 1rem 1.25rem;
            background: rgba(255,255,255,0.03);
            border: 1px solid var(--border);
            border-radius: 12px;
            cursor: pointer; transition: all 0.25s ease;
        }
        .shipping-option:hover { border-color: rgba(255,107,157,0.25); }
        .shipping-option.selected {
            border-color: rgba(255,107,157,0.5);
            background: rgba(255,107,157,0.06);
        }

        .shipping-left { display: flex; align-items: center; gap: 0.875rem; }

        .radio-dot {
            width: 18px; height: 18px;
            border-radius: 50%;
            border: 1px solid var(--border);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; transition: all 0.25s ease;
        }
        .shipping-option.selected .radio-dot {
            border-color: var(--accent);
            background: var(--accent);
        }
        .radio-dot::after {
            content: '';
            width: 7px; height: 7px;
            border-radius: 50%; background: white;
            opacity: 0; transform: scale(0);
            transition: all 0.25s ease;
        }
        .shipping-option.selected .radio-dot::after { opacity: 1; transform: scale(1); }

        .shipping-info h4 {
            font-size: 13px; font-weight: 500; color: white;
        }
        .shipping-info p {
            font-size: 11px; font-weight: 300; color: var(--text-muted);
            margin-top: 0.1rem;
        }

        .shipping-price {
            font-family: 'Cormorant Garamond', serif;
            font-size: 17px; color: white;
        }
        .shipping-option.selected .shipping-price { color: var(--accent); }

        /* payment method tabs */
        .payment-tabs {
            display: flex; gap: 0.75rem; margin-bottom: 1.5rem;
        }

        .pay-tab {
            flex: 1; padding: 0.75rem;
            background: rgba(255,255,255,0.03);
            border: 1px solid var(--border);
            border-radius: 10px;
            cursor: pointer; transition: all 0.25s ease;
            display: flex; align-items: center; justify-content: center; gap: 0.5rem;
            font-family: 'Jost', sans-serif;
            font-size: 12px; font-weight: 500;
            letter-spacing: 1px; color: var(--text-muted);
        }
        .pay-tab:hover { border-color: rgba(255,107,157,0.25); color: var(--text-soft); }
        .pay-tab.active {
            border-color: rgba(255,107,157,0.5);
            background: rgba(255,107,157,0.06);
            color: white;
        }
        .pay-tab span { font-size: 18px; }

        .card-number-wrap { position: relative; }
        .card-icons {
            position: absolute; right: 1rem; top: 50%; transform: translateY(-50%);
            display: flex; gap: 0.4rem;
        }
        .card-icons span {
            font-size: 18px; line-height: 1;
        }

        /* ── ORDER SUMMARY ── */
        .order-summary {
            position: sticky; top: 90px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 2rem;
        }

        .summary-eyebrow {
            font-size: 10px; font-weight: 600;
            letter-spacing: 3px; text-transform: uppercase;
            color: var(--text-muted); margin-bottom: 0.4rem;
        }
        .order-summary h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 26px; font-weight: 300; color: white;
            margin-bottom: 1.5rem;
        }

        /* order items */
        .order-items { margin-bottom: 1.5rem; }

        .order-item {
            display: flex; gap: 0.875rem;
            padding: 0.875rem 0;
            border-bottom: 1px solid var(--border);
        }
        .order-item:last-child { border-bottom: none; }

        .order-item-img {
            width: 52px; height: 52px;
            background: linear-gradient(145deg, #1a0f3c 0%, #2d1b69 100%);
            border-radius: 10px;
            border: 1px solid var(--border);
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; flex-shrink: 0; position: relative;
        }
        .order-item-img::before {
            content: '';
            position: absolute; inset: 0; border-radius: 10px;
            background: radial-gradient(circle at 60% 35%, rgba(255,107,157,0.2) 0%, transparent 70%);
        }
        .order-item-img span { position: relative; z-index: 1; }

        .order-item-qty {
            position: absolute; top: -6px; right: -6px;
            width: 18px; height: 18px;
            background: var(--accent); border-radius: 50%;
            font-size: 10px; font-weight: 600;
            display: flex; align-items: center; justify-content: center;
            z-index: 2;
        }

        .order-item-details { flex: 1; }
        .order-item-details h4 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 15px; font-weight: 400; color: white;
            margin-bottom: 0.2rem;
        }
        .order-item-details p {
            font-size: 11px; font-weight: 300; color: var(--text-muted);
        }

        .order-item-price {
            font-family: 'Cormorant Garamond', serif;
            font-size: 16px; color: white; white-space: nowrap;
        }

        /* totals */
        .summary-row {
            display: flex; justify-content: space-between;
            padding: 0.6rem 0;
            border-bottom: 1px solid var(--border);
        }
        .summary-row:last-of-type { border-bottom: none; }
        .summary-row span:first-child {
            font-size: 12px; font-weight: 300; color: var(--text-muted);
        }
        .summary-row span:last-child {
            font-size: 13px; font-weight: 500; color: white;
        }
        .summary-total {
            font-family: 'Cormorant Garamond', serif !important;
            font-size: 20px !important; font-weight: 400 !important;
            color: white !important;
        }
        #sum-discount { color: var(--accent) !important; }

        .divider { height: 1px; background: var(--border); margin: 1rem 0; }

        /* place order btn */
        .place-order-btn {
            width: 100%; padding: 1rem;
            background: linear-gradient(135deg, var(--accent) 0%, #c44b7a 100%);
            color: white; border: none; border-radius: 12px;
            font-family: 'Jost', sans-serif;
            font-size: 12px; font-weight: 600;
            letter-spacing: 2.5px; text-transform: uppercase;
            cursor: pointer; margin-top: 1.25rem;
            transition: all 0.3s ease; position: relative; overflow: hidden;
        }
        .place-order-btn::before {
            content: ''; position: absolute; top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);
            transition: left 0.5s ease;
        }
        .place-order-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(255,107,157,0.4); }
        .place-order-btn:hover::before { left: 100%; }

        .secure-note {
            display: flex; align-items: center; justify-content: center;
            gap: 0.4rem; margin-top: 0.875rem;
            font-size: 11px; font-weight: 300;
            color: var(--text-muted); letter-spacing: 0.5px;
        }

        /* ── SUCCESS OVERLAY ── */
        .success-overlay {
            display: none;
            position: fixed; inset: 0;
            z-index: 200;
            background: rgba(13,10,26,0.96);
            backdrop-filter: blur(20px);
            align-items: center; justify-content: center;
            flex-direction: column; text-align: center;
            padding: 2rem;
        }
        .success-overlay.show { display: flex; animation: fadeIn 0.4s ease; }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

        .success-icon {
            width: 90px; height: 90px;
            background: linear-gradient(135deg, var(--accent) 0%, #c44b7a 100%);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 42px; margin: 0 auto 1.5rem;
            animation: popIn 0.5s cubic-bezier(0.175,0.885,0.32,1.275) 0.2s both;
        }

        @keyframes popIn {
            from { transform: scale(0); opacity: 0; }
            to   { transform: scale(1); opacity: 1; }
        }

        .success-overlay h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(32px, 5vw, 52px);
            font-weight: 300; color: white; margin-bottom: 0.75rem;
        }
        .success-overlay h2 em { font-style: italic; color: var(--accent); }

        .success-overlay p {
            font-size: 15px; font-weight: 300;
            color: var(--text-soft); max-width: 460px;
            line-height: 1.7; margin-bottom: 2rem;
        }

        .order-ref {
            font-size: 11px; font-weight: 500;
            letter-spacing: 3px; text-transform: uppercase;
            color: var(--accent); margin-bottom: 2.5rem;
        }

        .success-btns { display: flex; gap: 1rem; flex-wrap: wrap; justify-content: center; }

        .btn-primary {
            padding: 0.9rem 2rem;
            background: linear-gradient(135deg, var(--accent) 0%, #c44b7a 100%);
            color: white; border: none; border-radius: 50px;
            font-family: 'Jost', sans-serif;
            font-size: 12px; font-weight: 600;
            letter-spacing: 2px; text-transform: uppercase;
            text-decoration: none; cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(255,107,157,0.4); }

        .btn-outline {
            padding: 0.9rem 2rem;
            background: transparent;
            color: white; border: 1px solid rgba(255,255,255,0.2);
            border-radius: 50px;
            font-family: 'Jost', sans-serif;
            font-size: 12px; font-weight: 500;
            letter-spacing: 2px; text-transform: uppercase;
            text-decoration: none; cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-outline:hover { border-color: rgba(255,255,255,0.5); background: rgba(255,255,255,0.05); }

        /* toast */
        .toast {
            position: fixed; bottom: 2rem; right: 2rem;
            background: white; color: #1a1a1a;
            padding: 1rem 1.5rem; border-radius: 12px;
            font-size: 14px; font-weight: 500;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            transform: translateY(80px); opacity: 0;
            transition: all 0.4s cubic-bezier(0.175,0.885,0.32,1.275);
            z-index: 999; border-left: 4px solid var(--accent);
        }
        .toast.show { transform: translateY(0); opacity: 1; }

        /* ── RESPONSIVE ── */
        @media (max-width: 1024px) {
            .checkout-grid { grid-template-columns: 1fr; }
            .order-summary { position: static; }
        }
        @media (max-width: 768px) {
            #top { padding: 0 1.25rem; }
            .search_bar, .nav_links { display: none; }
            .option_bar { display: flex; }
            .checkout-progress { padding: 1rem 1.25rem; gap: 0; }
            .step-label { display: none; }
            .step-line { width: 30px; margin: 0 0.4rem; }
            .content { padding: 2rem 1.25rem 4rem; }
            .form-row, .form-row-3 { grid-template-columns: 1fr; }
            .checkout-card { padding: 1.5rem; }
        }
    </style>
</head>
<body>

    <div class="bg-orbs">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
    </div>
    <div class="grid-overlay"></div>

    <!-- ── NAVBAR ── -->
    <div id="top">
        <div class="option_bar"><span></span><span></span><span></span></div>

        <a class="brand" href="{{ route('clienthome') }}">
            <div class="logo-icon">
                <svg viewBox="0 0 195 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M191.16 0H0V116.68C0.78 131.3 5.11 145.52 12.62 158.09C19.71 170.02 29.79 179.89 41.86 186.73C57 195.34 75.66 199.81 97.47 200H97.53C119.34 199.81 138.05 195.34 153.14 186.73C165.21 179.89 175.29 170.02 182.38 158.09C189.88 145.53 194.21 131.34 195 116.73V0H191.16Z" fill="white" fill-opacity="0.9"/>
                </svg>
            </div>
            <div class="brand_name">vertae</div>
        </a>

        <div class="search_bar">
            <input type="text" class="search" placeholder="Search luxury fashion…" />
        </div>

        <div class="nav_links">
            <a href="{{ route('clienthome') }}">Products</a>
            <a href="{{ route('cart') }}">Cart</a>
            <a href="{{ route('about') }}">About</a>
            <a href="{{ route('contacts') }}">Contact</a>
             @guest
            <a href="{{ route('showClientLogin') }}" class="nav-login">Sign In</a>
            @else
            <form action="{{ route('Clientlogout') }}" method="POST">
          @csrf
    
         <button type="submit" class="nav-login">Logout</button>
         </form>
            @endguest
        </div>
    </div>

    <!-- ── PROGRESS ── -->
    <div class="checkout-progress">
        <div class="progress-step">
            <div class="step-circle done">✓</div>
            <span class="step-label done">Cart</span>
        </div>
        <div class="step-line done"></div>
        <div class="progress-step">
            <div class="step-circle active">2</div>
            <span class="step-label active">Checkout</span>
        </div>
        <div class="step-line"></div>
        <div class="progress-step">
            <div class="step-circle">3</div>
            <span class="step-label">Confirmation</span>
        </div>
    </div>

    <!-- ── CONTENT ── -->

<form action="{{ route('order.store') }}" method="POST">
    @csrf
   
     <div class="content">
        <div class="page-header">
            <p class="page-eyebrow">Almost there</p>
            <h1>Secure <em>Checkout</em></h1>
        </div>

        <div class="checkout-grid">

            
            <div class="checkout-left">

        
                <div class="checkout-card">
                    <div class="card-header">
                        <p class="card-eyebrow">Step 1</p>
                        <h2>Shipping <em>Address</em></h2>
                    </div>
                    <div class="form-group">
                        <label>Street Address</label>
                        <input type="text" id="address" placeholder="123 Masaki Peninsula" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>City</label>
                            <input type="text" id="city" placeholder="Dar es Salaam" required>
                        </div>
                        <div class="form-group">
                            <label>Postal Code</label>
                            <input type="text" id="postal" placeholder="11101">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Country</label>
                        <select id="country">
                            <option value="tz">Tanzania</option>
                            <option value="ke">Kenya</option>
                            <option value="ug">Uganda</option>
                            <option value="rw">Rwanda</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>

            </div>

            
            <div class="order-summary">
               
                <p class="summary-eyebrow">Your order</p>
                <h2>Order Summary</h2>
                 @foreach($posts as $post)
                 <input type="hidden" name="post_id" value="{{ $post->id }}">
                <div class="order-item">
                    <div class="order-item-img">
                        <span>
                            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->name }}"   style="width: 100%; height: 100%; object-fit: cover; border-radius:;">
                        </span>
                    
                    </div>
                    <div class="order-item-details">
                        <h4>{{ $post->name }}</h4>
                        <p>{{ $post->description }}</p>
                    </div>
                    <span class="order-item-price">${{ $post->price }}</span>
                </div>

                <input type="hidden" name="quantity" value="1">
                <input type="hidden" name="total_amount" value="{{ $post->price }}">
                <input type="hidden" name="status" value="{{ $post->status }}">
                @endforeach

                

                <div class="summary-row">
                    <span>Subtotal</span>
                    <span id="sum-subtotal">{{ $post->price}} <span style="color: var(--accent);">TZS</span></span>
                </div>
                <div class="summary-row">
                    <span>Shipping</span>
                    <span id="sum-shipping">00.00 <span style="color: var(--accent);">TZS</span></span>
                </div>
                <div class="summary-row">
                    <span>Tax (18%)</span>
                    <span id="sum-tax">00.00 <span style="color: var(--accent);">TZS</span></span>
                </div>
                <div class="summary-row">
                    <span>Discount</span>
                    <span id="sum-discount">-00.00 <span style="color: var(--accent);">TZS</span></span>
                </div>

                <div class="divider"></div>

                <div class="summary-row" style="padding-top:0.25rem;">
                    <span class="summary-total">Total</span>
                    <span class="summary-total" id="sum-total">{{ $post->price }} <span style="color: var(--accent);">TZS</span></span>
                </div>

                <button class="place-order-btn" type="submit">Place Order</button>

                <p class="secure-note">🔒 &nbsp;Secured with 256-bit SSL encryption</p>
            </div>

        </div>
    </div>

   </form>

    <!-- SUCCESS OVERLAY -->
    <div class="success-overlay" id="success-overlay">
        <div class="success-icon">✓</div>
        <h2>Order <em>Confirmed!</em></h2>
        <p>Thank you for your purchase. Your luxury pieces are being prepared with care and will be on their way shortly.</p>
        <p class="order-ref" id="order-ref">Order #VRT-000000</p>
        <div class="success-btns">
            <a href="{{ route('clienthome') }}" class="btn-primary">Continue Shopping</a>
            <a href="#" class="btn-outline">Track My Order</a>
        </div>
    </div>

    <div class="toast" id="toast"></div>

    <script>
        // ── Sample order data (from cart) ──
        const orderItems = [
            { name: "Designer Silk Dress",     brand: "Luxury Brand",     price: 450, qty: 1, emoji: "🎀" },
            { name: "Premium Leather Handbag", brand: "Elite Collection", price: 680, qty: 1, emoji: "👜" },
            { name: "Classic Wool Coat",        brand: "Heritage Fashion", price: 520, qty: 2, emoji: "🧥" },
        ];

        let shippingCost = 15;
        const TAX_RATE   = 0.18;

        // ── Render order items ──
        function renderItems() {
            const container = document.getElementById('order-items');
            container.innerHTML = orderItems.map(item => `
                <div class="order-item">
                    <div class="order-item-img">
                        <span>${item.emoji}</span>
                        <span class="order-item-qty">${item.qty}</span>
                    </div>
                    <div class="order-item-details">
                        <h4>${item.name}</h4>
                        <p>${item.brand}</p>
                    </div>
                    <span class="order-item-price">$${(item.price * item.qty).toFixed(2)}</span>
                </div>
            `).join('');
            updateTotals();
        }

        function updateTotals() {
            const subtotal = orderItems.reduce((s, i) => s + i.price * i.qty, 0);
            const tax      = subtotal * TAX_RATE;
            const total    = subtotal + shippingCost + tax;
            document.getElementById('sum-subtotal').textContent = `$${subtotal.toFixed(2)}`;
            document.getElementById('sum-shipping').textContent = `$${shippingCost.toFixed(2)}`;
            document.getElementById('sum-tax').textContent      = `$${tax.toFixed(2)}`;
            document.getElementById('sum-total').textContent    = `$${total.toFixed(2)}`;
        }

        // ── Shipping selection ──
        function selectShipping(el, cost) {
            document.querySelectorAll('.shipping-option').forEach(o => o.classList.remove('selected'));
            el.classList.add('selected');
            shippingCost = cost;
            updateTotals();
        }

        // ── Payment tab ──
        function selectPayTab(btn) {
            document.querySelectorAll('.pay-tab').forEach(t => t.classList.remove('active'));
            btn.classList.add('active');
        }

        // ── Card formatting ──
        function formatCard(input) {
            let v = input.value.replace(/\D/g, '').substring(0, 16);
            input.value = v.replace(/(.{4})/g, '$1  ').trim();
        }

        function formatExpiry(input) {
            let v = input.value.replace(/\D/g, '').substring(0, 4);
            if (v.length >= 2) v = v.substring(0,2) + ' / ' + v.substring(2);
            input.value = v;
        }

        // ── Toast ──
        function showToast(msg) {
            const t = document.getElementById('toast');
            t.textContent = msg;
            t.classList.add('show');
            setTimeout(() => t.classList.remove('show'), 3500);
        }

        // ── Validation ──
        function validateForm() {
            const required = ['address','city'];
            for (const id of required) {
                const el = document.getElementById(id);
                if (!el.value.trim()) {
                    el.focus();
                    el.style.borderColor = 'rgba(255,107,157,0.8)';
                    showToast('Please fill in all required fields.');
                    setTimeout(() => el.style.borderColor = '', 2000);
                    return false;
                }
            }
            return true;
        }

        // ── Place order ──
       
        renderItems();
    </script>
</body>
</html>

<!--

 <form action="{{ route('order.store') }}" method="POST">
    @csrf
   
     <div class="content">
        <div class="page-header">
            <p class="page-eyebrow">Almost there</p>
            <h1>Secure <em>Checkout</em></h1>
        </div>

        <div class="checkout-grid">

            
            <div class="checkout-left">

        
                <div class="checkout-card">
                    <div class="card-header">
                        <p class="card-eyebrow">Step 1</p>
                        <h2>Shipping <em>Address</em></h2>
                    </div>
                    <div class="form-group">
                        <label>Street Address</label>
                        <input type="text" id="address" placeholder="123 Masaki Peninsula" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>City</label>
                            <input type="text" id="city" placeholder="Dar es Salaam" required>
                        </div>
                        <div class="form-group">
                            <label>Postal Code</label>
                            <input type="text" id="postal" placeholder="11101">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Country</label>
                        <select id="country">
                            <option value="tz">Tanzania</option>
                            <option value="ke">Kenya</option>
                            <option value="ug">Uganda</option>
                            <option value="rw">Rwanda</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>

            </div>

            
            <div class="order-summary">
               
                <p class="summary-eyebrow">Your order</p>
                <h2>Order Summary</h2>
                 @foreach($posts as $post)
                 <input type="hidden" name="post_id" value="{{ $post->id }}">
                <div class="order-item">
                    <div class="order-item-img">
                        <span>
                            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->name }}"   style="width: 100%; height: 100%; object-fit: cover; border-radius:;">
                        </span>
                    
                    </div>
                    <div class="order-item-details">
                        <h4>{{ $post->name }}</h4>
                        <p>{{ $post->description }}</p>
                    </div>
                    <span class="order-item-price">${{ $post->price }}</span>
                </div>

                <input type="hidden" name="quantity" value="1">
                <input type="hidden" name="price" value="{{ $post->price }}">
                <input type="hidden" name="description" value="{{ $post->description }}">
                @endforeach

                

                <div class="summary-row">
                    <span>Subtotal</span>
                    <span id="sum-subtotal">{{ $post->price}} <span style="color: var(--accent);">TZS</span></span>
                </div>
                <div class="summary-row">
                    <span>Shipping</span>
                    <span id="sum-shipping">00.00 <span style="color: var(--accent);">TZS</span></span>
                </div>
                <div class="summary-row">
                    <span>Tax (18%)</span>
                    <span id="sum-tax">00.00 <span style="color: var(--accent);">TZS</span></span>
                </div>
                <div class="summary-row">
                    <span>Discount</span>
                    <span id="sum-discount">-00.00 <span style="color: var(--accent);">TZS</span></span>
                </div>

                <div class="divider"></div>

                <div class="summary-row" style="padding-top:0.25rem;">
                    <span class="summary-total">Total</span>
                    <span class="summary-total" id="sum-total">{{ $post->price }} <span style="color: var(--accent);">TZS</span></span>
                </div>

                <button class="place-order-btn" type="submit">Place Order</button>

                <p class="secure-note">🔒 &nbsp;Secured with 256-bit SSL encryption</p>
            </div>

        </div>
    </div>

   </form>

-->