<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vertae — Luxury Redefined</title>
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

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Jost', sans-serif;
            background: var(--dark);
            color: white;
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
        .orb-2 { width: 400px; height: 400px; background: #8b5cf6; bottom: 10%; right: -100px; animation-delay: 3s; }
        .orb-3 { width: 300px; height: 300px; background: #06b6d4; top: 50%; left: 50%; animation-delay: 6s; }
        .orb-4 { width: 350px; height: 350px; background: #ff6b9d; bottom: 30%; left: 20%; opacity: 0.1; animation-delay: 9s; }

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
            transition: all 0.3s ease;
        }
        #top.scrolled { background: rgba(13,10,26,0.97); }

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
            font-size: 26px; font-weight: 400; letter-spacing: 4px; color: white;
        }

        .search_bar { flex: 1; max-width: 380px; margin: 0 2rem; }
        .search {
            width: 100%; background: var(--surface); border: 1px solid var(--border);
            border-radius: 50px; padding: 0.6rem 1.25rem;
            font-family: 'Jost', sans-serif; font-size: 14px; font-weight: 300; color: white;
            outline: none; transition: all 0.3s ease;
        }
        .search::placeholder { color: var(--text-muted); }
        .search:focus {
            border-color: rgba(255,107,157,0.5); background: rgba(255,107,157,0.04);
            box-shadow: 0 0 0 3px rgba(255,107,157,0.08);
        }

        .nav_links { display: flex; align-items: center; gap: 2rem; }
        .nav_links a {
            color: var(--text-soft); text-decoration: none;
            font-size: 13px; font-weight: 400; letter-spacing: 1.5px; text-transform: uppercase;
            position: relative; transition: color 0.3s;
        }
        .nav_links a::after {
            content: ''; position: absolute; bottom: -4px; left: 0;
            width: 0; height: 1px; background: var(--accent); transition: width 0.3s ease;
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

        /* ── HERO ── */
        .hero {
            min-height: 100vh;
            display: flex; align-items: center;
            position: relative; z-index: 1;
            overflow: hidden;
        }

        .hero-bg {
            position: absolute; inset: 0;
            background: linear-gradient(145deg, #0d0a1a 0%, #1a0f3c 40%, #2d1b69 80%, #4a2c8c 100%);
        }

        .hero-grid-lines {
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);
            background-size: 60px 60px;
        }

        .hero-orb-a {
            position: absolute; width: 600px; height: 600px;
            background: #ff6b9d; border-radius: 50%; filter: blur(120px); opacity: 0.18;
            top: -200px; right: -100px; animation: drift 10s ease-in-out infinite alternate;
        }
        .hero-orb-b {
            position: absolute; width: 400px; height: 400px;
            background: #06b6d4; border-radius: 50%; filter: blur(100px); opacity: 0.12;
            bottom: -100px; left: 30%; animation: drift 14s ease-in-out infinite alternate-reverse;
        }

        .hero-inner {
            position: relative; z-index: 2;
            width: 100%; max-width: 1300px; margin: 0 auto;
            padding: 120px 3rem 4rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .hero-text { }

        .hero-eyebrow {
            display: inline-flex; align-items: center; gap: 0.75rem;
            font-size: 10px; font-weight: 600;
            letter-spacing: 4px; text-transform: uppercase;
            color: var(--accent); margin-bottom: 1.5rem;
        }
        .hero-eyebrow::before {
            content: '';
            display: block; width: 32px; height: 1px; background: var(--accent);
        }

        .hero-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(48px, 6vw, 82px);
            font-weight: 300; line-height: 1.0;
            margin-bottom: 1.5rem;
        }
        .hero-title em { font-style: italic; color: var(--accent); display: block; }

        .hero-desc {
            font-size: 15px; font-weight: 300;
            color: rgba(255,255,255,0.55); line-height: 1.8;
            max-width: 440px; margin-bottom: 2.5rem;
        }

        .hero-actions { display: flex; gap: 1rem; flex-wrap: wrap; align-items: center; }

        .btn-pink {
            padding: 0.9rem 2.25rem;
            background: linear-gradient(135deg, var(--accent) 0%, #c44b7a 100%);
            color: white; border: none; border-radius: 50px;
            font-family: 'Jost', sans-serif; font-size: 12px; font-weight: 600;
            letter-spacing: 2.5px; text-transform: uppercase;
            cursor: pointer; text-decoration: none;
            transition: all 0.3s ease; position: relative; overflow: hidden;
            display: inline-flex; align-items: center; gap: 0.5rem;
        }
        .btn-pink::before {
            content: ''; position: absolute; top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);
            transition: left 0.5s ease;
        }
        .btn-pink:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(255,107,157,0.4); }
        .btn-pink:hover::before { left: 100%; }

        .btn-ghost {
            padding: 0.9rem 2.25rem;
            background: transparent; color: white;
            border: 1px solid rgba(255,255,255,0.2); border-radius: 50px;
            font-family: 'Jost', sans-serif; font-size: 12px; font-weight: 500;
            letter-spacing: 2.5px; text-transform: uppercase;
            cursor: pointer; text-decoration: none;
            transition: all 0.3s ease; display: inline-block;
        }
        .btn-ghost:hover { border-color: rgba(255,255,255,0.5); background: rgba(255,255,255,0.05); transform: translateY(-2px); }

        .hero-stats {
            display: flex; gap: 2.5rem; margin-top: 3rem;
            padding-top: 2.5rem;
            border-top: 1px solid var(--border);
        }
        .stat { }
        .stat-num {
            font-family: 'Cormorant Garamond', serif;
            font-size: 36px; font-weight: 300; color: white; line-height: 1;
            margin-bottom: 0.25rem;
        }
        .stat-num span { color: var(--accent); }
        .stat-label {
            font-size: 10px; font-weight: 500; letter-spacing: 2px;
            text-transform: uppercase; color: var(--text-muted);
        }

        /* hero visual panel */
        .hero-visual {
            display: grid; grid-template-columns: 1fr 1fr; grid-template-rows: 1fr 1fr;
            gap: 1rem; height: 500px;
        }

        .hero-card {
            border-radius: 20px; overflow: hidden;
            background: linear-gradient(145deg, #1a0f3c 0%, #2d1b69 100%);
            border: 1px solid var(--border);
            position: relative;
            display: flex; align-items: center; justify-content: center;
            transition: all 0.4s ease;
        }
        .hero-card:hover { transform: translateY(-4px); border-color: rgba(255,107,157,0.3); box-shadow: 0 20px 50px rgba(0,0,0,0.5); }
        .hero-card::before {
            content: ''; position: absolute; inset: 0;
            background: radial-gradient(circle at 60% 35%, rgba(255,107,157,0.18) 0%, transparent 65%);
        }
        .hero-card-inner { position: relative; z-index: 1; text-align: center; padding: 1.5rem; }
        .hero-card-emoji { font-size: 52px; display: block; margin-bottom: 0.75rem; }
        .hero-card-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 16px; font-weight: 400; color: white; margin-bottom: 0.25rem;
        }
        .hero-card-price {
            font-size: 12px; font-weight: 500; color: var(--accent); letter-spacing: 1px;
        }

        .hero-card:first-child {
            grid-row: span 2;
            background: linear-gradient(160deg, #1a0f3c 0%, #3d1a5c 50%, #4a2c8c 100%);
        }
        .hero-card:first-child .hero-card-emoji { font-size: 72px; }
        .hero-card:first-child .hero-card-name { font-size: 20px; }

        /* ── MARQUEE ── */
        .marquee-strip {
            position: relative; z-index: 1;
            background: rgba(255,107,157,0.08);
            border-top: 1px solid rgba(255,107,157,0.15);
            border-bottom: 1px solid rgba(255,107,157,0.15);
            padding: 0.75rem 0;
            overflow: hidden;
        }
        .marquee-track {
            display: flex; gap: 3rem;
            animation: marquee 25s linear infinite;
            white-space: nowrap;
        }
        .marquee-item {
            display: flex; align-items: center; gap: 0.75rem;
            font-size: 11px; font-weight: 600;
            letter-spacing: 3px; text-transform: uppercase;
            color: var(--text-muted); flex-shrink: 0;
        }
        .marquee-dot {
            width: 4px; height: 4px; border-radius: 50%; background: var(--accent);
        }
        @keyframes marquee {
            0%   { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        /* ── SECTION SHARED ── */
        section { position: relative; z-index: 1; }

        .section-inner { max-width: 1300px; margin: 0 auto; padding: 0 3rem; }

        .section-head {
            display: flex; align-items: flex-end; justify-content: space-between;
            margin-bottom: 2.5rem;
        }
        .section-meta { }
        .section-eyebrow {
            font-size: 10px; font-weight: 600; letter-spacing: 4px; text-transform: uppercase;
            color: var(--accent); margin-bottom: 0.5rem;
        }
        .section-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(28px, 4vw, 42px); font-weight: 300; color: white; line-height: 1.1;
        }
        .section-title em { font-style: italic; color: var(--accent); }
        .see-all {
            font-size: 11px; font-weight: 600; letter-spacing: 2px; text-transform: uppercase;
            color: var(--text-muted); text-decoration: none;
            display: flex; align-items: center; gap: 0.5rem;
            transition: color 0.3s; white-space: nowrap; padding-bottom: 0.25rem;
        }
        .see-all:hover { color: var(--accent); }
        .see-all::after { content: '→'; font-size: 14px; transition: transform 0.3s; }
        .see-all:hover::after { transform: translateX(4px); }

        /* ── CATEGORIES ── */
        .categories-section { padding: 5rem 0 3rem; }

        .categories-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 1rem;
        }

        .cat-card {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: 16px; padding: 1.5rem 1rem;
            text-align: center; cursor: pointer;
            transition: all 0.3s ease; text-decoration: none;
            display: flex; flex-direction: column; align-items: center; gap: 0.75rem;
        }
        .cat-card:hover {
            transform: translateY(-5px);
            border-color: rgba(255,107,157,0.3);
            background: rgba(255,107,157,0.05);
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        }
        .cat-card.featured {
            background: linear-gradient(145deg, rgba(45,27,105,0.6) 0%, rgba(74,44,140,0.4) 100%);
            border-color: rgba(255,107,157,0.2);
        }

        .cat-icon {
            width: 52px; height: 52px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            border-radius: 14px; border: 1px solid rgba(255,255,255,0.1);
            display: flex; align-items: center; justify-content: center;
            font-size: 24px; flex-shrink: 0;
            transition: all 0.3s ease;
            position: relative; overflow: hidden;
        }
        .cat-icon::before {
            content: ''; position: absolute; inset: 0;
            background: radial-gradient(circle at 60% 35%, rgba(255,107,157,0.3) 0%, transparent 70%);
        }
        .cat-card:hover .cat-icon {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(255,107,157,0.3);
        }

        .cat-name {
            font-size: 12px; font-weight: 500; color: var(--text-soft);
            letter-spacing: 0.5px; text-align: center;
        }
        .cat-count {
            font-size: 10px; font-weight: 300; color: var(--text-muted);
        }

        /* ── FEATURED PRODUCTS ── */
        .products-section { padding: 3rem 0; }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
        }

        .product-card {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: 18px; overflow: hidden;
            transition: all 0.35s ease; cursor: pointer;
        }
        .product-card:hover {
            transform: translateY(-6px);
            border-color: rgba(255,107,157,0.25);
            box-shadow: 0 20px 50px rgba(0,0,0,0.4), 0 0 0 1px rgba(255,107,157,0.1);
        }

        .product-img {
            position: relative; height: 240px;
            background: linear-gradient(145deg, #1a0f3c 0%, #2d1b69 100%);
            display: flex; align-items: center; justify-content: center;
            overflow: hidden;
        }
        .product-img::before {
            content: ''; position: absolute; inset: 0;
            background: radial-gradient(circle at 60% 40%, rgba(255,107,157,0.15) 0%, transparent 70%);
        }
        .product-img-inner {
            position: relative; z-index: 1;
            font-size: 64px; transition: transform 0.4s ease;
        }
        .product-card:hover .product-img-inner { transform: scale(1.1) translateY(-4px); }

        .product-badge {
            position: absolute; top: 1rem; left: 1rem; z-index: 2;
            font-size: 10px; font-weight: 600; letter-spacing: 2px; text-transform: uppercase;
            padding: 0.3rem 0.75rem; border-radius: 50px;
        }
        .badge-new { background: linear-gradient(135deg, var(--accent) 0%, #c44b7a 100%); color: white; }
        .badge-sale { background: rgba(255,255,255,0.08); color: white; border: 1px solid rgba(255,255,255,0.15); }
        .badge-hot {
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%); color: white;
        }

        .wishlist-btn {
            position: absolute; top: 1rem; right: 1rem; z-index: 2;
            width: 34px; height: 34px;
            background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 16px; cursor: pointer; transition: all 0.3s ease; backdrop-filter: blur(6px);
        }
        .wishlist-btn:hover { background: rgba(255,107,157,0.2); border-color: rgba(255,107,157,0.4); }
        .wishlist-btn.liked { color: var(--accent); background: rgba(255,107,157,0.15); border-color: rgba(255,107,157,0.4); }

        .product-info { padding: 1.25rem 1.25rem 1.5rem; }
        .product-brand {
            font-size: 10px; font-weight: 600; letter-spacing: 2px; text-transform: uppercase;
            color: var(--text-muted); margin-bottom: 0.3rem;
        }
        .product-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 19px; font-weight: 400; color: white; margin-bottom: 0.3rem;
        }
        .product-desc {
            font-size: 12px; font-weight: 300; color: var(--text-muted); margin-bottom: 1rem; line-height: 1.5;
        }
        .product-footer { display: flex; align-items: center; justify-content: space-between; }
        .product-price {
            font-family: 'Cormorant Garamond', serif;
            font-size: 22px; font-weight: 400; color: white;
        }
        .product-price .old {
            font-size: 14px; color: var(--text-muted); text-decoration: line-through; margin-right: 0.5rem;
        }

        .add-btn {
            padding: 0.55rem 1.1rem;
            background: linear-gradient(135deg, var(--accent) 0%, #c44b7a 100%);
            color: white; border: none; border-radius: 50px;
            font-family: 'Jost', sans-serif; font-size: 11px; font-weight: 600;
            letter-spacing: 1.5px; text-transform: uppercase; cursor: pointer;
            transition: all 0.3s ease;
        }
        .add-btn:hover { transform: translateY(-2px); box-shadow: 0 6px 18px rgba(255,107,157,0.4); }

        /* ── EDITORIAL BANNER ── */
        .editorial-section { padding: 3rem 0; }

        .editorial-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }

        .editorial-card {
            border-radius: 24px; overflow: hidden;
            position: relative; min-height: 320px;
            display: flex; align-items: flex-end;
            cursor: pointer; transition: all 0.4s ease;
        }
        .editorial-card:hover { transform: translateY(-4px); }
        .editorial-card:hover .editorial-bg { transform: scale(1.05); }

        .editorial-bg {
            position: absolute; inset: 0;
            transition: transform 0.6s ease;
        }
        .ed-1 .editorial-bg { background: linear-gradient(160deg, #1a0f3c 0%, #6b21a8 50%, #ff6b9d 100%); }
        .ed-2 .editorial-bg { background: linear-gradient(160deg, #0c1a3c 0%, #1e3a8a 50%, #06b6d4 100%); }

        .editorial-grid-lines {
            position: absolute; inset: 0; pointer-events: none;
            background-image:
                linear-gradient(rgba(255,255,255,0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.05) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        .ed-emoji {
            position: absolute; top: 50%; left: 50%;
            transform: translate(-50%, -60%);
            font-size: 90px; opacity: 0.4;
            pointer-events: none;
        }

        .editorial-content {
            position: relative; z-index: 2;
            padding: 2rem;
            background: linear-gradient(0deg, rgba(0,0,0,0.7) 0%, transparent 100%);
            width: 100%;
        }
        .editorial-tag {
            font-size: 10px; font-weight: 600; letter-spacing: 3px; text-transform: uppercase;
            color: var(--accent); margin-bottom: 0.5rem;
        }
        .editorial-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 28px; font-weight: 300; color: white; margin-bottom: 0.5rem;
            line-height: 1.1;
        }
        .editorial-title em { font-style: italic; color: var(--accent); }
        .editorial-sub {
            font-size: 13px; font-weight: 300; color: rgba(255,255,255,0.6); margin-bottom: 1.25rem;
        }
        .editorial-link {
            font-size: 11px; font-weight: 600; letter-spacing: 2px; text-transform: uppercase;
            color: white; text-decoration: none;
            display: inline-flex; align-items: center; gap: 0.5rem;
            transition: color 0.3s;
        }
        .editorial-link:hover { color: var(--accent); }
        .editorial-link::after { content: '→'; font-size: 14px; }

        /* ── TRENDING STRIP ── */
        .trending-section { padding: 3rem 0; }

        .trending-scroll {
            display: flex; gap: 1rem;
            overflow-x: auto; padding-bottom: 0.5rem;
            scrollbar-width: none;
        }
        .trending-scroll::-webkit-scrollbar { display: none; }

        .trending-card {
            flex-shrink: 0; width: 200px;
            background: var(--surface); border: 1px solid var(--border);
            border-radius: 16px; overflow: hidden;
            cursor: pointer; transition: all 0.3s ease;
        }
        .trending-card:hover {
            border-color: rgba(255,107,157,0.25); transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.3);
        }
        .trending-img {
            height: 150px;
            background: linear-gradient(145deg, #1a0f3c 0%, #2d1b69 100%);
            display: flex; align-items: center; justify-content: center;
            font-size: 48px; position: relative;
        }
        .trending-img::before {
            content: ''; position: absolute; inset: 0;
            background: radial-gradient(circle at 60% 35%, rgba(255,107,157,0.15) 0%, transparent 70%);
        }
        .trending-info { padding: 1rem; }
        .trending-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 15px; font-weight: 400; color: white; margin-bottom: 0.2rem;
        }
        .trending-price { font-size: 13px; font-weight: 500; color: var(--accent); }

        /* ── TESTIMONIALS ── */
        .testimonials-section { padding: 5rem 0; }

        .testimonials-grid {
            display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem;
        }

        .testimonial-card {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: 20px; padding: 2rem;
            transition: all 0.35s ease;
        }
        .testimonial-card:hover {
            transform: translateY(-4px);
            border-color: rgba(255,107,157,0.2);
            box-shadow: 0 16px 40px rgba(0,0,0,0.3);
        }

        .testimonial-stars {
            color: var(--accent); font-size: 14px; margin-bottom: 1rem; letter-spacing: 2px;
        }
        .testimonial-text {
            font-family: 'Cormorant Garamond', serif;
            font-size: 18px; font-style: italic; font-weight: 300;
            color: var(--text-soft); line-height: 1.6; margin-bottom: 1.5rem;
        }
        .testimonial-author { display: flex; align-items: center; gap: 0.875rem; }
        .author-avatar {
            width: 42px; height: 42px; border-radius: 50%;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            border: 1px solid var(--border);
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; flex-shrink: 0;
        }
        .author-name { font-size: 13px; font-weight: 500; color: white; }
        .author-loc { font-size: 11px; font-weight: 300; color: var(--text-muted); margin-top: 0.1rem; }

        /* ── CTA BANNER ── */
        .cta-section { padding: 5rem 0 6rem; }

        .cta-card {
            background: linear-gradient(145deg, #1a0f3c 0%, #2d1b69 60%, #4a2c8c 100%);
            border: 1px solid rgba(255,107,157,0.15);
            border-radius: 28px; padding: 5rem 4rem;
            text-align: center; position: relative; overflow: hidden;
        }
        .cta-card-grid {
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);
            background-size: 60px 60px;
        }
        .cta-orb-1 {
            position: absolute; width: 350px; height: 350px; background: #ff6b9d;
            border-radius: 50%; filter: blur(100px); opacity: 0.2;
            top: -100px; right: -50px; animation: drift 8s ease-in-out infinite alternate;
        }
        .cta-orb-2 {
            position: absolute; width: 250px; height: 250px; background: #06b6d4;
            border-radius: 50%; filter: blur(80px); opacity: 0.15;
            bottom: -80px; left: 100px; animation: drift 12s ease-in-out infinite alternate-reverse;
        }
        .cta-content { position: relative; z-index: 2; }
        .cta-eyebrow {
            font-size: 10px; font-weight: 600; letter-spacing: 4px; text-transform: uppercase;
            color: var(--accent); margin-bottom: 1rem;
        }
        .cta-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(36px, 5vw, 58px); font-weight: 300;
            line-height: 1.05; margin-bottom: 1.25rem;
        }
        .cta-title em { font-style: italic; color: var(--accent); }
        .cta-sub {
            font-size: 15px; font-weight: 300; color: rgba(255,255,255,0.55);
            max-width: 500px; margin: 0 auto 2.5rem; line-height: 1.7;
        }
        .cta-buttons { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; }

        /* ── FOOTER ── */
        footer {
            position: relative; z-index: 1;
            border-top: 1px solid var(--border);
            background: rgba(0,0,0,0.3);
            padding: 3rem 3rem 2rem;
        }
        .footer-inner {
            max-width: 1300px; margin: 0 auto;
            display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 3rem;
            margin-bottom: 3rem;
        }
        .footer-brand { }
        .footer-logo { display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem; text-decoration: none; }
        .footer-desc {
            font-size: 13px; font-weight: 300; color: var(--text-muted);
            line-height: 1.7; max-width: 280px;
        }
        .footer-col h4 {
            font-size: 10px; font-weight: 600; letter-spacing: 3px; text-transform: uppercase;
            color: var(--text-muted); margin-bottom: 1.25rem;
        }
        .footer-col a {
            display: block; font-size: 13px; font-weight: 300;
            color: rgba(255,255,255,0.5); text-decoration: none;
            margin-bottom: 0.6rem; transition: color 0.3s;
        }
        .footer-col a:hover { color: white; }
        .footer-bottom {
            max-width: 1300px; margin: 0 auto;
            display: flex; justify-content: space-between; align-items: center;
            padding-top: 2rem; border-top: 1px solid var(--border);
            font-size: 12px; font-weight: 300; color: var(--text-muted);
        }
        .footer-social { display: flex; gap: 0.75rem; }
        .social-btn {
            width: 36px; height: 36px;
            background: var(--surface); border: 1px solid var(--border);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 14px; cursor: pointer; transition: all 0.3s ease; color: var(--text-muted);
            text-decoration: none;
        }
        .social-btn:hover { background: rgba(255,107,157,0.15); border-color: rgba(255,107,157,0.4); color: white; }

        /* ── TOAST ── */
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

        /* ── SCROLL REVEAL ── */
        .reveal {
            opacity: 0; transform: translateY(24px);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }
        .reveal.visible { opacity: 1; transform: translateY(0); }
        .reveal-delay-1 { transition-delay: 0.1s; }
        .reveal-delay-2 { transition-delay: 0.2s; }
        .reveal-delay-3 { transition-delay: 0.3s; }
        .reveal-delay-4 { transition-delay: 0.4s; }

        /* ── RESPONSIVE ── */
        @media (max-width: 1200px) {
            .products-grid { grid-template-columns: repeat(3, 1fr); }
            .categories-grid { grid-template-columns: repeat(4, 1fr); }
            .hero-inner { grid-template-columns: 1fr; }
            .hero-visual { display: none; }
            .footer-inner { grid-template-columns: 1fr 1fr; gap: 2rem; }
        }
        @media (max-width: 1024px) {
            .testimonials-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 768px) {
            #top { padding: 0 1.25rem; }
            .search_bar { display: none; }
            .nav_links { display: none; }
            .option_bar { display: flex; }
            .hero-inner { padding: 100px 1.5rem 3rem; }
            .section-inner { padding: 0 1.25rem; }
            .products-grid { grid-template-columns: repeat(2, 1fr); }
            .categories-grid { grid-template-columns: repeat(3, 1fr); }
            .editorial-grid { grid-template-columns: 1fr; }
            .testimonials-grid { grid-template-columns: 1fr; }
            .cta-card { padding: 3rem 1.5rem; }
            footer { padding: 2rem 1.25rem 1.5rem; }
            .footer-inner { grid-template-columns: 1fr 1fr; gap: 1.5rem; }
            .footer-bottom { flex-direction: column; gap: 1rem; text-align: center; }
            .section-head { flex-direction: column; align-items: flex-start; gap: 0.75rem; }
        }
    </style>
</head>
<body>

    <div class="bg-orbs">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
        <div class="orb orb-4"></div>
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
            <a href="#categories">Categories</a>
            <a href="#products">Products</a>
            <a href="{{ route('about') }}">About</a>
            <a href="{{ route('contacts') }}">Contact</a>
            <a href="{{ route('showClientLogin') }}" class="nav-login">Sign In</a>
        </div>
    </div>

    <!-- ── HERO ── -->
    <section class="hero">
        <div class="hero-bg"></div>
        <div class="hero-grid-lines"></div>
        <div class="hero-orb-a"></div>
        <div class="hero-orb-b"></div>

        <div class="hero-inner">
            <div class="hero-text">
                <p class="hero-eyebrow reveal">New Season 2026</p>
                <h1 class="hero-title reveal reveal-delay-1">
                    Where luxury
                    <em>meets desire.</em>
                </h1>
                <p class="hero-desc reveal reveal-delay-2">
                    Discover the world's finest fashion, curated exclusively for Dar es Salaam. 
                    Each piece a statement. Each moment, extraordinary.
                </p>
                <div class="hero-actions reveal reveal-delay-3">
                    <a href="#products" class="btn-pink">Explore Collection</a>
                    <a href="{{ route('about') }}" class="btn-ghost">Our Story</a>
                </div>
                <div class="hero-stats reveal reveal-delay-4">
                    <div class="stat">
                        <div class="stat-num">500<span>+</span></div>
                        <div class="stat-label">Luxury Pieces</div>
                    </div>
                    <div class="stat">
                        <div class="stat-num">40<span>+</span></div>
                        <div class="stat-label">Top Brands</div>
                    </div>
                    <div class="stat">
                        <div class="stat-num">2k<span>+</span></div>
                        <div class="stat-label">Happy Clients</div>
                    </div>
                </div>
            </div>

            <div class="hero-visual reveal reveal-delay-2">
                <div class="hero-card">
                    <div class="hero-card-inner">
                        <span class="hero-card-emoji">👜</span>
                        <div class="hero-card-name">Monogram Tote</div>
                        <div class="hero-card-price">From $1,299</div>
                    </div>
                </div>
                <div class="hero-card">
                    <div class="hero-card-inner">
                        <span class="hero-card-emoji">💍</span>
                        <div class="hero-card-name">Jewellery</div>
                        <div class="hero-card-price">From $449</div>
                    </div>
                </div>
                <div class="hero-card">
                    <div class="hero-card-inner">
                        <span class="hero-card-emoji">👠</span>
                        <div class="hero-card-name">Heels</div>
                        <div class="hero-card-price">From $699</div>
                    </div>
                </div>
                <div class="hero-card">
                    <div class="hero-card-inner">
                        <span class="hero-card-emoji">⌚</span>
                        <div class="hero-card-name">Timepieces</div>
                        <div class="hero-card-price">From $2,499</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── MARQUEE ── -->
    <div class="marquee-strip">
        <div class="marquee-track">
            <span class="marquee-item"><span class="marquee-dot"></span>Free Shipping Over $500</span>
            <span class="marquee-item"><span class="marquee-dot"></span>New Arrivals Weekly</span>
            <span class="marquee-item"><span class="marquee-dot"></span>Authentic Luxury Guaranteed</span>
            <span class="marquee-item"><span class="marquee-dot"></span>Exclusive Members Offers</span>
            <span class="marquee-item"><span class="marquee-dot"></span>Expert Styling Advice</span>
            <span class="marquee-item"><span class="marquee-dot"></span>Delivered to Dar es Salaam</span>
            <span class="marquee-item"><span class="marquee-dot"></span>Free Shipping Over $500</span>
            <span class="marquee-item"><span class="marquee-dot"></span>New Arrivals Weekly</span>
            <span class="marquee-item"><span class="marquee-dot"></span>Authentic Luxury Guaranteed</span>
            <span class="marquee-item"><span class="marquee-dot"></span>Exclusive Members Offers</span>
            <span class="marquee-item"><span class="marquee-dot"></span>Expert Styling Advice</span>
            <span class="marquee-item"><span class="marquee-dot"></span>Delivered to Dar es Salaam</span>
        </div>
    </div>

    <!-- ── CATEGORIES ── -->
    <section class="categories-section" id="categories">
        <div class="section-inner">
            <div class="section-head reveal">
                <div class="section-meta">
                    <p class="section-eyebrow">Browse by</p>
                    <h2 class="section-title">Shop <em>Categories</em></h2>
                </div>
                <a href="{{ route('welcome') }}" class="see-all">View All</a>
            </div>
            <div class="categories-grid">
                <a href="{{ route('welcome') }}" class="cat-card featured reveal">
                    <div class="cat-icon">👜</div>
                    <div class="cat-name">Handbags</div>
                    <div class="cat-count">124 items</div>
                </a>
                <a href="{{ route('welcome') }}" class="cat-card reveal reveal-delay-1">
                    <div class="cat-icon">👠</div>
                    <div class="cat-name">Shoes</div>
                    <div class="cat-count">89 items</div>
                </a>
                <a href="{{ route('welcome') }}" class="cat-card reveal reveal-delay-2">
                    <div class="cat-icon">💍</div>
                    <div class="cat-name">Jewelry</div>
                    <div class="cat-count">67 items</div>
                </a>
                <a href="{{ route('welcome') }}" class="cat-card reveal reveal-delay-3">
                    <div class="cat-icon">⌚</div>
                    <div class="cat-name">Watches</div>
                    <div class="cat-count">53 items</div>
                </a>
                <a href="{{ route('welcome') }}" class="cat-card reveal reveal-delay-2">
                    <div class="cat-icon">🧥</div>
                    <div class="cat-name">Clothing</div>
                    <div class="cat-count">210 items</div>
                </a>
                <a href="{{ route('welcome') }}" class="cat-card reveal reveal-delay-3">
                    <div class="cat-icon">🕶️</div>
                    <div class="cat-name">Sunglasses</div>
                    <div class="cat-count">41 items</div>
                </a>
                <a href="{{ route('welcome') }}" class="cat-card reveal reveal-delay-4">
                    <div class="cat-icon">🎩</div>
                    <div class="cat-name">Accessories</div>
                    <div class="cat-count">98 items</div>
                </a>
            </div>
        </div>
    </section>

    <!-- ── FEATURED PRODUCTS ── -->
    <section class="products-section" id="products">
        <div class="section-inner">
            <div class="section-head reveal">
                <div class="section-meta">
                    <p class="section-eyebrow">Handpicked for you</p>
                    <h2 class="section-title">Featured <em>Pieces</em></h2>
                </div>
                <a href="{{ route('welcome') }}" class="see-all">Shop All</a>
            </div>
            <div class="products-grid">

                <div class="product-card reveal">
                    <div class="product-img">
                        <span class="product-badge badge-new">New</span>
                        <div class="wishlist-btn" onclick="toggleWish(this)">♡</div>
                        <div class="product-img-inner">👜</div>
                    </div>
                    <div class="product-info">
                        <p class="product-brand">Louis Vuitton</p>
                        <h3 class="product-name">Monogram Tote</h3>
                        <p class="product-desc">Premium canvas with signature monogram print</p>
                        <div class="product-footer">
                            <div class="product-price">$1,299</div>
                            <button class="add-btn" onclick="addCart('Monogram Tote')">Add to Cart</button>
                        </div>
                    </div>
                </div>

                <div class="product-card reveal reveal-delay-1">
                    <div class="product-img">
                        <span class="product-badge badge-hot">Hot</span>
                        <div class="wishlist-btn" onclick="toggleWish(this)">♡</div>
                        <div class="product-img-inner">⌚</div>
                    </div>
                    <div class="product-info">
                        <p class="product-brand">Rolex</p>
                        <h3 class="product-name">Datejust 36</h3>
                        <p class="product-desc">Swiss movement, sapphire crystal dial</p>
                        <div class="product-footer">
                            <div class="product-price">$8,500</div>
                            <button class="add-btn" onclick="addCart('Datejust 36')">Add to Cart</button>
                        </div>
                    </div>
                </div>

                <div class="product-card reveal reveal-delay-2">
                    <div class="product-img">
                        <span class="product-badge badge-sale">Sale</span>
                        <div class="wishlist-btn" onclick="toggleWish(this)">♡</div>
                        <div class="product-img-inner">👠</div>
                    </div>
                    <div class="product-info">
                        <p class="product-brand">Christian Louboutin</p>
                        <h3 class="product-name">So Kate 120</h3>
                        <p class="product-desc">Iconic red sole stiletto heel</p>
                        <div class="product-footer">
                            <div class="product-price"><span class="old">$799</span>$599</div>
                            <button class="add-btn" onclick="addCart('So Kate 120')">Add to Cart</button>
                        </div>
                    </div>
                </div>

                <div class="product-card reveal reveal-delay-3">
                    <div class="product-img">
                        <span class="product-badge badge-new">New</span>
                        <div class="wishlist-btn" onclick="toggleWish(this)">♡</div>
                        <div class="product-img-inner">🧥</div>
                    </div>
                    <div class="product-info">
                        <p class="product-brand">Gucci</p>
                        <h3 class="product-name">Wool Blend Coat</h3>
                        <p class="product-desc">Tailored double-breasted silhouette</p>
                        <div class="product-footer">
                            <div class="product-price">$2,100</div>
                            <button class="add-btn" onclick="addCart('Wool Blend Coat')">Add to Cart</button>
                        </div>
                    </div>
                </div>

                <div class="product-card reveal">
                    <div class="product-img">
                        <div class="wishlist-btn" onclick="toggleWish(this)">♡</div>
                        <div class="product-img-inner">💍</div>
                    </div>
                    <div class="product-info">
                        <p class="product-brand">Cartier</p>
                        <h3 class="product-name">Love Bracelet</h3>
                        <p class="product-desc">18K yellow gold, iconic screw motif</p>
                        <div class="product-footer">
                            <div class="product-price">$6,750</div>
                            <button class="add-btn" onclick="addCart('Love Bracelet')">Add to Cart</button>
                        </div>
                    </div>
                </div>

                <div class="product-card reveal reveal-delay-1">
                    <div class="product-img">
                        <span class="product-badge badge-sale">Sale</span>
                        <div class="wishlist-btn" onclick="toggleWish(this)">♡</div>
                        <div class="product-img-inner">🕶️</div>
                    </div>
                    <div class="product-info">
                        <p class="product-brand">Prada</p>
                        <h3 class="product-name">Linea Rossa</h3>
                        <p class="product-desc">Sporty navigator frame, UV400</p>
                        <div class="product-footer">
                            <div class="product-price"><span class="old">$499</span>$369</div>
                            <button class="add-btn" onclick="addCart('Linea Rossa')">Add to Cart</button>
                        </div>
                    </div>
                </div>

                <div class="product-card reveal reveal-delay-2">
                    <div class="product-img">
                        <span class="product-badge badge-new">New</span>
                        <div class="wishlist-btn" onclick="toggleWish(this)">♡</div>
                        <div class="product-img-inner">🎀</div>
                    </div>
                    <div class="product-info">
                        <p class="product-brand">Hermès</p>
                        <h3 class="product-name">Silk Twilly</h3>
                        <p class="product-desc">Hand-rolled edges, pure silk</p>
                        <div class="product-footer">
                            <div class="product-price">$195</div>
                            <button class="add-btn" onclick="addCart('Silk Twilly')">Add to Cart</button>
                        </div>
                    </div>
                </div>

                <div class="product-card reveal reveal-delay-3">
                    <div class="product-img">
                        <div class="wishlist-btn" onclick="toggleWish(this)">♡</div>
                        <div class="product-img-inner">👒</div>
                    </div>
                    <div class="product-info">
                        <p class="product-brand">Chanel</p>
                        <h3 class="product-name">Camellia Hat</h3>
                        <p class="product-desc">Woven straw with signature camellia</p>
                        <div class="product-footer">
                            <div class="product-price">$880</div>
                            <button class="add-btn" onclick="addCart('Camellia Hat')">Add to Cart</button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ── EDITORIAL BANNERS ── -->
    <section class="editorial-section">
        <div class="section-inner">
            <div class="section-head reveal">
                <div class="section-meta">
                    <p class="section-eyebrow">Curated edits</p>
                    <h2 class="section-title">The <em>Edit</em></h2>
                </div>
            </div>
            <div class="editorial-grid">
                <div class="editorial-card ed-1 reveal">
                    <div class="editorial-bg"></div>
                    <div class="editorial-grid-lines"></div>
                    <div class="ed-emoji">👜</div>
                    <div class="editorial-content">
                        <p class="editorial-tag">New Arrivals</p>
                        <h3 class="editorial-title">The Bag <em>Edit</em></h3>
                        <p class="editorial-sub">Statement bags from the world's finest houses</p>
                        <a href="{{ route('welcome') }}" class="editorial-link">Discover Now</a>
                    </div>
                </div>
                <div class="editorial-card ed-2 reveal reveal-delay-2">
                    <div class="editorial-bg"></div>
                    <div class="editorial-grid-lines"></div>
                    <div class="ed-emoji">⌚</div>
                    <div class="editorial-content">
                        <p class="editorial-tag">Men's Collection</p>
                        <h3 class="editorial-title">Timeless <em>Precision</em></h3>
                        <p class="editorial-sub">Swiss watches that stand the test of time</p>
                        <a href="{{ route('welcome') }}" class="editorial-link">Explore Watches</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── TRENDING ── -->
    <section class="trending-section">
        <div class="section-inner">
            <div class="section-head reveal">
                <div class="section-meta">
                    <p class="section-eyebrow">Right now</p>
                    <h2 class="section-title">Trending <em>Now</em></h2>
                </div>
                <a href="{{ route('welcome') }}" class="see-all">See All</a>
            </div>
            <div class="trending-scroll">
                <div class="trending-card"><div class="trending-img">👜</div><div class="trending-info"><div class="trending-name">Kelly 25</div><div class="trending-price">$9,200</div></div></div>
                <div class="trending-card"><div class="trending-img">🧣</div><div class="trending-info"><div class="trending-name">Cashmere Wrap</div><div class="trending-price">$345</div></div></div>
                <div class="trending-card"><div class="trending-img">💄</div><div class="trending-info"><div class="trending-name">Lipstick Set</div><div class="trending-price">$89</div></div></div>
                <div class="trending-card"><div class="trending-img">👟</div><div class="trending-info"><div class="trending-name">Air Max LV</div><div class="trending-price">$699</div></div></div>
                <div class="trending-card"><div class="trending-img">🕶️</div><div class="trending-info"><div class="trending-name">Cat-Eye Frame</div><div class="trending-price">$419</div></div></div>
                <div class="trending-card"><div class="trending-img">💎</div><div class="trending-info"><div class="trending-name">Diamond Set</div><div class="trending-price">$3,200</div></div></div>
                <div class="trending-card"><div class="trending-img">🎩</div><div class="trending-info"><div class="trending-name">Felt Hat</div><div class="trending-price">$220</div></div></div>
                <div class="trending-card"><div class="trending-img">🧥</div><div class="trending-info"><div class="trending-name">Trench Coat</div><div class="trending-price">$1,450</div></div></div>
            </div>
        </div>
    </section>

    <!-- ── TESTIMONIALS ── -->
    <section class="testimonials-section">
        <div class="section-inner">
            <div class="section-head reveal">
                <div class="section-meta">
                    <p class="section-eyebrow">Client voices</p>
                    <h2 class="section-title">What our clients <em>say</em></h2>
                </div>
            </div>
            <div class="testimonials-grid">
                <div class="testimonial-card reveal">
                    <div class="testimonial-stars">★★★★★</div>
                    <p class="testimonial-text">"Vertae completely transformed my wardrobe. The curation is impeccable — every piece feels like it was chosen just for me."</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">👩</div>
                        <div>
                            <div class="author-name">Amina Hassan</div>
                            <div class="author-loc">Dar es Salaam, TZ</div>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card reveal reveal-delay-2">
                    <div class="testimonial-stars">★★★★★</div>
                    <p class="testimonial-text">"The authenticity guarantee gave me total confidence. My Cartier bracelet arrived in perfect condition with full documentation."</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">👨</div>
                        <div>
                            <div class="author-name">David Okafor</div>
                            <div class="author-loc">Nairobi, KE</div>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card reveal reveal-delay-3">
                    <div class="testimonial-stars">★★★★★</div>
                    <p class="testimonial-text">"Shopping at Vertae feels like stepping into a Parisian boutique. The service is white-glove from start to finish."</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">👩</div>
                        <div>
                            <div class="author-name">Fatima Al-Rashid</div>
                            <div class="author-loc">Zanzibar, TZ</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── CTA ── -->
    <section class="cta-section">
        <div class="section-inner">
            <div class="cta-card reveal">
                <div class="cta-card-grid"></div>
                <div class="cta-orb-1"></div>
                <div class="cta-orb-2"></div>
                <div class="cta-content">
                    <p class="cta-eyebrow">Join the inner circle</p>
                    <h2 class="cta-title">Unlock your <em>luxury access</em></h2>
                    <p class="cta-sub">Create an account to access exclusive member offers, early collection drops, and personal styling recommendations.</p>
                    <div class="cta-buttons">
                        <a href="{{ route('showClientLogin') }}" class="btn-pink">Create Account</a>
                        <a href="{{ route('welcome') }}" class="btn-ghost">Browse as Guest</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── FOOTER ── -->
    <footer>
        <div class="footer-inner">
            <div class="footer-brand">
                <a class="footer-logo" href="{{ route('welcome') }}">
                    <div class="logo-icon">
                        <svg viewBox="0 0 195 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M191.16 0H0V116.68C0.78 131.3 5.11 145.52 12.62 158.09C19.71 170.02 29.79 179.89 41.86 186.73C57 195.34 75.66 199.81 97.47 200H97.53C119.34 199.81 138.05 195.34 153.14 186.73C165.21 179.89 175.29 170.02 182.38 158.09C189.88 145.53 194.21 131.34 195 116.73V0H191.16Z" fill="white" fill-opacity="0.9"/>
                        </svg>
                    </div>
                    <span class="brand_name" style="font-size:22px;">vertae</span>
                </a>
                <p class="footer-desc">The finest luxury fashion, curated for the discerning client. Delivered with care to East Africa.</p>
            </div>
            <div class="footer-col">
                <h4>Shop</h4>
                <a href="{{ route('welcome') }}">New Arrivals</a>
                <a href="{{ route('welcome') }}">Handbags</a>
                <a href="{{ route('welcome') }}">Shoes</a>
                <a href="{{ route('welcome') }}">Watches</a>
                <a href="{{ route('welcome') }}">Jewelry</a>
            </div>
            <div class="footer-col">
                <h4>Company</h4>
                <a href="{{ route('about') }}">About Us</a>
                <a href="{{ route('contacts') }}">Contact</a>
                <a href="#">Careers</a>
                <a href="#">Press</a>
            </div>
            <div class="footer-col">
                <h4>Support</h4>
                <a href="#">Shipping Info</a>
                <a href="#">Returns</a>
                <a href="#">Authenticity</a>
                <a href="#">FAQ</a>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© 2026 Vertae. All rights reserved.</span>
            <div class="footer-social">
                <a class="social-btn" href="#">f</a>
                <a class="social-btn" href="#">𝕏</a>
                <a class="social-btn" href="#">in</a>
                <a class="social-btn" href="#">📷</a>
            </div>
        </div>
    </footer>

    <div class="toast" id="toast"></div>

    <script>
        // Navbar scroll darken
        window.addEventListener('scroll', () => {
            document.getElementById('top').classList.toggle('scrolled', window.scrollY > 40);
        });

        // Scroll reveal
        const observer = new IntersectionObserver(entries => {
            entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
        }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

        // Toast
        function showToast(msg) {
            const t = document.getElementById('toast');
            t.textContent = msg;
            t.classList.add('show');
            setTimeout(() => t.classList.remove('show'), 3000);
        }

        // Cart
        function addCart(name) {
            showToast(`"${name}" added to cart ✨`);
        }

        // Wishlist
        function toggleWish(btn) {
            btn.classList.toggle('liked');
            btn.textContent = btn.classList.contains('liked') ? '♥' : '♡';
        }
    </script>
</body>
</html>