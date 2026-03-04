<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Vertae</title>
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

        .brand { display: flex; align-items: center; gap: 0.75rem; text-decoration: none; cursor: pointer; }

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
            padding: 100px 3rem 4rem;
            max-width: 1400px; margin: 0 auto;
        }

        /* ── CART HEADER ── */
        .cart_header { margin-bottom: 2.5rem; }

        .cart_eyebrow {
            font-size: 10px; font-weight: 600;
            letter-spacing: 4px; text-transform: uppercase;
            color: var(--accent); margin-bottom: 0.5rem;
        }

        .cart_header h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(32px, 4vw, 52px);
            font-weight: 300; line-height: 1.05;
        }

        .cart_header h1 em { font-style: italic; color: var(--accent); }

        .cart_header p {
            font-size: 13px; font-weight: 300;
            color: var(--text-muted); letter-spacing: 1px;
            margin-top: 0.5rem;
        }

        /* ── LAYOUT ── */
        .cart_container {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 2rem;
        }

        /* ── CART ITEMS ── */
        .cart_items { display: flex; flex-direction: column; gap: 1rem; }

        .cart_item {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 1.5rem;
            display: flex;
            gap: 1.5rem;
            transition: all 0.35s ease;
        }
        .cart_item:hover {
            border-color: rgba(255,107,157,0.2);
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        }

        .item_image {
            width: 130px; height: 130px;
            background: linear-gradient(145deg, #1a0f3c 0%, #2d1b69 100%);
            border-radius: 14px;
            border: 1px solid var(--border);
            display: flex; align-items: center; justify-content: center;
            font-size: 54px; flex-shrink: 0;
            position: relative; overflow: hidden;
        }
        .item_image::before {
            content: '';
            position: absolute; inset: 0;
            background: radial-gradient(circle at 60% 35%, rgba(255,107,157,0.15) 0%, transparent 70%);
        }
        .item_image span { position: relative; z-index: 1; }

        .item_details {
            flex: 1; display: flex;
            flex-direction: column; justify-content: space-between;
        }

        .item_header h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 20px; font-weight: 400; color: white;
            margin-bottom: 0.25rem;
        }

        .item_header p {
            font-size: 12px; font-weight: 300;
            color: var(--text-muted); letter-spacing: 1px;
            text-transform: uppercase;
        }

        .item_meta { display: flex; gap: 0.75rem; margin: 0.75rem 0; }

        .item_meta span {
            font-size: 12px; font-weight: 400;
            color: var(--text-soft);
            background: rgba(255,255,255,0.06);
            border: 1px solid var(--border);
            padding: 0.3rem 0.75rem;
            border-radius: 50px;
        }

        .item_footer { display: flex; justify-content: space-between; align-items: center; }

        .quantity_control {
            display: flex; align-items: center; gap: 0.5rem;
            background: rgba(255,255,255,0.06);
            border: 1px solid var(--border);
            padding: 0.35rem;
            border-radius: 10px;
        }

        .quantity_btn {
            width: 30px; height: 30px;
            border: none;
            background: rgba(255,255,255,0.06);
            border-radius: 7px;
            cursor: pointer;
            font-size: 18px; font-weight: 400;
            color: white;
            display: flex; align-items: center; justify-content: center;
            transition: all 0.25s ease;
        }
        .quantity_btn:hover {
            background: linear-gradient(135deg, var(--accent) 0%, #c44b7a 100%);
        }

        .quantity_value {
            font-family: 'Cormorant Garamond', serif;
            font-size: 18px; min-width: 28px; text-align: center;
        }

        .item_price {
            font-family: 'Cormorant Garamond', serif;
            font-size: 24px; font-weight: 400; color: white;
        }

        .remove_btn {
            background: none; border: none;
            color: var(--text-muted);
            cursor: pointer; font-size: 17px;
            margin-left: 1rem;
            transition: all 0.25s ease;
            line-height: 1;
        }
        .remove_btn:hover { color: var(--accent); transform: scale(1.15); }

        /* ── SUMMARY ── */
        .cart_summary { position: sticky; top: 90px; height: fit-content; }

        .summary_card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 2rem;
        }

        .summary_title {
            font-size: 10px; font-weight: 600;
            letter-spacing: 3px; text-transform: uppercase;
            color: var(--text-muted); margin-bottom: 0.5rem;
        }

        .summary_card h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 28px; font-weight: 300; color: white;
            margin-bottom: 1.75rem;
        }

        .summary_row {
            display: flex; justify-content: space-between;
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--border);
        }
        .summary_row:last-of-type { border-bottom: none; }

        .summary_row span:first-child {
            font-size: 13px; font-weight: 300;
            color: var(--text-muted); letter-spacing: 0.3px;
        }
        .summary_row span:last-child {
            font-size: 14px; font-weight: 500; color: white;
        }

        .summary_total {
            font-family: 'Cormorant Garamond', serif !important;
            font-size: 20px !important; font-weight: 400 !important;
            color: white !important;
        }

        #discount { color: var(--accent) !important; }

        /* promo */
        .promo_code { margin: 1.5rem 0; }

        .promo_label {
            font-size: 10px; font-weight: 600;
            letter-spacing: 2px; text-transform: uppercase;
            color: var(--text-muted); margin-bottom: 0.6rem;
        }

        .promo_input { display: flex; gap: 0.5rem; }

        .promo_input input {
            flex: 1;
            background: rgba(255,255,255,0.05);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0.7rem 1rem;
            font-family: 'Jost', sans-serif;
            font-size: 13px; font-weight: 300; color: white;
            outline: none; transition: all 0.3s ease;
        }
        .promo_input input::placeholder { color: var(--text-muted); }
        .promo_input input:focus {
            border-color: rgba(255,107,157,0.5);
            box-shadow: 0 0 0 3px rgba(255,107,157,0.08);
        }

        .apply_btn {
            padding: 0.7rem 1.1rem;
            background: rgba(255,255,255,0.06);
            border: 1px solid var(--border);
            border-radius: 10px;
            font-family: 'Jost', sans-serif;
            font-size: 12px; font-weight: 600;
            letter-spacing: 1.5px; text-transform: uppercase;
            color: white; cursor: pointer;
            transition: all 0.3s ease;
            white-space: nowrap;
        }
        .apply_btn:hover {
            background: linear-gradient(135deg, var(--accent) 0%, #c44b7a 100%);
            border-color: transparent;
        }

        .checkout_btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, var(--accent) 0%, #c44b7a 100%);
            color: white; border: none;
            border-radius: 12px;
            font-family: 'Jost', sans-serif;
            font-size: 12px; font-weight: 600;
            letter-spacing: 2.5px; text-transform: uppercase;
            cursor: pointer; transition: all 0.3s ease;
            margin-top: 0.5rem; position: relative; overflow: hidden;
        }
        .checkout_btn::before {
            content: '';
            position: absolute; top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);
            transition: left 0.5s ease;
        }
        .checkout_btn:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(255,107,157,0.4); }
        .checkout_btn:hover::before { left: 100%; }

        .continue_shopping {
            display: block; text-align: center;
            margin-top: 1rem;
            font-size: 12px; font-weight: 400;
            letter-spacing: 1.5px; text-transform: uppercase;
            color: var(--text-muted); text-decoration: none;
            transition: color 0.3s;
        }
        .continue_shopping:hover { color: white; }

        /* ── EMPTY STATE ── */
        .empty_cart {
            grid-column: 1 / -1;
            text-align: center;
            padding: 5rem 2rem;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 24px;
        }

        .empty_cart_icon { font-size: 72px; margin-bottom: 1.5rem; }

        .empty_cart h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 38px; font-weight: 300;
            color: white; margin-bottom: 0.75rem;
        }

        .empty_cart h2 em { font-style: italic; color: var(--accent); }

        .empty_cart p {
            font-size: 14px; font-weight: 300;
            color: var(--text-muted); margin-bottom: 2.5rem;
        }

        .shop_now_btn {
            display: inline-block;
            padding: 0.9rem 2.5rem;
            background: linear-gradient(135deg, var(--accent) 0%, #c44b7a 100%);
            color: white; text-decoration: none;
            border-radius: 50px;
            font-family: 'Jost', sans-serif;
            font-size: 12px; font-weight: 600;
            letter-spacing: 2px; text-transform: uppercase;
            transition: all 0.3s ease;
        }
        .shop_now_btn:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(255,107,157,0.4); }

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
            .cart_container { grid-template-columns: 1fr; }
            .cart_summary { position: static; }
        }
        @media (max-width: 768px) {
            #top { padding: 0 1.25rem; }
            .search_bar { display: none; }
            .nav_links { display: none; }
            .option_bar { display: flex; }
            .content { padding: 90px 1.25rem 3rem; }
            .cart_item { flex-direction: column; }
            .item_image { width: 100%; height: 180px; }
            .item_footer { flex-direction: column; gap: 1rem; align-items: flex-start; }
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
            <a href="{{ route('cart') }}" class="active">Cart</a>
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

    <!-- ── CONTENT ── -->
    <div class="content">
        @auth
        <div class="cart_header">
            <p class="cart_eyebrow">Your selection</p>
            <h1>Shopping <em>Cart</em></h1>
            <p id="item_count">3 items in your cart</p>
        </div>

        <div class="cart_container" id="cart_container">
            <div class="cart_items" id="cart_items"></div>

            <div class="cart_summary">
                <div class="summary_card">
                    <p class="summary_title">Breakdown</p>
                    <h2>Order Summary</h2>

                    <div class="summary_row">
                        <span>Subtotal</span>
                        <span id="subtotal">$0.00</span>
                    </div>
                    <div class="summary_row">
                        <span>Shipping</span>
                        <span id="shipping">$15.00</span>
                    </div>
                    <div class="summary_row">
                        <span>Tax (18%)</span>
                        <span id="tax">$0.00</span>
                    </div>
                    <div class="summary_row">
                        <span>Discount</span>
                        <span id="discount">-$0.00</span>
                    </div>
                    <div class="summary_row" style="margin-top:0.5rem; padding-top:1rem; border-top:1px solid var(--border); border-bottom:none;">
                        <span class="summary_total">Total</span>
                        <span class="summary_total" id="total">$0.00</span>
                    </div>

                    <div class="promo_code">
                        <p class="promo_label">Promo Code</p>
                        <div class="promo_input">
                            <input type="text" id="promo_input" placeholder="e.g. VERTAE10">
                            <button class="apply_btn" onclick="applyPromo()">Apply</button>
                        </div>
                    </div>

                    <button class="checkout_btn" onclick="checkout()">Proceed to Checkout</button>
                    <a href="{{ route('clienthome') }}" class="continue_shopping">← Continue Shopping</a>
                </div>
            </div>
        </div>
        @endauth

         @guest
        <div class="cart_container" id="cart_container">
            <div class="empty_cart">
                <div class="empty_cart_icon">🛍️</div>
                <h2>Log In To View Your <em>Cart.</em></h2>
                <p>Looks like you haven't logged in yet, log in to view your cart.</p>
                <a href="{{ route('showClientLogin') }}" class="shop_now_btn">Log In
                </a>
            </div>
        </div>
        @endguest    
          

                

    </div>

    <div class="toast" id="toast"></div>

    <script>
        let cartItems = [
            { id: 1, name: "Designer Silk Dress",    brand: "Luxury Brand",     price: 450, quantity: 1, size: "M",        color: "Navy Blue", image: "🎀" },
            { id: 2, name: "Premium Leather Handbag", brand: "Elite Collection", price: 680, quantity: 1, size: "One Size",  color: "Black",     image: "👜" },
            { id: 3, name: "Classic Wool Coat",       brand: "Heritage Fashion", price: 520, quantity: 2, size: "L",         color: "Charcoal",  image: "🧥" }
        ];

        let discount = 0;
        const shippingCost = 15;
        const taxRate = 0.18;

        function showToast(msg) {
            const t = document.getElementById('toast');
            t.textContent = msg;
            t.classList.add('show');
            setTimeout(() => t.classList.remove('show'), 3000);
        }

        function renderCart() {
            const container = document.getElementById('cart_items');

            if (cartItems.length === 0) {
                document.getElementById('cart_container').innerHTML = `
                    <div class="empty_cart">
                        <div class="empty_cart_icon">🛍️</div>
                        <h2>Your cart is <em>empty.</em></h2>
                        <p>Looks like you haven't added any pieces to your cart yet.</p>
                        <a href="{{ route('clienthome') }}" class="shop_now_btn">Explore Collection</a>
                    </div>`;
                return;
            }

            container.innerHTML = cartItems.map(item => `
                <div class="cart_item">
                    <div class="item_image"><span>${item.image}</span></div>
                    <div class="item_details">
                        <div class="item_header">
                            <h3>${item.name}</h3>
                            <p>${item.brand}</p>
                        </div>
                        <div class="item_meta">
                            <span>Size: ${item.size}</span>
                            <span>Color: ${item.color}</span>
                        </div>
                        <div class="item_footer">
                            <div class="quantity_control">
                                <button class="quantity_btn" onclick="updateQuantity(${item.id}, -1)">−</button>
                                <span class="quantity_value">${item.quantity}</span>
                                <button class="quantity_btn" onclick="updateQuantity(${item.id}, 1)">+</button>
                            </div>
                            <div style="display:flex; align-items:center; gap:0.5rem;">
                                <span class="item_price">$${(item.price * item.quantity).toFixed(2)}</span>
                                <button class="remove_btn" onclick="removeItem(${item.id})" title="Remove">✕</button>
                            </div>
                        </div>
                    </div>
                </div>
            `).join('');

            updateSummary();
        }

        function updateQuantity(id, change) {
            const item = cartItems.find(i => i.id === id);
            if (item) { item.quantity = Math.max(1, item.quantity + change); renderCart(); }
        }

        function removeItem(id) {
            cartItems = cartItems.filter(i => i.id !== id);
            showToast('Item removed from cart.');
            renderCart();
        }

        function updateSummary() {
            const subtotal = cartItems.reduce((s, i) => s + i.price * i.quantity, 0);
            const tax = subtotal * taxRate;
            const total = subtotal + shippingCost + tax - discount;
            document.getElementById('subtotal').textContent = `$${subtotal.toFixed(2)}`;
            document.getElementById('tax').textContent     = `$${tax.toFixed(2)}`;
            document.getElementById('total').textContent   = `$${total.toFixed(2)}`;
            document.getElementById('discount').textContent = `-$${discount.toFixed(2)}`;
            const count = cartItems.reduce((s, i) => s + i.quantity, 0);
            document.getElementById('item_count').textContent = `${count} item${count !== 1 ? 's' : ''} in your cart`;
        }

        function applyPromo() {
            const code = document.getElementById('promo_input').value.trim().toUpperCase();
            const subtotal = cartItems.reduce((s, i) => s + i.price * i.quantity, 0);
            if (code === 'VERTAE10')  { discount = subtotal * 0.10; showToast('Promo applied — 10% off! ✨'); updateSummary(); }
            else if (code === 'LUXURY20') { discount = subtotal * 0.20; showToast('Promo applied — 20% off! ✨'); updateSummary(); }
            else if (code)            { showToast('Invalid promo code.'); }
        }

        function checkout() {
            if (!cartItems.length) { showToast('Your cart is empty!'); return; }
            showToast(`Redirecting to checkout… ${document.getElementById('total').textContent} ✨`);
        }

        renderCart();
    </script>
</body>
</html>