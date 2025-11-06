<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Produk | Quartz Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f5f4fa;
            font-family: 'Poppins', sans-serif;
        }

        .navbar {
            background-color: #b39ddb; /* soft purple */
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: 1px;
        }

        .btn-primary {
            background-color: #9575cd;
            border: none;
        }

        .btn-primary:hover {
            background-color: #7e57c2;
        }

        .btn-outline-secondary {
            border-color: #9575cd;
        }

        .btn-outline-secondary:hover {
            background-color: #9575cd;
            color: white;
        }

        .price-tag {
            font-size: 1.4rem;
            font-weight: 600;
            color: #6a1b9a;
        }

        .product-title {
            font-weight: 700;
            color: #4a148c;
        }

        .img-box {
            background: white;
            padding: 15px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="{{ route('produk') }}">QUARTZ STORE</a>
        <div class="d-flex">
            <a href="{{ route('logout') }}" class="btn btn-outline-light">Logout</a>
        </div>
    </div>
</nav>

<!-- Konten -->
<div class="container mt-5">
    <div class="row">
        <div class="col-md-5">
            <div class="img-box shadow-sm">
                <img src="{{ asset($detail['foto']) }}" alt="{{ $detail['nama'] }}" class="img-fluid rounded">
            </div>
        </div>

        <div class="col-md-7">
            <h2 class="product-title">{{ $detail['nama'] }}</h2>

            <h4 class="price-tag">
                Rp {{ number_format((float) preg_replace('/[^0-9]/', '', $detail['harga']), 0, ',', '.') }}
            </h4>

            <p class="mt-3">{{ $detail['deskripsi'] }}</p>

            <div class="mt-4">
                <button class="btn btn-primary me-2 px-4">Konfirmasi Pembelian</button>
                <a href="{{ route('produk') }}" class="btn btn-outline-secondary px-4">Kembali ke Produk</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
