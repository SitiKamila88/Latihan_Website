<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Beranda | QUARTZ STORE</title>

<!-- BOOTSTRAP -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- GOOGLE FONT -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Playfair Display', serif;
        background: linear-gradient(135deg, #D8CFFC, #C6D4FF);
        color: #3A3551;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    /* === NAVBAR GLASS EFFECT === */
    .navbar-glass {
        background: rgba(255,255,255,0.35);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(255,255,255,0.4);
        position: sticky;
        top: 0;
        z-index: 100;
    }

    .navbar-brand {
        font-size: 28px;
        font-weight: 700;
        letter-spacing: 2px;
        color: #3A3551 !important;
    }

    .btn-login {
        border: 2px solid #3A3551;
        color: #3A3551;
        padding: 6px 18px;
        transition: 0.3s;
        font-weight: 600;
        border-radius: 10px;
    }
    .btn-login:hover {
        background: #3A3551;
        color: white;
    }

    .hero {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding-top: 40px;
    }

    h1 {
        font-size: 48px;
        font-weight: 700;
    }

    .lead {
        font-size: 19px;
        opacity: 0.8;
        margin-bottom: 25px;
    }

    .crystal-img {
        width: 240px;
        border-radius: 14px;
        box-shadow: 0 8px 16px rgba(0,0,0,0.15);
        transition: 0.3s;
    }
    .crystal-img:hover {
        transform: scale(1.05);
    }
</style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-light navbar-glass py-3">
  <div class="container">
    <a class="navbar-brand" href="{{ route('beranda') }}">QUARTZ STORE</a>
    <div class="d-flex">
      <a href="{{ route('login') }}" class="btn btn-login">Login</a>
    </div>
  </div>
</nav>

<div class="hero">
  <h1>Selamat Datang di Quartz Store</h1>
  <p class="lead">Silakan login terlebih dahulu untuk melihat koleksi quartz elegan kami.</p>
  
  <img src="/images/lapiz lazuli quartz.jpg" alt="Lapiz Lazuli" class="crystal-img">
</div>

</body>
</html>
