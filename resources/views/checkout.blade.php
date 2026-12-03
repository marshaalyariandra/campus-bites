<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout & Payment — CampusBites</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=JetBrains+Mono:wght@600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #FCF9F8; color: #1C0D10; padding: 28px 20px; }
        .wrap { max-width: 980px; margin: 0 auto; display: grid; grid-template-columns: 1.3fr 1fr; gap: 22px; align-items: start; }
        @media (max-width: 820px) { .wrap { grid-template-columns: 1fr; } }
        .card { background: #fff; border: 1px solid #EADADD; border-radius: 18px; padding: 24px; }
        h1, h2 { color: #2B060B; font-weight: 800; margin-bottom: 12px; }
        label { display: block; font-size: 13px; font-weight: 700; margin: 12px 0 6px; color: #2B060B; }
        input, select, textarea { width: 100%; padding: 10px 12px; border: 1.5px solid #EADADD; border-radius: 10px; font-size: 14px; font-family: inherit; }
        .pay-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-top: 6px; }
        .pay-option { border: 1.5px solid #EADADD; border-radius: 10px; padding: 10px; font-size: 12px; font-weight: 700; text-align: center; cursor: pointer; display: block; }
        .item-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #F3E8EA; font-size: 14px; }
        .btn { width: 100%; margin-top: 18px; padding: 13px; border: none; border-radius: 12px; background: linear-gradient(135deg, #580C18, #881337, #BE123C); color: #fff; font-weight: 700; font-size: 14px; cursor: pointer; }
        .back { display: inline-block; margin-bottom: 14px; color: #881337; font-weight: 700; text-decoration: none; font-size: 13px; }
    </style>
</head>
<body>
    <div style="max-width:980px; margin:0 auto;">
        <a href="{{ route('home') }}" class="back">← Back to Canteen & Menu</a>
    </div>

    <div class="wrap">
        <div class="card">
            <h1>Checkout & Payment</h1>
            <p style="font-size:13px; color:#6B5357; margin-bottom:10px;">No mandatory account needed — enter whose name this order is for, timing, and delivery/pickup location.</p>

            <form action="{{ route('checkout.place') }}" method="POST">
                @csrf
                <label>Order Under Name (Atas Nama Siapa)</label>
                <input type="text" name="student_name" value="{{ old('student_name', $student['name'] ?? '') }}" placeholder="e.g. Marsha / Group 3A" required>

                <label>Student ID / NIM (Optional)</label>
                <input type="text" name="student_id_number" value="{{ old('student_id_number', $student['nim'] ?? '') }}" placeholder="Optional NIM">

                <label>Dining / Delivery Option</label>
                <select name="order_type" id="orderTypeSelect" onchange="toggleLocationField()">
                    <option value="dine_in" {{ $orderType === 'dine_in' ? 'selected' : '' }}>🍽️ Dine In (Eat at Canteen)</option>
                    <option value="take_away" {{ $orderType === 'take_away' ? 'selected' : '' }}>🛍️ Take Away (Pick Up at Stall)</option>
                    <option value="delivery" {{ $orderType === 'delivery' ? 'selected' : '' }}>🛵 Delivery (Deliver to Campus Location)</option>
                </select>

                <label>Estimated Time (Around What Time?)</label>
                <input type="text" name="pickup_time" value="{{ old('pickup_time', 'Around 12:15') }}" placeholder="e.g. Around 12:15 / Next Break" required>

                <div id="locationField">
                    <label>Where From / Delivery Location (Dari Mana / Mau Diantar ke Mana)</label>
                    <input type="text" name="delivery_location" value="{{ old('delivery_location') }}" placeholder="e.g. From Lab 2 / Deliver to Engineering Building Room 204">
                </div>

                <label>Payment Method</label>
                <div class="pay-grid">
                    <label class="pay-option">
                        <input type="radio" name="payment_method" value="qris" checked> 📱 QRIS Scan
                    </label>
                    <label class="pay-option">
                        <input type="radio" name="payment_method" value="e_wallet"> 💳 E-Wallet
                    </label>
                    <label class="pay-option">
                        <input type="radio" name="payment_method" value="cash_counter"> 💵 Cash at Stall
                    </label>
                </div>

                <label>Notes for Canteen (Optional)</label>
                <textarea name="notes" rows="2" placeholder="e.g. Extra chili sambal, less ice..."></textarea>

                <button type="submit" class="btn">Confirm & Place Pre-Order →</button>
            </form>
        </div>

        <div class="card">
            <h2>Order Summary</h2>
            @foreach ($cart as $item)
                <div class="item-row">
                    <div>
                        <div style="font-weight:700;">{{ $item['name'] }} (x{{ $item['qty'] }})</div>
                        <div style="font-size:12px; color:#881337; font-weight:600;">{{ $item['canteen_name'] }}</div>
                    </div>
                    <div style="font-family:'JetBrains Mono', monospace; font-weight:700;">
                        Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}
                    </div>
                </div>
            @endforeach

            <div style="display:flex; justify-content:space-between; margin-top:16px; font-size:17px; font-weight:800;">
                <span>Total Payment</span>
                <span style="font-family:'JetBrains Mono', monospace; color:#881337;">
                    Rp {{ number_format($totalAmount, 0, ',', '.') }}
                </span>
            </div>
        </div>
    </div>

    <script>
        function toggleLocationField() {
            const type = document.getElementById('orderTypeSelect').value;
            const loc = document.getElementById('locationField');
            loc.style.display = (type === 'delivery' || type === 'take_away' || type === 'dine_in') ? 'block' : 'none';
        }
        toggleLocationField();
    </script>
</body>
</html>