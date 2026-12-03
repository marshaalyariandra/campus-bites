<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusBites — Engineering Canteen Pre-Order</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-main: #FCF9F8;
            --surface: #FFFFFF;
            --maroon-dark: #2B060B;
            --maroon-deep: #580C18;
            --maroon-mid: #881337;
            --crimson: #BE123C;
            --gold: #D97706;
            --gold-bright: #FBBF24;
            --gold-soft: #FEF3C7;
            --ink: #1C0D10;
            --muted: #6B5357;
            --border: #EADADD;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-main);
            background-image:
                radial-gradient(circle at 12% 10%, rgba(190, 18, 60, 0.05), transparent 35%),
                radial-gradient(circle at 88% 85%, rgba(217, 119, 6, 0.06), transparent 35%);
            color: var(--ink);
            line-height: 1.5;
        }

        /* Navbar */
        .navbar {
            background: rgba(43, 6, 11, 0.94);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(251, 191, 36, 0.22);
            position: sticky;
            top: 0;
            z-index: 50;
            color: #FFFDFC;
        }
        .nav-inner {
            max-width: 1220px;
            margin: 0 auto;
            padding: 15px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            font-weight: 800;
            font-size: 20px;
            color: #FFFDFC;
            text-decoration: none;
            letter-spacing: -0.02em;
        }
        .brand-icon {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, #BE123C, #D97706);
            color: #FFFDFC;
            border-radius: 10px;
            display: grid;
            place-items: center;
            font-weight: 700;
            font-size: 14px;
            font-family: 'JetBrains Mono', monospace;
            box-shadow: 0 4px 12px rgba(190, 18, 60, 0.45);
        }
        .nav-status {
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 13px;
            font-weight: 600;
            flex-wrap: wrap;
        }
        .nav-link {
            color: #FFFDFC;
            text-decoration: none;
            font-size: 13px;
            transition: color 0.15s ease;
        }
        .nav-link:hover {
            color: var(--gold-bright);
        }
        .nav-owner-btn {
            color: #FFFDFC;
            text-decoration: none;
            font-size: 13px;
            border: 1px solid rgba(255, 255, 255, 0.28);
            padding: 5px 11px;
            border-radius: 8px;
            transition: border-color 0.15s ease, background 0.15s ease;
        }
        .nav-owner-btn:hover {
            border-color: var(--gold-bright);
            background: rgba(255, 255, 255, 0.08);
        }
        .pill-badge {
            background: rgba(251, 191, 36, 0.14);
            color: var(--gold-bright);
            border: 1px solid rgba(251, 191, 36, 0.35);
            padding: 6px 14px;
            border-radius: 999px;
        }

        /* Container */
        .container {
            max-width: 1220px;
            margin: 0 auto;
            padding: 28px 24px 64px;
        }

        /* Hero Section + Animated Wave */
        .hero {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #2B060B 0%, #6D0F24 55%, #881337 100%);
            border: 1px solid rgba(251, 191, 36, 0.28);
            color: #FFFDFC;
            border-radius: 22px;
            padding: 40px 42px 58px;
            margin-bottom: 34px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 24px;
            flex-wrap: wrap;
            box-shadow: 0 24px 45px -16px rgba(69, 10, 10, 0.48);
        }
        .hero::before {
            content: "";
            position: absolute;
            width: 340px;
            height: 340px;
            top: -120px;
            right: -60px;
            background: radial-gradient(circle, rgba(251, 191, 36, 0.22), transparent 70%);
            pointer-events: none;
        }
        .hero-content {
            position: relative;
            z-index: 2;
        }
        .hero-tag {
            display: inline-block;
            font-family: 'JetBrains Mono', monospace;
            background: rgba(251, 191, 36, 0.15);
            color: var(--gold-bright);
            border: 1px solid rgba(251, 191, 36, 0.35);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            padding: 5px 12px;
            border-radius: 8px;
            margin-bottom: 12px;
        }
        .hero h1 {
            font-size: 32px;
            font-weight: 800;
            line-height: 1.2;
            max-width: 570px;
            margin-bottom: 10px;
            letter-spacing: -0.02em;
        }
        .hero p {
            color: #F5DFE3;
            font-size: 15px;
            max-width: 530px;
        }

        /* Wave SVG at bottom of Hero */
        .hero-wave {
            position: absolute;
            left: 0;
            bottom: -1px;
            width: 200%;
            height: 38px;
            pointer-events: none;
            animation: waveFlow 9s linear infinite;
        }
        @keyframes waveFlow {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        /* Order Mode Switcher */
        .mode-box {
            position: relative;
            z-index: 2;
            background: rgba(25, 4, 8, 0.55);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(251, 191, 36, 0.28);
            padding: 18px;
            border-radius: 16px;
            min-width: 295px;
        }
        .mode-label {
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            color: var(--gold-bright);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 700;
            margin-bottom: 10px;
            display: block;
        }
        .mode-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }
        .mode-btn {
            padding: 11px 14px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            background: transparent;
            color: #FFFDFC;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), background 0.2s, box-shadow 0.2s;
        }
        .mode-btn:hover {
            transform: translateY(-3px) scale(1.03);
            border-color: var(--gold-bright);
        }
        .mode-btn.active {
            background: linear-gradient(135deg, #F59E0B, #D97706);
            border-color: var(--gold-bright);
            color: #2B060B;
            box-shadow: 0 8px 20px rgba(245, 158, 11, 0.38);
        }

        /* Alert Toast */
        .toast {
            background: #ECFDF5;
            color: #065F46;
            border: 1px solid #6EE7B7;
            padding: 12px 18px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 24px;
        }

        /* Section Titles */
        .section-head {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin-bottom: 16px;
        }
        .section-head h2 {
            font-size: 20px;
            font-weight: 800;
            color: var(--maroon-dark);
        }
        .section-head span {
            font-size: 13px;
            color: var(--muted);
        }

        /* 4 Canteen Cards with 3D Pop-Forward Hover */
        .canteen-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 38px;
        }
        @media (max-width: 980px) { .canteen-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 560px) { .canteen-grid { grid-template-columns: 1fr; } }

        .canteen-card {
            position: relative;
            background: var(--surface);
            border: 1.5px solid var(--border);
            border-radius: 18px;
            padding: 22px;
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                        border-color 0.25s ease;
        }
        .canteen-card:hover {
            transform: translateY(-8px) scale(1.025);
            border-color: var(--crimson);
            box-shadow: 0 22px 36px -12px rgba(136, 19, 55, 0.28),
                        0 0 0 1px rgba(217, 119, 6, 0.25);
            z-index: 5;
        }
        .canteen-card.active {
            border-color: var(--maroon-mid);
            background: linear-gradient(180deg, #FFF1F2 0%, #FFFFFF 100%);
            box-shadow: 0 14px 28px -10px rgba(136, 19, 55, 0.26);
        }
        .canteen-specialty {
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            font-weight: 700;
            color: var(--maroon-mid);
            background: #FFE4E6;
            padding: 4px 10px;
            border-radius: 6px;
            align-self: flex-start;
            margin-bottom: 10px;
        }
        .canteen-card h3 {
            font-size: 18px;
            font-weight: 800;
            color: var(--maroon-dark);
            margin-bottom: 4px;
        }
        .canteen-meta {
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 10px;
        }
        .canteen-desc {
            font-size: 13px;
            color: #3F2A2E;
            margin-bottom: 14px;
        }
        .canteen-cta {
            font-size: 13px;
            font-weight: 700;
            color: var(--crimson);
            transition: transform 0.2s ease;
        }
        .canteen-card:hover .canteen-cta {
            transform: translateX(4px);
        }

        /* Workspace */
        .workspace {
            display: grid;
            grid-template-columns: 1fr 375px;
            gap: 24px;
            align-items: start;
        }
        @media (max-width: 940px) { .workspace { grid-template-columns: 1fr; } }

        .panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 6px 18px -6px rgba(43, 6, 11, 0.07);
        }

        /* Smooth Slide Swap for Canteen & Category */
        .menu-slide-enter {
            animation: slideSwap 0.26s cubic-bezier(0.22, 1, 0.36, 1);
        }
        @keyframes slideSwap {
            from {
                opacity: 0.25;
                transform: translateX(18px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Category Tabs */
        .tabs {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin: 16px 0 22px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border);
        }
        .tab {
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            color: var(--muted);
            background: #F6ECEE;
            transition: transform 0.2s ease, background 0.2s ease, color 0.2s ease;
        }
        .tab:hover {
            transform: translateY(-2px);
            background: #EAD4D9;
            color: var(--maroon-dark);
        }
        .tab.active {
            background: linear-gradient(135deg, #580C18, #881337);
            color: #FFFDFC;
            box-shadow: 0 6px 14px -4px rgba(136, 19, 55, 0.45);
        }

        /* Menu Items Grid with Lift Hover */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        @media (max-width: 640px) { .menu-grid { grid-template-columns: 1fr; } }

        .menu-card {
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 16px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 12px;
            background: #FFFFFF;
            transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.24s ease,
                        border-color 0.24s ease;
        }
        .menu-card:hover {
            transform: translateY(-5px) scale(1.015);
            border-color: #FDA4AF;
            box-shadow: 0 16px 26px -10px rgba(136, 19, 55, 0.22);
        }
        .menu-cat {
            font-family: 'JetBrains Mono', monospace;
            font-size: 10px;
            font-weight: 700;
            color: var(--crimson);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .menu-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--maroon-dark);
            margin: 3px 0 4px;
        }
        .menu-note {
            font-size: 12px;
            color: var(--muted);
        }
        .menu-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 10px;
            border-top: 1px dashed var(--border);
        }
        .menu-price {
            font-family: 'JetBrains Mono', monospace;
            font-size: 13px;
            font-weight: 700;
            background: var(--gold-soft);
            color: var(--gold);
            padding: 4px 9px;
            border-radius: 7px;
        }
        .btn-add {
            background: linear-gradient(135deg, #881337, #BE123C);
            color: #FFFFFF;
            border: none;
            padding: 8px 14px;
            border-radius: 9px;
            font-weight: 700;
            font-size: 12px;
            cursor: pointer;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .btn-add:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 14px rgba(190, 18, 60, 0.35);
        }

        /* Sticky Cart */
        .cart-panel {
            position: sticky;
            top: 86px;
            border-top: 4px solid var(--maroon-mid);
        }
        .cart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 14px;
        }
        .cart-item {
            padding: 12px 0;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }
        .qty-controls {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .qty-btn {
            width: 26px;
            height: 26px;
            border-radius: 7px;
            border: 1px solid var(--border);
            background: #F6ECEE;
            color: var(--maroon-dark);
            font-weight: 800;
            cursor: pointer;
            transition: 0.15s;
        }
        .qty-btn:hover {
            background: #FFE4E6;
            border-color: var(--crimson);
            transform: scale(1.08);
        }
        .checkout-btn {
            display: block;
            width: 100%;
            text-align: center;
            text-decoration: none;
            background: linear-gradient(135deg, #580C18 0%, #881337 60%, #BE123C 100%);
            color: #FFFFFF;
            border: none;
            padding: 13px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            margin-top: 16px;
            box-shadow: 0 10px 22px -6px rgba(136, 19, 55, 0.5);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .checkout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 26px -6px rgba(190, 18, 60, 0.55);
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="nav-inner">
            <a href="{{ route('home') }}" class="brand">
                <div class="brand-icon">&lt;/&gt;</div>
                <span>CampusBites <span style="color: var(--gold-bright); font-weight: 600;">Eng</span></span>
            </a>
            <div class="nav-status">
                <a href="{{ route('orders.history') }}" class="nav-link">🔔 Orders</a>

                @if (session('student_user'))
                    <span style="color: var(--gold-bright); font-size: 13px;">
                        🎓 {{ session('student_user.name') }}
                    </span>
                    <form action="{{ route('student.logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" style="background:none; border:none; color:#FDA4AF; font-size:12px; font-weight:700; cursor:pointer;">
                            (Logout)
                        </button>
                    </form>
                @else
                    <a href="{{ route('student.login') }}" class="nav-link" style="color: var(--gold-bright);">🎓 Student Login</a>
                @endif

                <a href="{{ route('owner.login') }}" class="nav-owner-btn">🏪 Owner Login</a>

                <span class="pill-badge">
                    {{ $orderType === 'take_away' ? '🛍️ Take Away' : '🍽️ Dine In' }}
                </span>
                <span>Cart: <strong style="color: var(--gold-bright);">{{ $totalItems }}</strong> item(s)</span>
            </div>
        </div>
    </nav>

    <div class="container">
        @if (session('status'))
            <div class="toast">✓ {{ session('status') }}</div>
        @endif

        {{-- Hero Banner with Flowing Maroon Wave --}}
        <section class="hero">
            <div class="hero-content">
                <span class="hero-tag">// Engineering Faculty Canteen Portal</span>
                <h1>Smart Pre-Order System for Campus Canteens.</h1>
                <p>No more long lunch queues between lab sessions. Choose your dining mode, pick one of our 4 partner canteens, and build your order in seconds.</p>
            </div>

            <div class="mode-box">
                <span class="mode-label">01 // Select Dining Mode</span>
                <form action="{{ route('order-type.set') }}" method="POST" class="mode-buttons">
                    @csrf
                    <button type="submit" name="order_type" value="dine_in"
                        class="mode-btn {{ $orderType === 'dine_in' ? 'active' : '' }}">
                        🍽️ Dine In
                    </button>
                    <button type="submit" name="order_type" value="take_away"
                        class="mode-btn {{ $orderType === 'take_away' ? 'active' : '' }}">
                        🛍️ Take Away
                    </button>
                </form>
            </div>

            {{-- Subtle Animated Wave --}}
            <svg class="hero-wave" viewBox="0 0 1440 60" preserveAspectRatio="none">
                <path fill="rgba(255, 255, 255, 0.08)" d="M0,30 C240,60 480,0 720,30 C960,60 1200,0 1440,30 L1440,60 L0,60 Z"></path>
            </svg>
        </section>

        {{-- 4 Canteen Cards --}}
        <div class="section-head">
            <h2>02 // Choose a Canteen</h2>
            <span>Click a stall to smoothly switch menu &amp; signature flavor</span>
        </div>

        <div class="canteen-grid">
            @foreach ($canteens as $canteen)
                @php $isActive = $selectedCanteen && $selectedCanteen->id === $canteen->id; @endphp
                <a href="{{ route('home', ['canteen' => $canteen->slug, 'category' => $selectedCategory]) }}"
                   class="canteen-card {{ $isActive ? 'active' : '' }}">
                    <div>
                        <span class="canteen-specialty">{{ $canteen->badge_label }}</span>
                        <h3>{{ $canteen->name }}</h3>
                        <div class="canteen-meta">📍 {{ $canteen->location }} • 🕒 {{ $canteen->open_hours }}</div>
                        <p class="canteen-desc">{{ $canteen->description }}</p>
                    </div>
                    <div class="canteen-cta">
                        {{ $isActive ? '● Active Canteen Menu' : 'Browse Menu →' }}
                    </div>
                </a>
            @endforeach
        </div>

        {{-- Menu & Cart --}}
        <div class="workspace">
            <section class="panel" id="menu-section">
                <div class="section-head" style="margin-bottom: 4px;">
                    <h2>{{ $selectedCanteen?->name }} — Menu</h2>
                    <span>{{ $menus->count() }} items available</span>
                </div>
                <p style="font-size: 13px; color: var(--muted);">{{ $selectedCanteen?->description }}</p>

                <div class="tabs">
                    @foreach (['All', 'Main Meals', 'Snacks', 'Drinks'] as $cat)
                        <a href="{{ route('home', ['canteen' => $selectedCanteen?->slug, 'category' => $cat]) }}"
                           class="tab {{ $selectedCategory === $cat ? 'active' : '' }}">
                            {{ $cat }}
                        </a>
                    @endforeach
                </div>

                <div class="menu-grid">
                    @foreach ($menus as $menu)
                        <div class="menu-card">
                            <div>
                                <span class="menu-cat">{{ $menu->category }}</span>
                                <h4 class="menu-title">{{ $menu->name }}</h4>
                                <p class="menu-note">{{ $menu->description }}</p>
                            </div>
                            <div class="menu-footer">
                                <span class="menu-price">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                                <form action="{{ route('cart.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                                    <button type="submit" class="btn-add">+ Add to Cart</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Cart Sidebar --}}
            <aside class="panel cart-panel">
                <div class="cart-header">
                    <h2 style="font-size: 19px; font-weight: 800; color: var(--maroon-dark);">Your Order Cart</h2>
                    @if (!empty($cart))
                        <form action="{{ route('cart.clear') }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background:none;border:none;color:#DC2626;font-size:12px;font-weight:700;cursor:pointer;">
                                Clear All
                            </button>
                        </form>
                    @endif
                </div>

                <div style="background: #F6ECEE; border: 1px solid var(--border); padding: 10px 12px; border-radius: 10px; font-size: 13px; margin-bottom: 12px;">
                    Mode: <strong>{{ $orderType === 'take_away' ? 'Take Away (Packaged)' : 'Dine In (Eat at Canteen)' }}</strong>
                </div>

                @forelse ($cart as $item)
                    <div class="cart-item">
                        <div>
                            <div style="font-weight: 700; font-size: 14px; color: var(--maroon-dark);">{{ $item['name'] }}</div>
                            <div style="font-size: 12px; color: var(--crimson); font-weight: 600;">
                                {{ $item['canteen_name'] }}
                            </div>
                            <div style="font-size: 12px; color: var(--muted); font-family: 'JetBrains Mono', monospace;">
                                Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}
                            </div>
                        </div>

                        <div class="qty-controls">
                            <form action="{{ route('cart.update', $item['menu_id']) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="action" value="decrease">
                                <button type="submit" class="qty-btn">−</button>
                            </form>
                            <span style="font-weight: 700; font-size: 14px; min-width: 18px; text-align: center;">
                                {{ $item['qty'] }}
                            </span>
                            <form action="{{ route('cart.update', $item['menu_id']) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="action" value="increase">
                                <button type="submit" class="qty-btn">+</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p style="text-align: center; color: var(--muted); font-size: 14px; padding: 28px 0;">
                        Your cart is empty.<br>Select a meal from the menu to start!
                    </p>
                @endforelse

                <div style="margin-top: 16px; padding-top: 14px; border-top: 1px solid var(--border);">
                    <div style="display: flex; justify-content: space-between; align-items: center; font-size: 16px; font-weight: 800;">
                        <span>Total Payment</span>
                        <span style="font-family: 'JetBrains Mono', monospace; color: var(--maroon-mid);">
                            Rp {{ number_format($totalAmount, 0, ',', '.') }}
                        </span>
                    </div>
                    <a href="{{ route('checkout.index') }}" class="checkout-btn">
                        Proceed to Checkout →
                    </a>
                </div>
            </aside>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            sessionStorage.removeItem('campusbites_scroll_y');

            async function swapMenuSection(url) {
                const currentSection = document.getElementById('menu-section');
                if (!currentSection) {
                    window.location.href = url;
                    return;
                }

                try {
                    const response = await fetch(url, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    if (!response.ok) {
                        window.location.href = url;
                        return;
                    }

                    const htmlText = await response.text();
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(htmlText, 'text/html');
                    const nextSection = doc.getElementById('menu-section');
                    const nextCanteenGrid = doc.querySelector('.canteen-grid');
                    const currentCanteenGrid = document.querySelector('.canteen-grid');

                    if (!nextSection) {
                        window.location.href = url;
                        return;
                    }

                    if (nextCanteenGrid && currentCanteenGrid) {
                        currentCanteenGrid.innerHTML = nextCanteenGrid.innerHTML;
                    }

                    currentSection.innerHTML = nextSection.innerHTML;
                    currentSection.classList.remove('menu-slide-enter');
                    void currentSection.offsetWidth;
                    currentSection.classList.add('menu-slide-enter');

                    window.history.pushState({}, '', url);
                } catch (err) {
                    window.location.href = url;
                }
            }

            document.addEventListener('click', function (e) {
                const canteenLink = e.target.closest('.canteen-grid a.canteen-card');
                const tabLink = e.target.closest('#menu-section .tabs a.tab');
                const targetLink = canteenLink || tabLink;

                if (targetLink && targetLink.href) {
                    e.preventDefault();
                    swapMenuSection(targetLink.href);
                }
            });
        });
    </script>

</body>
</html>