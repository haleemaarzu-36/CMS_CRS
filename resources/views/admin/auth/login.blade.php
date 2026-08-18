<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login - Arzu Clinic CRM</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        .login-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 40px;
            max-width: 420px;
            width: 100%;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            text-align: center;
        }
        .form-label { display: block; text-align: left; font-weight: 700; font-size: 0.85rem; color: #334155; margin-bottom: 6px; }
        .form-control { width: 100%; box-sizing: border-box; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; outline: none; }
        .form-control:focus { border-color: #0f766e; }
        .btn-submit { width: 100%; padding: 13px; background: #0f766e; color: #fff; border: none; border-radius: 8px; font-weight: 700; font-size: 1rem; cursor: pointer; margin-top: 10px; }
        .btn-submit:hover { background: #115e59; }
    </style>
</head>
<body>
    <div class="login-card">
        <div style="width: 54px; height: 54px; border-radius: 50%; background: #f0fdfa; color: #0f766e; display: flex; align-items: center; justify-content: center; font-size: 1.6rem; margin: 0 auto 16px;">
            <i class="fa-solid fa-hospital-user"></i>
        </div>
        <h2 style="font-weight: 800; color: #0f172a; margin-bottom: 6px;">CRM Admin Access</h2>
        <p style="font-size: 0.85rem; color: #64748b; margin-bottom: 25px;">Clinic Management & Operations Portal</p>

        @if($errors->any())
            <div style="background: #fef2f2; color: #991b1b; padding: 10px; border-radius: 8px; font-size: 0.85rem; margin-bottom: 20px; text-align: left;">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST">
            @csrf
            <div style="margin-bottom: 16px;">
                <label class="form-label">Admin Email</label>
                <input type="email" name="email" class="form-control" required value="{{ old('email', 'admin@arzuclinic.com') }}">
            </div>
            <div style="margin-bottom: 20px;">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required value="admin123456">
            </div>
            <button type="submit" class="btn-submit">
                <i class="fa-solid fa-lock"></i> Login to Admin Panel
            </button>
        </form>
    </div>
</body>
</html>
