<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>QUARTZ STORE | Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Soft quartz palette + glassy navbar (consistent with beranda/login) */
        body {
            font-family: 'Playfair Display', serif;
            background: linear-gradient(135deg, #D8CFFC, #C6D4FF);
            color: #3A3551;
            min-height: 100vh;
        }

        .navbar-glass {
            background: rgba(255,255,255,0.35);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255,255,255,0.4);
        }

        .navbar-brand {
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: #3A3551 !important;
        }

        .btn-logout {
            border-radius: 10px;
            border: 2px solid #3A3551;
            color: #3A3551;
            padding: 6px 16px;
            background: transparent;
        }
        .btn-logout:hover {
            background: #3A3551;
            color: #fff;
        }

        .title-section {
            font-weight: 700;
            color: #3A3551;
            margin-top: 30px;
            margin-bottom: 20px;
            text-align: center;
        }

        .card-prod {
            border: none;
            border-radius: 14px;
            overflow: hidden;
            transition: transform .28s ease, box-shadow .28s ease;
            background: rgba(255,255,255,0.85);
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        }
        .card-prod:hover {
            transform: translateY(-8px);
            box-shadow: 0 16px 30px rgba(0,0,0,0.12);
        }

        .card-prod img {
            height: 200px;
            object-fit: cover;
            width: 100%;
            display: block;
        }

        .card-body {
            text-align: center;
            padding: 18px;
        }

        .card-title {
            font-size: 18px;
            font-weight: 700;
            color: #2e2540;
            margin-bottom: 6px;
        }

        .card-price {
            color: #6b5f7a;
            margin-bottom: 12px;
            font-weight: 600;
        }

        .btn-beli {
            border-radius: 999px;
            padding: 8px 26px;
            background: #3A3551;
            color: #fff;
            border: none;
            transition: background .2s ease;
        }
        .btn-beli:hover {
            background: #5A4F74;
            color: #fff;
        }
    </style>
</head>
<body>

<!-- Navbar (glass) -->
<nav class="navbar navbar-expand-lg navbar-light navbar-glass py-3">
    <div class="container">
        <a class="navbar-brand" href="{{ route('beranda') }}">QUARTZ STORE</a>
        <div class="d-flex">
            <a href="{{ route('logout') }}" class="btn btn-logout">Logout</a>
        </div>
    </div>
</nav>

<!-- Konten -->
<div class="container">
    <h3 class="title-section">✨ Daftar Produk Quartz ✨</h3>

    <div class="row justify-content-center">
        @foreach($produk as $item)
        <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
            <div class="card-prod">
                <img src="{{ asset($item['foto']) }}" alt="{{ $item['nama'] }}">
                <div class="card-body">
                    <div class="card-title">{{ $item['nama'] }}</div>

                    <!-- FIX: tampilkan harga langsung (karena di routes/web.php harga sudah string 'Rp ...') -->
                    <div class="card-price">{{ $item['harga'] }}</div>

                    <a href="{{ route('produk.detail', $item['id']) }}" class="btn btn-beli">Lihat</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

</body>
</html>
