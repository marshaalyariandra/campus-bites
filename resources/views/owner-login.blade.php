<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Canteen Owner Login — CampusBites</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@600;700&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            padding: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            background:
                radial-gradient(circle at 15% 15%, rgba(190, 18, 60, 0.32), transparent 42%),
                radial-gradient(circle at 85% 85%, rgba(251, 191, 36, 0.18), transparent 42%),
                linear-gradient(135deg, #2B060B 0%, #580C18 100%);
            color: #1C0D10;
        }

        .card {
            width: 100%;
            max-width: 440px;
            background: #FFFDFC;
            color: #1C0D10;
            border: 1px solid rgba(251, 191, 36, 0.4);
            border-top: 5px solid #D97706;
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 28px 55px -15px rgba(0, 0, 0, 0.55);
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .card:hover {
            transform: translateY(-4px);
        }

        .tag {
            display: inline-block;
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            font-weight: 700;
            color: #881337;
            background: #FFE4E6;
            padding: 4px 10px;
            border-radius: 7px;
            margin-bottom: 10px;
        }

        h1 {
            font-size: 23px;
            font-weight: 800;
            color: #2B060B;
            margin-bottom: 6px;
        }

        p {
            font-size: 13px;
            color: #6B5357;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .alert-err {
            background: #FEE2E2;
            color: #991B1B;
            border: 1px solid #FCA5A5;
            padding: 10px 13px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 14px;
        }

        .alert-ok {
            background: #ECFDF5;
            color: #065F46;
            border: 1px solid #6EE7B7;
            padding: 10px 13px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 14px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 6px;
            color: #2B060B;
        }

        select,
        input {
            width: 100%;
            padding: 11px 13px;
            border: 1.5px solid #EADADD;
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
            background: #FFFFFF;
            color: #1C0D10;
            margin-bottom: 14px;
        }

        select:focus,
        input:focus {
            outline: none;
            border-color: #881337;
        }

        .btn {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #580C18 0%, #881337 60%, #BE123C 100%);
            color: #FFFDFC;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            box-shadow: 0 10px 22px -6px rgba(136, 19, 55, 0.45);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 26px -6px rgba(190, 18, 60, 0.55);
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 16px;
            font-size: 13px;
            color: #881337;
            text-decoration: none;
            font-weight: 700;
        }

        .back:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="card">
        <span class="tag">// PRIVATE CANTEEN PORTAL</span>
        <h1>🏪 Canteen Owner Login</h1>
        <p>Sign in with your assigned canteen stall and private password to view buyer notifications, manage order status, and update menu prices.</p>

        @if (session('status'))
            <div class="alert-ok">✓ {{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-err">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('owner.login.submit') }}" method="POST">
            @csrf

            <label for="canteen_id">Select Canteen Stall</label>
            <select id="canteen_id" name="canteen_id" required>
                @foreach ($canteens as $canteen)
                    <option value="{{ $canteen->id }}" {{ old('canteen_id') == $canteen->id ? 'selected' : '' }}>
                        {{ $canteen->name }} ({{ $canteen->location }})
                    </option>
                @endforeach
            </select>

            <label for="password">Owner Password</label>
            <input id="password" type="password" name="password" placeholder="••••••••••••" required>

            <button type="submit" class="btn">Open My Canteen Dashboard →</button>
        </form>

        <a href="{{ route('home') }}" class="back">← Back to Canteen Home</a>
    </div>
</body>
</html>