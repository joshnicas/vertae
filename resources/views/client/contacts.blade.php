<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Vertae</title>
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
        .nav_links a.active { color: white; }
        .nav_links a.active::after { width: 100%; }

        .nav-login {
            padding: 0.5rem 1.25rem;
            background: linear-gradient(135deg, var(--accent) 0%, #c44b7a 100%);
            border-radius: 50px; color: white !important; font-weight: 500;
        }
        .nav-login::after { display: none !important; }

        .option_bar { display: none; cursor: pointer; flex-direction: column; gap: 5px; }
        .option_bar span { display: block; width: 22px; height: 2px; background: white; border-radius: 2px; }

        /* ── PAGE ── */
        .content {
            position: relative; z-index: 1;
            padding-top: 72px;
        }

        /* ── HERO ── */
        .contact_hero {
            position: relative;
            text-align: center;
            padding: 5rem 2rem;
            background: linear-gradient(145deg, #1a0f3c 0%, #2d1b69 60%, #4a2c8c 100%);
            overflow: hidden;
        }

        .contact_hero .hero-grid {
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);
            background-size: 60px 60px;
        }

        .contact_hero .h-orb-1 {
            position: absolute; width: 380px; height: 380px;
            background: #ff6b9d; border-radius: 50%;
            filter: blur(90px); opacity: 0.2;
            top: -100px; right: 80px;
            animation: drift 8s ease-in-out infinite alternate;
        }
        .contact_hero .h-orb-2 {
            position: absolute; width: 260px; height: 260px;
            background: #06b6d4; border-radius: 50%;
            filter: blur(80px); opacity: 0.15;
            bottom: -60px; left: 120px;
            animation: drift 12s ease-in-out infinite alternate-reverse;
        }

        .hero_content { position: relative; z-index: 2; }

        .hero-eyebrow {
            font-size: 11px; font-weight: 500;
            letter-spacing: 4px; text-transform: uppercase;
            color: var(--accent); margin-bottom: 1rem;
        }

        .contact_hero h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(38px, 6vw, 64px);
            font-weight: 300; line-height: 1.05;
            margin-bottom: 1.25rem;
        }
        .contact_hero h1 em { font-style: italic; color: var(--accent); }

        .contact_hero p {
            font-size: 15px; font-weight: 300;
            color: rgba(255,255,255,0.6);
            max-width: 560px; margin: 0 auto;
            line-height: 1.75;
        }

        /* ── INNER ── */
        .inner {
            max-width: 1300px; margin: 0 auto;
            padding: 3rem 3rem 5rem;
        }

        /* ── CONTACT GRID ── */
        .contact_container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2.5rem;
            margin-bottom: 2.5rem;
        }

        /* ── FORM ── */
        .contact_form_section {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 2.5rem;
        }

        .section-eyebrow {
            font-size: 10px; font-weight: 600;
            letter-spacing: 3px; text-transform: uppercase;
            color: var(--accent); margin-bottom: 0.5rem;
        }

        .contact_form_section h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 32px; font-weight: 300;
            color: white; margin-bottom: 2rem;
            line-height: 1.1;
        }
        .contact_form_section h2 em { font-style: italic; color: var(--accent); }

        .form_group { margin-bottom: 1.25rem; }

        .form_group label {
            display: block;
            font-size: 10px; font-weight: 600;
            letter-spacing: 2px; text-transform: uppercase;
            color: var(--text-muted); margin-bottom: 0.6rem;
        }

        .form_group input,
        .form_group textarea,
        .form_group select {
            width: 100%;
            background: rgba(255,255,255,0.05);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 0.875rem 1.2rem;
            font-family: 'Jost', sans-serif;
            font-size: 14px; font-weight: 300; color: white;
            outline: none; transition: all 0.3s ease;
            appearance: none;
        }

        .form_group input::placeholder,
        .form_group textarea::placeholder { color: var(--text-muted); }

        .form_group select { cursor: pointer; }
        .form_group select option { background: #1a0f3c; color: white; }

        .form_group input:focus,
        .form_group textarea:focus,
        .form_group select:focus {
            border-color: rgba(255,107,157,0.5);
            background: rgba(255,107,157,0.04);
            box-shadow: 0 0 0 3px rgba(255,107,157,0.08);
        }

        .form_group textarea { resize: vertical; min-height: 120px; }

        .form_row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }

        .submit_btn {
            width: 100%; padding: 1rem;
            background: linear-gradient(135deg, var(--accent) 0%, #c44b7a 100%);
            color: white; border: none; border-radius: 12px;
            font-family: 'Jost', sans-serif;
            font-size: 12px; font-weight: 600;
            letter-spacing: 2.5px; text-transform: uppercase;
            cursor: pointer; transition: all 0.3s ease;
            position: relative; overflow: hidden;
        }
        .submit_btn::before {
            content: '';
            position: absolute; top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);
            transition: left 0.5s ease;
        }
        .submit_btn:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(255,107,157,0.4); }
        .submit_btn:hover::before { left: 100%; }

        /* ── INFO CARDS ── */
        .contact_info_section {
            display: flex; flex-direction: column; gap: 1rem;
        }

        .info_card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 1.5rem 1.75rem;
            transition: all 0.35s ease;
            flex: 1;
        }
        .info_card:hover {
            transform: translateY(-4px);
            border-color: rgba(255,107,157,0.25);
            box-shadow: 0 16px 40px rgba(0,0,0,0.3);
        }

        .info_card_header {
            display: flex; align-items: center;
            gap: 0.875rem; margin-bottom: 0.75rem;
        }

        .info_icon {
            width: 44px; height: 44px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,0.1);
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; flex-shrink: 0;
        }

        .info_card h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 18px; font-weight: 400; color: white;
        }

        .info_card p {
            font-size: 13px; font-weight: 300;
            color: var(--text-muted); line-height: 1.6;
            margin-bottom: 0.5rem;
        }

        .info_card a {
            font-size: 14px; font-weight: 500;
            color: var(--text-soft); text-decoration: none;
            transition: color 0.3s;
        }
        .info_card a:hover { color: var(--accent); }

        /* social icons */
        .social_links { display: flex; gap: 0.75rem; margin-top: 0.75rem; }

        .social_icon {
            width: 40px; height: 40px;
            background: rgba(255,255,255,0.06);
            border: 1px solid var(--border);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: var(--text-soft);
            font-size: 15px; font-weight: 600;
            cursor: pointer; transition: all 0.3s ease;
        }
        .social_icon:hover {
            background: linear-gradient(135deg, var(--accent) 0%, #c44b7a 100%);
            border-color: transparent;
            color: white;
            transform: translateY(-3px);
        }

        /* ── MAP ── */
        .map_section {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 2.5rem;
            overflow: hidden;
        }

        .map_section h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 32px; font-weight: 300; color: white;
            margin-bottom: 1.5rem;
        }
        .map_section h2 em { font-style: italic; color: var(--accent); }

        .map_placeholder {
            width: 100%; height: 360px;
            background: linear-gradient(145deg, #1a0f3c 0%, #2d1b69 100%);
            border-radius: 16px;
            border: 1px solid var(--border);
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            gap: 1rem;
            position: relative; overflow: hidden;
        }

        .map_placeholder::before {
            content: '';
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);
            background-size: 40px 40px;
        }
        .map_placeholder::after {
            content: '';
            position: absolute; inset: 0;
            background: radial-gradient(circle at 55% 45%, rgba(255,107,157,0.15) 0%, transparent 60%);
        }

        .map_placeholder span { position: relative; z-index: 1; font-size: 48px; }
        .map_placeholder p {
            position: relative; z-index: 1;
            font-family: 'Cormorant Garamond', serif;
            font-size: 18px; font-weight: 300;
            color: rgba(255,255,255,0.5);
            letter-spacing: 1px;
        }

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
            .contact_container { grid-template-columns: 1fr; }
        }
        @media (max-width: 768px) {
            #top { padding: 0 1.25rem; }
            .search_bar { display: none; }
            .nav_links { display: none; }
            .option_bar { display: flex; }
            .inner { padding: 2rem 1.25rem 4rem; }
            .contact_hero { padding: 3rem 1.5rem; }
            .contact_form_section { padding: 1.75rem; }
            .form_row { grid-template-columns: 1fr; }
            .map_section { padding: 1.75rem; }
            .map_placeholder { height: 260px; }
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
            <a href="{{ route('contacts') }}" class="active">Contact</a>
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

    <!-- ── PAGE ── -->
    <div class="content">

        <!-- HERO -->
        <div class="contact_hero">
            <div class="hero-grid"></div>
            <div class="h-orb-1"></div>
            <div class="h-orb-2"></div>
            <div class="hero_content">
                <p class="hero-eyebrow">We'd love to hear from you</p>
                <h1>Get In <em>Touch</em></h1>
                <p>Have questions about our luxury collection? Send us a message and we'll respond as soon as possible.</p>
            </div>
        </div>

        <div class="inner">

            <div class="contact_container">

                <!-- FORM -->
                <div class="contact_form_section">
                    <p class="section-eyebrow">Drop us a line</p>
                    <h2>Send Us a <em>Message</em></h2>

                    <form id="contactForm">
                        <div class="form_row">
                            <div class="form_group">
                                <label for="name">Full Name</label>
                                <input type="text" id="name" name="name" placeholder="John Doe" required>
                            </div>
                            <div class="form_group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" placeholder="john@example.com" required>
                            </div>
                        </div>
                        <div class="form_group">
                            <label for="subject">Subject</label>
                            <select id="subject" name="subject" required>
                                <option value="">Select a subject</option>
                                <option value="general">General Inquiry</option>
                                <option value="order">Order Question</option>
                                <option value="product">Product Information</option>
                                <option value="support">Customer Support</option>
                                <option value="partnership">Partnership Opportunity</option>
                            </select>
                        </div>
                        <div class="form_group">
                            <label for="message">Message</label>
                            <textarea id="message" name="message" placeholder="Tell us how we can help you…" required></textarea>
                        </div>
                        <button type="submit" class="submit_btn">Send Message</button>
                    </form>
                </div>

                <!-- INFO CARDS -->
                <div class="contact_info_section">

                    <div class="info_card">
                        <div class="info_card_header">
                            <div class="info_icon">📧</div>
                            <h3>Email Us</h3>
                        </div>
                        <p>For general inquiries and customer support</p>
                        <a href="mailto:support@vertae.com">support@vertae.com</a>
                    </div>

                    <div class="info_card">
                        <div class="info_card_header">
                            <div class="info_icon">📞</div>
                            <h3>Call Us</h3>
                        </div>
                        <p>Monday to Friday, 9:00 AM – 6:00 PM EAT</p>
                        <a href="tel:+255123456789">+255 123 456 789</a>
                    </div>

                    <div class="info_card">
                        <div class="info_card_header">
                            <div class="info_icon">📍</div>
                            <h3>Visit Us</h3>
                        </div>
                        <p>Masaki Peninsula<br>Dar es Salaam, Tanzania</p>
                    </div>

                    <div class="info_card">
                        <div class="info_card_header">
                            <div class="info_icon">💬</div>
                            <h3>Follow Us</h3>
                        </div>
                        <p>Connect with us on social media</p>
                        <div class="social_links">
                            <div class="social_icon">f</div>
                            <div class="social_icon">𝕏</div>
                            <div class="social_icon">in</div>
                            <div class="social_icon">📷</div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- MAP -->
            <div class="map_section">
                <p class="section-eyebrow">Where to find us</p>
                <h2>Our <em>Location</em></h2>
                <div class="map_placeholder">
                    <span>🗺️</span>
                    <p>Masaki Peninsula, Dar es Salaam</p>
                </div>
            </div>

        </div>
    </div>

    <div class="toast" id="toast"></div>

    <script>
        function showToast(msg) {
            const t = document.getElementById('toast');
            t.textContent = msg;
            t.classList.add('show');
            setTimeout(() => t.classList.remove('show'), 3500);
        }

        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const name = document.getElementById('name').value;
            showToast(`Thank you, ${name}! We'll be in touch shortly ✨`);
            this.reset();
        });
    </script>
</body>
</html>