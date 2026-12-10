<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $product['description'] }}">
    <title>{{ $product['name'] }} | Arctic Store</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
</head>
<body class="home-page" id="top">
    @include('template.navbar')

    <main class="container py-5">
        <a class="btn btn-outline-primary rounded-pill mb-4" href="{{ url('/#product-list') }}">
            <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Kembali ke Produk
        </a>

        <article class="card product-detail-card shadow-sm">
            <div class="row g-0 align-items-center">
                <div class="col-md-6 p-3 p-md-5">
                    <img
                        class="img-fluid rounded product-detail-image"
                        src="{{ asset('images/image.jpg') }}"
                        alt="{{ $product['name'] }}">
                </div>
                <div class="col-md-6">
                    <div class="card-body p-4 p-lg-5">
                        <span class="product-category">{{ $product['category'] }}</span>
                        <h1 class="h2 fw-bold mt-2">{{ $product['name'] }}</h1>
                        <p class="text-muted mt-3">{{ $product['description'] }}</p>
                        <p class="text-muted">Stok tersedia: {{ $product['stock'] }}</p>
                        <p class="product-price fw-bold fs-3">
                            Rp{{ number_format($product['price'], 0, ',', '.') }}
                        </p>

                        <form method="post" action="{{ route('cart.update') }}">
                            @csrf
                            <input type="hidden" name="action" value="add_to_cart">
                            <input type="hidden" name="product_id" value="{{ $product['id'] }}">
                            <button class="btn btn-warning rounded-pill px-4" type="submit">
                                <i class="bi bi-cart-plus me-1" aria-hidden="true"></i>Tambah ke Keranjang
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </article>
    </main>

    @include('template.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>