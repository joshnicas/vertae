<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>vertae - Luxury Fashion</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --primary: #2d1b69;
            --primary-light: #4a2c8c;
            --accent: #ff6b9d;
            --dark: #0d0a1a;
            --dark-2: #130e28;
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

        .brand { display: flex; align-items: center; gap: 0.75rem; cursor: pointer; text-decoration: none; }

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
        .nav-login:hover { opacity: 0.9; transform: translateY(-1px); }

        .option_bar { display: none; cursor: pointer; flex-direction: column; gap: 5px; }
        .option_bar span { display: block; width: 22px; height: 2px; background: white; border-radius: 2px; }

        /* ── HERO ── */
        .hero {
            margin-top: 72px; position: relative; z-index: 1;
            min-height: 420px; display: flex; align-items: center;
            padding: 4rem 3rem;
            background: linear-gradient(145deg, #1a0f3c 0%, #2d1b69 60%, #4a2c8c 100%);
            overflow: hidden;
        }
        .hero-orb-1 {
            position: absolute; width: 400px; height: 400px; background: #ff6b9d;
            border-radius: 50%; filter: blur(90px); opacity: 0.2;
            top: -100px; right: 100px;
            animation: drift 8s ease-in-out infinite alternate;
        }
        .hero-orb-2 {
            position: absolute; width: 300px; height: 300px; background: #06b6d4;
            border-radius: 50%; filter: blur(80px); opacity: 0.15;
            bottom: -80px; left: 200px;
            animation: drift 12s ease-in-out infinite alternate-reverse;
        }
        .hero-grid {
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);
            background-size: 60px 60px;
        }
        .hero-content { position: relative; z-index: 2; max-width: 600px; }
        .hero-eyebrow {
            font-size: 11px; font-weight: 500; letter-spacing: 4px;
            text-transform: uppercase; color: var(--accent); margin-bottom: 1rem;
        }
        .hero h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(42px, 6vw, 72px); font-weight: 300;
            line-height: 1.05; margin-bottom: 1.25rem;
        }
        .hero h1 em { font-style: italic; color: var(--accent); }
        .hero p {
            font-size: 15px; font-weight: 300; color: rgba(255,255,255,0.6);
            letter-spacing: 0.3px; line-height: 1.7; margin-bottom: 2rem; max-width: 480px;
        }
        .hero-cta { display: flex; gap: 1rem; flex-wrap: wrap; }
        .btn-primary {
            padding: 0.85rem 2rem;
            background: linear-gradient(135deg, var(--accent) 0%, #c44b7a 100%);
            color: white; border: none; border-radius: 50px;
            font-family: 'Jost', sans-serif; font-size: 13px; font-weight: 600;
            letter-spacing: 2px; text-transform: uppercase; cursor: pointer; transition: all 0.3s ease;
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(255,107,157,0.4); }
        .btn-outline {
            padding: 0.85rem 2rem; background: transparent; color: white;
            border: 1px solid rgba(255,255,255,0.25); border-radius: 50px;
            font-family: 'Jost', sans-serif; font-size: 13px; font-weight: 500;
            letter-spacing: 2px; text-transform: uppercase; cursor: pointer; transition: all 0.3s ease;
        }
        .btn-outline:hover { border-color: rgba(255,255,255,0.6); background: rgba(255,255,255,0.05); transform: translateY(-2px); }

        /* ── MAIN CONTENT ── */
        .contents {
            position: relative; z-index: 1;
            display: flex; gap: 0;
            max-width: 1600px; margin: 0 auto;
            padding: 2.5rem 3rem 4rem;
            align-items: flex-start;
        }

        /* ── SIDEBAR — FIXED ── */
        .filter_div {
            width: 230px;
            flex-shrink: 0;
            margin-right: 2.5rem;
            position: sticky;
            top: 88px;
            height: calc(100vh - 108px);
            overflow-y: auto;
            scrollbar-width: none;
        }
        .filter_div::-webkit-scrollbar { display: none; }

        .filter_title {
            font-size: 10px; font-weight: 600; letter-spacing: 3px;
            text-transform: uppercase; color: var(--text-muted);
            margin-bottom: 1.25rem; padding-bottom: 0.75rem;
            border-bottom: 1px solid var(--border);
        }

        .filter_products {
            display: flex; align-items: center; gap: 0.875rem;
            padding: 0.75rem 1rem; border-radius: 12px;
            cursor: pointer; transition: all 0.25s ease;
            margin-bottom: 0.25rem; border: 1px solid transparent;
        }
        .filter_products:hover { background: var(--surface); border-color: var(--border); }
        .filter_products.active { background: rgba(255,107,157,0.08); border-color: rgba(255,107,157,0.2); }

        .filter_image {
            width: 38px; height: 38px; border-radius: 10px;
            background: var(--surface); border: 1px solid var(--border);
            display: flex; align-items: center; justify-content: center;
            overflow: hidden; flex-shrink: 0;
        }
        .filter_image img { width: 70%; height: 70%; object-fit: contain; filter: invert(1) brightness(0.7); }

        .filter_content {
            font-size: 14px; font-weight: 400; color: var(--text-soft);
            letter-spacing: 0.3px; transition: color 0.25s;
        }
        .filter_products:hover .filter_content,
        .filter_products.active .filter_content { color: white; }

        /* ── PRODUCT GRID ── */
        .products {
            flex: 1;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 1.5rem;
            align-content: start;
        }

        .products_portion {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: 18px; overflow: hidden;
            transition: all 0.35s ease; cursor: pointer;
        }
        .products_portion:hover {
            transform: translateY(-6px);
            border-color: rgba(255,107,157,0.25);
            box-shadow: 0 20px 50px rgba(0,0,0,0.4), 0 0 0 1px rgba(255,107,157,0.1);
        }

        .product_image {
            position: relative; height: 220px;
            background: linear-gradient(145deg, #1a0f3c 0%, #2d1b69 100%);
            display: flex; align-items: center; justify-content: center; overflow: hidden;
        }
        .product_image::before {
            content: ''; position: absolute; inset: 0;
            background: radial-gradient(circle at 60% 40%, rgba(255,107,157,0.15) 0%, transparent 70%);
        }
        .product_image img {
            width: 55%; height: 55%; object-fit: contain;
            filter: invert(1) brightness(0.85);
            position: relative; z-index: 1; transition: transform 0.4s ease;
        }
        .products_portion:hover .product_image img { transform: scale(1.08); }

        .product_badge {
            position: absolute; top: 1rem; left: 1rem; z-index: 2;
            font-size: 10px; font-weight: 600; letter-spacing: 2px;
            text-transform: uppercase; padding: 0.3rem 0.75rem; border-radius: 50px;
        }
        .product_badge-new { background: linear-gradient(135deg, var(--accent) 0%, #c44b7a 100%); color: white; }
        .product_badge-sale { background: rgba(255,255,255,0.1); color: white; border: 1px solid rgba(255,255,255,0.2); }

        .wishlist-btn {
            position: absolute; top: 1rem; right: 1rem; z-index: 2;
            width: 34px; height: 34px;
            background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 16px; cursor: pointer; transition: all 0.3s ease;
            backdrop-filter: blur(6px);
        }
        .wishlist-btn:hover { background: rgba(255,107,157,0.2); border-color: rgba(255,107,157,0.4); }

        .product_details { padding: 1.25rem 1.25rem 1.5rem; }
        .product_details h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 19px; font-weight: 400; color: white;
            margin-bottom: 0.35rem; letter-spacing: 0.3px;
        }
        .product_details p {
            font-size: 12px; font-weight: 300; color: var(--text-muted);
            letter-spacing: 0.3px; margin-bottom: 1rem; line-height: 1.5;
        }
        .product_bottom { display: flex; align-items: center; justify-content: space-between; }
        .price {
            font-family: 'Cormorant Garamond', serif;
            font-size: 22px; font-weight: 400; color: white; letter-spacing: 1px;
        }
        .add_to_cart {
            padding: 0.55rem 1.1rem;
            background: linear-gradient(135deg, var(--accent) 0%, #c44b7a 100%);
            color: white; border: none; border-radius: 50px;
            font-family: 'Jost', sans-serif; font-size: 11px; font-weight: 600;
            letter-spacing: 1.5px; text-transform: uppercase; cursor: pointer; transition: all 0.3s ease;
        }
        .add_to_cart:hover { transform: translateY(-2px); box-shadow: 0 6px 18px rgba(255,107,157,0.4); }

        .toast {
            position: fixed; bottom: 2rem; right: 2rem;
            background: white; color: #1a1a1a;
            padding: 1rem 1.5rem; border-radius: 12px;
            font-size: 14px; font-weight: 500;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            transform: translateY(80px); opacity: 0;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            z-index: 999; border-left: 4px solid var(--accent);
        }
        .toast.show { transform: translateY(0); opacity: 1; }

        /* ── RESPONSIVE ── */
        @media (max-width: 1024px) {
            .filter_div { width: 180px; }
            .nav_links { gap: 1.25rem; }
        }

        @media (max-width: 768px) {
            #top { padding: 0 1.25rem; }
            .search_bar { display: none; }
            .nav_links { display: none; }
            .option_bar { display: flex; }
            .hero { padding: 3rem 1.5rem; min-height: auto; }
            .contents { flex-direction: column; padding: 1.5rem 1.25rem 3rem; }
            .filter_div {
                width: 100%; margin-right: 0; margin-bottom: 1.5rem;
                position: static;
                height: auto; overflow-y: visible;
            }
            .categories-scroll {
                display: flex !important; overflow-x: auto; gap: 0.5rem;
                padding-bottom: 0.5rem; scrollbar-width: none;
            }
            .categories-scroll::-webkit-scrollbar { display: none; }
            .filter_products { display: inline-flex; padding: 0.5rem 0.875rem; }
            .products { grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 1rem; }
            .product_image { height: 160px; }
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

    <!-- ── HERO ── -->
    <div class="hero">
        <div class="hero-grid"></div>
        <div class="hero-orb-1"></div>
        <div class="hero-orb-2"></div>
        <div class="hero-content">
            <p class="hero-eyebrow">New Season 2026</p>
            <h1>Wear the <em>extraordinary.</em></h1>
            <p>Curated luxury pieces from the world's most coveted maisons. Timeless elegance, delivered to Dar es Salaam.</p>
            <div class="hero-cta">
                <button class="btn-primary">Shop Collection</button>
                <button class="btn-outline">View Lookbook</button>
            </div>
        </div>
    </div>

    <!-- ── MAIN LAYOUT ── -->
    <div class="contents">

        <!-- SIDEBAR (STICKY) -->
        <div class="filter_div">
            <div class="filter_title">Categories</div>
            <div class="categories-scroll" style="display:block;">

                <div class="filter_products active" onclick="setActive(this)">
                    <div class="filter_image"><img src="https://www.pngall.com/wp-content/uploads/15/LV-Logo-PNG-Picture.png" alt=""></div>
                    <div class="filter_content">Handbags</div>
                </div>

                <div class="filter_products" onclick="setActive(this)">
                    <div class="filter_image"><img src="https://www.pngall.com/wp-content/uploads/15/LV-Logo-PNG-Picture.png" alt=""></div>
                    <div class="filter_content">Shoes</div>
                </div>

                <div class="filter_products" onclick="setActive(this)">
                    <div class="filter_image"><img src="https://www.pngall.com/wp-content/uploads/15/LV-Logo-PNG-Picture.png" alt=""></div>
                    <div class="filter_content">Accessories</div>
                </div>

                <div class="filter_products" onclick="setActive(this)">
                    <div class="filter_image"><img src="https://www.pngall.com/wp-content/uploads/15/LV-Logo-PNG-Picture.png" alt=""></div>
                    <div class="filter_content">Watches</div>
                </div>

                <div class="filter_products" onclick="setActive(this)">
                    <div class="filter_image"><img src="https://www.pngall.com/wp-content/uploads/15/LV-Logo-PNG-Picture.png" alt=""></div>
                    <div class="filter_content">Clothing</div>
                </div>

                <div class="filter_products" onclick="setActive(this)">
                    <div class="filter_image"><img src="https://www.pngall.com/wp-content/uploads/15/LV-Logo-PNG-Picture.png" alt=""></div>
                    <div class="filter_content">Jewelry</div>
                </div>

                <div class="filter_products" onclick="setActive(this)">
                    <div class="filter_image"><img src="https://www.pngall.com/wp-content/uploads/15/LV-Logo-PNG-Picture.png" alt=""></div>
                    <div class="filter_content">Sunglasses</div>
                </div>

            </div>
        </div>

        <!-- Products -->
        <div class="products">
           @foreach($posts as $post)
             <div class="products_portion">
                <a href="{{ route('clientpurches', ['id' => $post->id]) }}" style="text-decoration:none; color:inherit;">
                    <div class="product_image">
                    <span class="product_badge product_badge-new">New</span>
                    <div class="wishlist-btn">♡</div>
                    <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->name }}">
                </div>
                <div class="product_details">
                    <h3>{{ $post->name }}</h3>
                    <p>{{ $post->description }}</p>
                    <div class="product_bottom">
                        <div class="price">${{ number_format($post->price, 2) }}</div>
                        <button class="add_to_cart" onclick="addCart('{{ $post->name }}')">Add to Cart</button>
                        
                    </div>
                </div>
                </a>
                
            </div>
            @endforeach

            <div class="products_portion">
                <div class="product_image">
                    <span class="product_badge product_badge-new">New</span>
                    <div class="wishlist-btn">♡</div>
                    <img src="https://www.pngall.com/wp-content/uploads/15/LV-Logo-PNG-Picture.png" alt="Classic Leather Handbag">
                </div>
                <div class="product_details">
                    <h3>Classic Leather Handbag</h3>
                    <p>Premium leather with gold accents</p>
                    <div class="product_bottom">
                        <div class="price">$1,299</div>
                        <button class="add_to_cart" onclick="addCart('Classic Leather Handbag')">Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="products_portion">
                <div class="product_image">
                    <span class="product_badge product_badge-sale">Sale</span>
                    <div class="wishlist-btn">♡</div>
                    <img src="https://www.pngall.com/wp-content/uploads/15/LV-Logo-PNG-Picture.png" alt="Designer Sneakers">
                </div>
                <div class="product_details">
                    <h3>Designer Sneakers</h3>
                    <p>Limited edition with signature monogram</p>
                    <div class="product_bottom">
                        <div class="price">$899</div>
                        <button class="add_to_cart" onclick="addCart('Designer Sneakers')">Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="products_portion">
                <div class="product_image">
                    <div class="wishlist-btn">♡</div>
                    <img src="https://www.pngall.com/wp-content/uploads/15/LV-Logo-PNG-Picture.png" alt="Luxury Watch">
                </div>
                <div class="product_details">
                    <h3>Luxury Watch Collection</h3>
                    <p>Swiss movement, sapphire crystal</p>
                    <div class="product_bottom">
                        <div class="price">$2,499</div>
                        <button class="add_to_cart" onclick="addCart('Luxury Watch')">Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="products_portion">
                <div class="product_image">
                    <span class="product_badge product_badge-new">New</span>
                    <div class="wishlist-btn">♡</div>
                    <img src="https://www.pngall.com/wp-content/uploads/15/LV-Logo-PNG-Picture.png" alt="Silk Scarf">
                </div>
                <div class="product_details">
                    <h3>Silk Scarf Deluxe</h3>
                    <p>100% silk with hand-rolled edges</p>
                    <div class="product_bottom">
                        <div class="price">$449</div>
                        <button class="add_to_cart" onclick="addCart('Silk Scarf Deluxe')">Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="products_portion">
                <div class="product_image">
                    <div class="wishlist-btn">♡</div>
                    <img src="https://www.pngall.com/wp-content/uploads/15/LV-Logo-PNG-Picture.png" alt="Premium Wallet">
                </div>
                <div class="product_details">
                    <h3>Premium Wallet</h3>
                    <p>Genuine leather with RFID protection</p>
                    <div class="product_bottom">
                        <div class="price">$349</div>
                        <button class="add_to_cart" onclick="addCart('Premium Wallet')">Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="products_portion">
                <div class="product_image">
                    <span class="product_badge product_badge-sale">Sale</span>
                    <div class="wishlist-btn">♡</div>
                    <img src="https://www.pngall.com/wp-content/uploads/15/LV-Logo-PNG-Picture.png" alt="Designer Sunglasses">
                </div>
                <div class="product_details">
                    <h3>Designer Sunglasses</h3>
                    <p>UV protection with luxury frames</p>
                    <div class="product_bottom">
                        <div class="price">$599</div>
                        <button class="add_to_cart" onclick="addCart('Designer Sunglasses')">Add to Cart</button>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="toast" id="toast"></div>

    <script>
        function setActive(el) {
            document.querySelectorAll('.filter_products').forEach(f => f.classList.remove('active'));
            el.classList.add('active');
        }

        function showToast(msg) {
            const t = document.getElementById('toast');
            t.textContent = msg;
            t.classList.add('show');
            setTimeout(() => t.classList.remove('show'), 3000);
        }

        function addCart(name) {
            showToast(`"${name}" added to cart ✨`);
        }

        document.querySelectorAll('.wishlist-btn').forEach(btn => {
            btn.addEventListener('click', e => {
                e.stopPropagation();
                btn.textContent = btn.textContent === '♡' ? '♥' : '♡';
                btn.style.color = btn.textContent === '♥' ? '#ff6b9d' : '';
            });
        });
    </script>

</body>
</html>