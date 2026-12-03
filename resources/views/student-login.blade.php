<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login — CampusBites</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #FCF9F8; color: #1C0D10; display: grid; place-items: center; min-height: 100vh; padding: 20px; }
        .card { background: #fff; border: 1px solid #EADADD; border-top: 4px solid #881337; border-radius: 18px; padding: 32px; width: 100%; max-width: 430px; box-shadow: 0 18px 35px -15px rgba(88,12,24,0.2); }
        h1 { font-size: 22px; font-weight: 800; color: #2B060B; margin-bottom: 6px; }
        p { font-size: 13px; color: #6B5357; margin-bottom: 20px; }
        label { display: block; font-size: 13px; font-weight: 700; margin-bottom: 6px; color: #2B060B; }
        input { width: 100%; padding: 11px 13px; border: 1.5px solid #EADADD; border-radius: 10px; font-size: 14px; margin-bottom: 14px; }
        .btn { width: 100%; padding: 12px; border: none; border-radius: 11px; background: linear-gradient(135deg, #580C18, #881337); color: #fff; font-weight: 700; font-size: 14px; cursor: pointer; }
        .back { display: block; text-align: center; margin-top: 14px; font-size: 13px; color: #881337; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
    <div class="card">
        <h1>🎓 Student Login</h1>
        <p>Sign in as a student to pre-order meals, set pickup time, and view order notifications.</p>
        <form action="{{ route('student.login.submit') }}" method="POST">
            @csrf
            <label>Student Name</label>
            <input type="text" name="student_name" placeholder="e.g. Marsha Alya" required>

            <label>Student ID / NIM (Optional)</label>
            <input type="text" name="student_id_number" placeholder="e.g. 6625600024">

            <button type="submit" class="btn">Continue as Student →</button>
        </form>
        <a href="{{ route('home') }}" class="back">← Back to Canteen Home</a>
    </div>
</body>
</html>