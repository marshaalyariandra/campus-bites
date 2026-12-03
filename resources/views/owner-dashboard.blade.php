<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $canteen->name }} Owner Dashboard — CampusBites</title>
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
            --gold: #B45309;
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
            padding: 28px 20px 64px;
            line-height: 1.5;
        }

        .wrap { max-width: 1160px; margin: 0 auto; }

        .top {
            background: linear-gradient(135deg, #2B060B 0%, #6D0F24 60%, #881337 100%);
            color: #FFFDFC;
            padding: 24px 28px;
            border-radius: 20px;
            border: 1px solid rgba(251, 191, 36, 0.28);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 22px;
            box-shadow: 0 18px 34px -14px rgba(43, 6, 11, 0.42);
        }

        .grid {
            display: grid;
            grid-template-columns: 1.15fr 1fr;
            gap: 22px;
            align-items: start;
        }
        @media (max-width: 940px) { .grid { grid-template-columns: 1fr; } }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 22px;
            margin-bottom: 16px;
            box-shadow: 0 6px 18px -8px rgba(43, 6, 11, 0.07);
        }

        .notif-box {
            background: var(--gold-soft);
            color: var(--gold);
            border: 1px solid #F59E0B;
            padding: 13px 18px;
            border-radius: 14px;
            font-weight: 700;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .order-box {
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 15px;
            margin-bottom: 12px;
            background: #FFFDFC;
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.22s ease, border-color 0.22s ease;
        }
        .order-box:hover {
            transform: translateY(-3px);
            border-color: #E2C5CB;
            box-shadow: 0 12px 22px -10px rgba(136, 19, 55, 0.16);
        }

        .menu-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding: 11px 0;
            border-bottom: 1px solid #F3E8EA;
            font-size: 13px;
        }
        .menu-row:last-child { border-bottom: none; }

        input[type="number"] {
            width: 110px;
            padding: 7px 9px;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 13px;
            font-weight: 700;
        }

        select {
            padding: 7px 10px;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            background: #FFFFFF;
        }

        .btn-sm {
            padding: 7px 13px;
            border: none;
            border-radius: 8px;
            background: linear-gradient(135deg, #881337, #BE123C);
            color: #FFFDFC;
            font-weight: 700;
            font-size: 12px;
            cursor: pointer;
            transition: transform 0.16s ease;
        }
        .btn-sm:hover { transform: scale(1.04); }

        .btn-light {
            padding: 8px 14px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.14);
            color: #FFFDFC;
            border: 1px solid rgba(255, 255, 255, 0.28);
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.15s ease, border-color 0.15s ease;
        }
        .btn-light:hover {
            background: rgba(255, 255, 255, 0.22);
            border-color: var(--gold-bright);
        }

        .mono { font-family: 'JetBrains Mono', monospace; }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="top">
            <div>
                <div class="mono" style="font-size:11px; color:var(--gold-bright); font-weight:700; letter-spacing:0.05em;">
                    // EXCLUSIVE CANTEEN OWNER DASHBOARD
                </div>
                <h1 style="font-size:24px; font-weight:800; margin-top:2px;">{{ $canteen->name }}</h1>
                <div style="font-size:13px; color:#F5DFE3;">
                    📍 {{ $canteen->location }} • 🕒 {{ $canteen->open_hours }}
                </div>
            </div>
            <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                <a href="{{ route('home') }}" class="btn-light">View Student Portal</a>
                <form action="{{ route('owner.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-light">Logout</button>
                </form>
            </div>
        </div>

        @if (session('status'))
            <div style="background:#ECFDF5; color:#065F46; border:1px solid #6EE7B7; padding:12px 16px; border-radius:12px; font-weight:700; margin-bottom:16px; font-size:14px;">
                ✓ {{ session('status') }}
            </div>
        @endif

        <div class="notif-box">
            🔔 Buyer Notifications for {{ $canteen->name }}: You have
            <span class="mono">{{ $pendingOrdersCount }}</span> pending order(s) waiting and
            <span class="mono">{{ $orders->count() }}</span> total order(s) for your stall.
        </div>

        <div class="grid">
            {{-- Pesanan Masuk Khusus Kantin Ini --}}
            <div class="card">
                <h2 style="font-size:18px; font-weight:800; color:var(--maroon-dark); margin-bottom:14px;">
                    📥 Incoming Buyer Orders ({{ $canteen->name }})
                </h2>

                @forelse ($orders as $order)
                    <div class="order-box">
                        <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:8px; flex-wrap:wrap;">
                            <div>
                                <strong class="mono" style="color:var(--maroon-dark);">{{ $order->order_code }}</strong>
                                — <strong>{{ $order->student_name }}</strong>
                                <div style="font-size:12px; color:var(--muted); margin-top:3px;">
                                    Mode: <strong>{{ strtoupper(str_replace('_', ' ', $order->order_type)) }}</strong>
                                    • Time: <strong>{{ $order->pickup_time }}</strong>
                                    • Pay: <strong>{{ strtoupper(str_replace('_', ' ', $order->payment_method)) }}</strong>
                                </div>
                                @if ($order->delivery_location)
                                    <div style="font-size:12px; color:var(--maroon-mid); font-weight:600; margin-top:2px;">
                                        📍 Location: {{ $order->delivery_location }}
                                    </div>
                                @endif
                            </div>

                            <form action="{{ route('owner.orders.status', $order->id) }}" method="POST" style="display:flex; gap:6px;">
                                @csrf
                                @method('PATCH')
                                <select name="status">
                                    <option value="Pending" {{ $order->status === 'Pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="Preparing" {{ $order->status === 'Preparing' ? 'selected' : '' }}>Preparing</option>
                                    <option value="Ready" {{ $order->status === 'Ready' ? 'selected' : '' }}>Ready</option>
                                </select>
                                <button type="submit" class="btn-sm">Update</button>
                            </form>
                        </div>

                        <ul style="margin:10px 0 6px 18px; font-size:13px;">
                            @foreach ($order->items as $item)
                                <li>
                                    {{ $item->menu_name }} <span class="mono">(x{{ $item->qty }})</span>
                                    — <span class="mono">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                </li>
                            @endforeach
                        </ul>

                        @if ($order->notes)
                            <div style="font-size:12px; color:var(--crimson); font-weight:600; margin-top:4px;">
                                Note: {{ $order->notes }}
                            </div>
                        @endif

                        <div class="mono" style="font-weight:800; font-size:13px; color:var(--maroon-mid); margin-top:6px;">
                            Total: Rp {{ number_format($order->total_price, 0, ',', '.') }}
                        </div>
                    </div>
                @empty
                    <p style="font-size:14px; color:var(--muted);">
                        No buyer orders for {{ $canteen->name }} yet.
                    </p>
                @endforelse
            </div>

            {{-- Ubah Harga Menu Khusus Kantin Ini --}}
            <div class="card">
                <h2 style="font-size:18px; font-weight:800; color:var(--maroon-dark); margin-bottom:14px;">
                    💲 Edit Menu Prices ({{ $canteen->name }})
                </h2>

                @foreach ($menus as $menu)
                    <div class="menu-row">
                        <div>
                            <div style="font-weight:700; color:var(--maroon-dark);">{{ $menu->name }}</div>
                            <div style="font-size:11px; color:var(--muted);">{{ $menu->category }}</div>
                        </div>
                        <form action="{{ route('owner.menus.price', $menu->id) }}" method="POST" style="display:flex; gap:6px; align-items:center;">
                            @csrf
                            @method('PATCH')
                            <input type="number" name="price" value="{{ (int) $menu->price }}" min="500" step="500" required>
                            <button type="submit" class="btn-sm">Save</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</body>
</html>