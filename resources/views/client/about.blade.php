<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Vertae</title>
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
        .bg-orbs {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.18;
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
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.025) 1px, transparent 1px);
            background-size: 60px 60px;
        }

        /* ── NAVBAR ── */
        #top {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 3rem;
            height: 72px;
            background: rgba(13,10,26,0.85);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            cursor: pointer;
            text-decoration: none;
        }

        .logo-icon {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255,255,255,0.15);
        }
        .logo-icon svg { width: 22px; height: 22px; }

        .brand_name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 26px;
            font-weight: 400;
            letter-spacing: 4px;
            color: white;
        }

        .search_bar { flex: 1; max-width: 380px; margin: 0 2rem; }

        .search {
            width: 100%;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 50px;
            padding: 0.6rem 1.25rem;
            font-family: 'Jost', sans-serif;
            font-size: 14px;
            font-weight: 300;
            color: white;
            outline: none;
            transition: all 0.3s ease;
        }
        .search::placeholder { color: var(--text-muted); }
        .search:focus {
            border-color: rgba(255,107,157,0.5);
            background: rgba(255,107,157,0.04);
            box-shadow: 0 0 0 3px rgba(255,107,157,0.08);
        }

        .nav_links { display: flex; align-items: center; gap: 2rem; }

        .nav_links a {
            color: var(--text-soft);
            text-decoration: none;
            font-size: 13px;
            font-weight: 400;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            position: relative;
            transition: color 0.3s;
        }
        .nav_links a::after {
            content: '';
            position: absolute;
            bottom: -4px; left: 0;
            width: 0; height: 1px;
            background: var(--accent);
            transition: width 0.3s ease;
        }
        .nav_links a:hover { color: white; }
        .nav_links a:hover::after { width: 100%; }
        .nav_links a.active { color: white; }
        .nav_links a.active::after { width: 100%; }

        .nav-login {
            padding: 0.5rem 1.25rem;
            background: linear-gradient(135deg, var(--accent) 0%, #c44b7a 100%);
            border-radius: 50px;
            color: white !important;
            font-weight: 500;
        }
        .nav-login::after { display: none !important; }

        .option_bar { display: none; cursor: pointer; flex-direction: column; gap: 5px; }
        .option_bar span { display: block; width: 22px; height: 2px; background: white; border-radius: 2px; }

        /* ── PAGE CONTENT ── */
        .content {
            position: relative;
            z-index: 1;
            padding-top: 72px;
        }

        /* ── HERO ── */
        .hero_section {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            min-height: 420px;
            padding: 5rem 3rem;
            background: linear-gradient(145deg, #1a0f3c 0%, #2d1b69 60%, #4a2c8c 100%);
            overflow: hidden;
        }

        .hero_section .hero-grid {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);
            background-size: 60px 60px;
        }

        .hero_section .h-orb-1 {
            position: absolute;
            width: 400px; height: 400px;
            background: #ff6b9d;
            border-radius: 50%;
            filter: blur(90px);
            opacity: 0.2;
            top: -100px; right: 80px;
            animation: drift 8s ease-in-out infinite alternate;
        }
        .hero_section .h-orb-2 {
            position: absolute;
            width: 280px; height: 280px;
            background: #06b6d4;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.15;
            bottom: -60px; left: 120px;
            animation: drift 12s ease-in-out infinite alternate-reverse;
        }

        .hero_content {
            position: relative;
            z-index: 2;
            max-width: 700px;
        }

        .hero-eyebrow {
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 1rem;
        }

        .hero_section h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(40px, 6vw, 68px);
            font-weight: 300;
            line-height: 1.05;
            margin-bottom: 1.25rem;
        }

        .hero_section h1 em { font-style: italic; color: var(--accent); }

        .hero_section p {
            font-size: 16px;
            font-weight: 300;
            color: rgba(255,255,255,0.6);
            line-height: 1.75;
            max-width: 560px;
            margin: 0 auto;
        }

        /* ── INNER SECTIONS ── */
        .inner {
            max-width: 1300px;
            margin: 0 auto;
            padding: 0 3rem 5rem;
        }

        /* ── STORY ── */
        .story_section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
            padding: 5rem 0;
            border-bottom: 1px solid var(--border);
        }

        .story_image {
            width: 100%;
            height: 460px;
            background: linear-gradient(145deg, #1a0f3c 0%, #2d1b69 60%, #4a2c8c 100%);
            border-radius: 24px;
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 80px;
            position: relative;
            overflow: hidden;
        }

        .story_image::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 60% 35%, rgba(255,107,157,0.2) 0%, transparent 65%);
        }

        .story_image::after {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        .story_image span { position: relative; z-index: 1; }

        .section-eyebrow {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 0.75rem;
        }

        .story_text h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(32px, 4vw, 48px);
            font-weight: 300;
            color: white;
            margin-bottom: 1.5rem;
            line-height: 1.1;
        }

        .story_text h2 em { font-style: italic; color: var(--accent); }

        .story_text p {
            font-size: 15px;
            font-weight: 300;
            line-height: 1.8;
            color: var(--text-soft);
            margin-bottom: 1rem;
        }

        /* ── STATS ── */
        .stats_section {
            padding: 4rem 0;
            border-bottom: 1px solid var(--border);
        }

        .stats_grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
            text-align: center;
        }

        .stat_item {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 2.5rem 1.5rem;
            transition: all 0.3s ease;
        }

        .stat_item:hover {
            border-color: rgba(255,107,157,0.25);
            transform: translateY(-4px);
            box-shadow: 0 16px 40px rgba(0,0,0,0.3);
        }

        .stat_item h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 52px;
            font-weight: 300;
            background: linear-gradient(135deg, white 0%, var(--accent) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
            line-height: 1;
        }

        .stat_item p {
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--text-muted);
        }

        /* ── VALUES ── */
        .values_section {
            padding: 5rem 0;
            border-bottom: 1px solid var(--border);
        }

        .section_header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .section_header h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(32px, 4vw, 50px);
            font-weight: 300;
            color: white;
            line-height: 1.1;
        }

        .section_header h2 em { font-style: italic; color: var(--accent); }

        .section_header p {
            font-size: 14px;
            color: var(--text-muted);
            font-weight: 300;
            margin-top: 0.5rem;
            letter-spacing: 0.5px;
        }

        .values_grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 1.5rem;
        }

        .value_card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 2.5rem;
            text-align: center;
            transition: all 0.35s ease;
            cursor: default;
        }

        .value_card:hover {
            transform: translateY(-6px);
            border-color: rgba(255,107,157,0.25);
            box-shadow: 0 20px 50px rgba(0,0,0,0.3);
            background: rgba(255,107,157,0.04);
        }

        .value_icon {
            width: 72px; height: 72px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            border-radius: 18px;
            border: 1px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            margin: 0 auto 1.5rem;
        }

        .value_card h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 22px;
            font-weight: 400;
            color: white;
            margin-bottom: 0.75rem;
        }

        .value_card p {
            font-size: 14px;
            font-weight: 300;
            line-height: 1.7;
            color: var(--text-soft);
        }

        /* ── TEAM ── */
        .team_section {
            padding: 5rem 0;
            border-bottom: 1px solid var(--border);
        }

        .team_grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
        }

        .team_member {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.35s ease;
        }

        .team_member:hover {
            transform: translateY(-6px);
            border-color: rgba(255,107,157,0.25);
            box-shadow: 0 20px 50px rgba(0,0,0,0.3);
        }

        .team_photo {
            width: 100%;
            height: 240px;
            background: linear-gradient(145deg, #1a0f3c 0%, #2d1b69 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 64px;
            position: relative;
            overflow: hidden;
        }

        .team_photo::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 60% 30%, rgba(255,107,157,0.15) 0%, transparent 65%);
        }

        .team_photo span { position: relative; z-index: 1; }

        .team_info {
            padding: 1.5rem;
            text-align: center;
            border-top: 1px solid var(--border);
        }

        .team_info h4 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 20px;
            font-weight: 400;
            color: white;
            margin-bottom: 0.3rem;
        }

        .team_info p {
            font-size: 12px;
            font-weight: 400;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--accent);
        }

        /* ── CTA ── */
        .cta_section {
            margin: 5rem 0 0;
            position: relative;
            background: linear-gradient(145deg, #1a0f3c 0%, #2d1b69 60%, #4a2c8c 100%);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 5rem 3rem;
            text-align: center;
            overflow: hidden;
        }

        .cta_section .h-orb-1 {
            position: absolute;
            width: 350px; height: 350px;
            background: #ff6b9d;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.18;
            top: -80px; right: 50px;
            animation: drift 8s ease-in-out infinite alternate;
        }

        .cta_section .hero-grid {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);
            background-size: 60px 60px;
            border-radius: 24px;
        }

        .cta_content { position: relative; z-index: 2; }

        .cta_section h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(32px, 4vw, 52px);
            font-weight: 300;
            color: white;
            margin-bottom: 1rem;
            line-height: 1.1;
        }

        .cta_section h2 em { font-style: italic; color: var(--accent); }

        .cta_section p {
            font-size: 15px;
            font-weight: 300;
            color: rgba(255,255,255,0.6);
            margin-bottom: 2.5rem;
        }

        .btn-primary {
            display: inline-block;
            padding: 0.9rem 2.5rem;
            background: linear-gradient(135deg, var(--accent) 0%, #c44b7a 100%);
            color: white;
            border: none;
            border-radius: 50px;
            font-family: 'Jost', sans-serif;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255,107,157,0.4);
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 1024px) {
            .stats_grid { grid-template-columns: repeat(2, 1fr); }
            .story_section { grid-template-columns: 1fr; gap: 2.5rem; }
            .story_image { height: 320px; }
        }

        @media (max-width: 768px) {
            #top { padding: 0 1.25rem; }
            .search_bar { display: none; }
            .nav_links { display: none; }
            .option_bar { display: flex; }
            .inner { padding: 0 1.25rem 4rem; }
            .hero_section { padding: 3rem 1.5rem; }
            .stats_grid { grid-template-columns: repeat(2, 1fr); }
            .cta_section { padding: 3rem 1.5rem; }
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
            <a href="{{ route('about') }}" class="active">About</a>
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

    <!-- ── PAGE ── -->
    <div class="content">

        <!-- HERO -->
        <div class="hero_section">
            <div class="hero-grid"></div>
            <div class="h-orb-1"></div>
            <div class="h-orb-2"></div>
            <div class="hero_content">
                <p class="hero-eyebrow">Our Story</p>
                <h1>Redefining <em>Luxury</em> Fashion</h1>
                <p>At Vertae, we believe fashion is more than clothing — it's a statement of individuality, a celebration of craftsmanship, and a journey toward timeless elegance.</p>
            </div>
        </div>

        <div class="inner">

            <!-- STORY -->
            <div class="story_section">
                <div class="story_image"><span>✨</span></div>
                <div class="story_text">
                    <p class="section-eyebrow">Where it began</p>
                    <h2>Born in <em>East Africa.</em><br>Dressed for the world.</h2>
                    <p>Founded in the heart of East Africa, Vertae emerged from a passion for bringing world-class luxury fashion to discerning customers who appreciate quality, style, and authenticity.</p>
                    <p>We curate an exceptional collection of premium brands and exclusive pieces, each selected for its craftsmanship, design excellence, and ability to transcend fleeting trends.</p>
                    <p>From our humble beginnings to becoming a trusted destination for fashion enthusiasts, we've remained committed to our core values of authenticity, excellence, and customer satisfaction.</p>
                </div>
            </div>

            <!-- STATS -->
            <div class="stats_section">
                <div class="stats_grid">
                    <div class="stat_item">
                        <h3>5000+</h3>
                        <p>Happy Customers</p>
                    </div>
                    <div class="stat_item">
                        <h3>50+</h3>
                        <p>Premium Brands</p>
                    </div>
                    <div class="stat_item">
                        <h3>10K+</h3>
                        <p>Products Delivered</p>
                    </div>
                    <div class="stat_item">
                        <h3>98%</h3>
                        <p>Satisfaction Rate</p>
                    </div>
                </div>
            </div>

            <!-- VALUES -->
            <div class="values_section">
                <div class="section_header">
                    <p class="section-eyebrow" style="text-align:center;">What drives us</p>
                    <h2>Our <em>Values</em></h2>
                </div>
                <div class="values_grid">
                    <div class="value_card">
                        <div class="value_icon">💎</div>
                        <h3>Quality First</h3>
                        <p>Every item in our collection is carefully curated to meet the highest standards of craftsmanship and materials.</p>
                    </div>
                    <div class="value_card">
                        <div class="value_icon">🌟</div>
                        <h3>Authenticity</h3>
                        <p>We guarantee 100% authentic products from verified sources, ensuring you receive genuine luxury pieces.</p>
                    </div>
                    <div class="value_card">
                        <div class="value_icon">🎨</div>
                        <h3>Timeless Style</h3>
                        <p>We focus on pieces that transcend trends, offering enduring elegance that remains relevant season after season.</p>
                    </div>
                    <div class="value_card">
                        <div class="value_icon">🤝</div>
                        <h3>Customer Care</h3>
                        <p>Your satisfaction is our priority. We provide personalized service throughout your entire shopping journey.</p>
                    </div>
                </div>
            </div>

            <!-- TEAM -->
            <div class="team_section">
                <div class="section_header">
                    <p class="section-eyebrow" style="text-align:center;">The people behind vertae</p>
                    <h2>Meet the <em>Team</em></h2>
                </div>
                <div class="team_grid">
                    <div class="team_member">
                        <div class="team_photo"><span>👨‍💼</span></div>
                        <div class="team_info">
                            <h4>James Mwamba</h4>
                            <p>Founder & CEO</p>
                        </div>
                    </div>
                    <div class="team_member">
                        <div class="team_photo"><span>👩‍💼</span></div>
                        <div class="team_info">
                            <h4>Sarah Kimani</h4>
                            <p>Creative Director</p>
                        </div>
                    </div>
                    <div class="team_member">
                        <div class="team_photo"><span>👨‍💼</span></div>
                        <div class="team_info">
                            <h4>David Omondi</h4>
                            <p>Head of Operations</p>
                        </div>
                    </div>
                    <div class="team_member">
                        <div class="team_photo"><span>👩‍💼</span></div>
                        <div class="team_info">
                            <h4>Amina Hassan</h4>
                            <p>Customer Experience</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CTA -->
            <div class="cta_section">
                <div class="hero-grid"></div>
                <div class="h-orb-1"></div>
                <div class="cta_content">
                    <p class="hero-eyebrow">Ready to explore?</p>
                    <h2>Discover <em>extraordinary</em> luxury.</h2>
                    <p>Browse our curated collection of premium fashion pieces, delivered to Dar es Salaam.</p>
                    <a href="{{ route('clienthome') }}" class="btn-primary">Shop Collection</a>
                </div>
            </div>

        </div>
    </div>

</body>
</html>