<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History & Notifications — CampusBites</title>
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

        .wrap { max-width: 940px; margin: 0 auto; }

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
        .top h1 { font-size: 24px; font-weight: 800; letter-spacing: -0.02em; }
        .top p { font-size: 13px; color: #F5DFE3; margin-top: 2px; }

        .top-actions { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
        .btn {
            padding: 9px 15px;
            border-radius: 10px;
            background: linear-gradient(135deg, #F59E0B, #D97706);
            color: #2B060B;
            text-decoration: none;
            font-weight: 800;
            font-size: 13px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(245, 158, 11, 0.35);
        }
        .btn-outline {
            padding: 9px 14px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #FFFDFC;
            text-decoration: none;
            font-weight: 700;
            font-size: 13px;
            transition: background 0.15s ease, border-color 0.15s ease;
        }
        .btn-outline:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: var(--gold-bright);
        }

        .alert-success {
            background: #ECFDF5;
            color: #065F46;
            border: 1px solid #6EE7B7;
            padding: 12px 16px;
            border-radius: 12px;
            font-weight: 700;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 22px;
            margin-bottom: 16px;
            box-shadow: 0 6px 18px -8px rgba(43, 6, 11, 0.08);
            transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.24s ease, border-color 0.24s ease;
        }
        .card:hover {
            transform: translateY(-3px);
            border-color: #E2C5CB;
            box-shadow: 0 14px 26px -10px rgba(136, 19, 55, 0.16);
        }

        .notif {
            background: #FFF1F2;
            border-left: 4px solid var(--maroon-mid);
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 10px;
            font-size: 13px;
            color: #2B060B;
        }
        .notif:last-child { margin-bottom: 0; }

        .badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
            font-family: 'JetBrains Mono', monospace;
        }
        .badge-pending { background: #FEF3C7; color: #92400E; }
        .badge-preparing { background: #E0F2FE; color: #075985; }
        .badge-ready { background: #D1FAE5; color: #065F46; }

        .meta-line {
            font-size: 12px;
            color: var(--muted);
            margin-top: 4px;
        }
        .order-items {
            margin: 12px 0 12px 20px;
            font-size: 13px;
            color: #2B060B;
        }
        .order-items li { margin-bottom: 4px; }
        .order-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 10px;
            border-top: 1px dashed var(--border);
            font-size: 14px;
            font-weight: 800;
            color: var(--maroon-mid);
        }
        .mono { font-family: 'JetBrains Mono', monospace; }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="top">
            <div>
                <h1>Order History &amp; Notifications</h1>
                <p>Live status updates from Kantin Pojok, Kantin Bu Lilik, Kantin Family, and Kantin Pakde.</p>
            </div>
            <div class="top-actions">
                <a href="{{ route('owner.login') }}" class="btn-outline">🏪 Owner Login</a>
                <a href="{{ route('home') }}" class="btn">+ Order More Meals</a>
            </div>
        </div>

        @if (session('status'))
            <div class="alert-success">✓ {{ session('status') }}</div>
        @endif

        <div class="card">
            <h2 style="font-size: 16px; font-weight: 800; color: var(--maroon-dark); margin-bottom: 12px;">
                🔔 Live Canteen Notifications
            </h2>
            @forelse ($notifications as $notif)
                <div class="notif">
                    <strong class="mono">[{{ $notif['code'] }} • {{ $notif['canteen'] }}]</strong>
                    {{ $notif['message'] }}
                </div>
            @empty
                <p style="font-size: 13px; color: var(--muted);">
                    No notifications yet. Add meals to your cart and place a pre-order to receive live updates.
                </p>
            @endforelse
        </div>

        <h2 style="font-size: 18px; font-weight: 800; color: var(--maroon-dark); margin: 20px 0 12px;">
            Your Pre-Orders
        </h2>

        @forelse ($orders as $order)
            @php
                $badgeClass = match ($order->status) {
                    'Preparing' => 'badge-preparing',
                    'Ready' => 'badge-ready',
                    default => 'badge-pending',
                };
            @endphp
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 10px;">
                    <div>
                        <strong class="mono" style="color: var(--maroon-dark);">{{ $order->order_code }}</strong>
                        — <strong style="font-size: 16px; color: var(--maroon-mid);">{{ $order->canteen->name }}</strong>
                        <div class="meta-line">
                            Ordered Under: <strong>{{ $order->student_name }}</strong>
                            @if ($order->student_id_number)
                                ({{ $order->student_id_number }})
                            @endif
                            • Mode: <strong>{{ strtoupper(str_replace('_', ' ', $order->order_type)) }}</strong>
                            • Time: <strong>{{ $order->pickup_time }}</strong>
                            • Payment: <strong>{{ strtoupper(str_replace('_', ' ', $order->payment_method)) }}</strong>
                        </div>
                        @if ($order->delivery_location)
                            <div class="meta-line" style="color: var(--maroon-dark);">
                                📍 Location / From–To: <strong>{{ $order->delivery_location }}</strong>
                            </div>
                        @endif
                    </div>
                    <span class="badge {{ $badgeClass }}">Status: {{ $order->status }}</span>
                </div>

                <ul class="order-items">
                    @foreach ($order->items as $item)
                        <li>
                            {{ $item->menu_name }} <span class="mono">(x{{ $item->qty }})</span>
                            — <span class="mono">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>

                @if ($order->notes)
                    <div style="font-size: 12px; color: var(--crimson); font-weight: 600; margin-bottom: 10px;">
                        Note: {{ $order->notes }}
                    </div>
                @endif

                <div class="order-footer">
                    <span>Total Payment</span>
                    <span class="mono">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
            </div>
        @empty
            <div class="card">
                <p style="font-size: 14px; color: var(--muted);">
                    You have no pre-orders yet. Go back to the menu to start an order.
                </p>
            </div>
        @endforelse
    </div>
</body>
</html>