<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login | Quartz Store</title>

<!-- BOOTSTRAP -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- GOOGLE FONT -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Playfair Display', serif;
        background: linear-gradient(135deg, #D8CFFC, #C6D4FF);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 0;
        margin: 0;
    }

    /* === LOGIN CARD GLASS === */
    .login-card {
        background: rgba(255,255,255,0.35);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255,255,255,0.4);
        border-radius: 18px;
        padding: 30px 35px;
        width: 380px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.15);
        animation: fadeIn .7s ease-in-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .login-title {
        text-align: center;
        font-size: 32px;
        font-weight: 700;
        color: #3A3551;
        margin-bottom: 15px;
    }

    .form-label {
        font-weight: 600;
        color: #3A3551;
    }

    .btn-login {
        background: #3A3551;
        color: white;
        font-weight: 600;
        border-radius: 10px;
        transition: 0.3s;
        padding: 8px;
    }
    .btn-login:hover {
        background: #5A4F74;
    }

    .info-box {
        text-align: center;
        font-size: 13px;
        opacity: 0.75;
        margin-top: 12px;
        color: #3A3551;
    }
</style>
</head>

<body>

<div class="login-card">

    <h2 class="login-title">Login</h2>

    @if(session('error'))
    <div class="alert alert-danger p-2 text-center">{{ session('error') }}</div>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
        </div>

        <button type="submit" class="btn btn-login w-100">Masuk</button>
    </form>

    <div class="info-box">
        Gunakan <b>admin</b> / <b>12345</b> untuk masuk
    </div>
</div>

</body>
</html>
