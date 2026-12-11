<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $store->name }} - SiteMarket</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f7f8f6;
            color: #1f2937;
        }

        header {
            background: white;
            padding: 18px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eeeeee;
        }

        .logo {
            font-size: 26px;
            font-weight: bold;
            color: #16a34a;
        }

        .back {
            text-decoration: none;
            color: #333;
        }

        .store-header {
            padding: 50px 8%;
            background: white;
        }

        .store-header h1 {
            font-size: 38px;
            margin-bottom: 12px;
        }

        .store-header p {
            color: #6b7280;
            line-height: 1.7;
        }

        .products {
            padding: 50px 8%;
        }

        .products h2 {
            margin-bottom: 25px;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .product-card {
            background: white;
            padding: 20px;
            border-radius: 16px;
            border: 1px solid #eeeeee;
        }

        .product-card h3 {
            margin-bottom: 10px;
        }

        .product-card p {
            color: #6b7280;
            margin-bottom: 10px;
            line-height: 1.6;
        }

        .price {
            color: #16a34a;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .stock {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 15px;
        }

        .btn {
            display: inline-block;
            background: #16a34a;
            color: white;
            padding: 10px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #15803d;
        }

        .empty {
            color: #6b7280;
            background: white;
            padding: 20px;
            border-radius: 12px;
        }

        @media (max-width: 768px) {
            .product-grid {
                grid-template-columns: 1fr;
            }

            .store-header h1 {
                font-size: 30px;
            }
        }
        .product-image {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-radius: 12px;
    margin-bottom: 15px;
    background: #f3f4f6;
}
    </style>
</head>

<body>

<header>
    <div class="logo">SiteMarket</div>

    <a href="/" class="back">
        ← Ana Sayfa
    </a>
</header>


<section class="store-header">

    <h1>{{ $store->name }}</h1>

    <p>
        {{ $store->delivery_time }} dk teslimat
        • Minimum sipariş ₺{{ number_format($store->minimum_order, 0) }}
        • {{ $store->is_open ? 'Açık' : 'Kapalı' }}
    </p>

</section>


<section class="products">

    <h2>Ürünler</h2>

    <div class="product-grid">

        @forelse ($store->products as $product)

            <div class="product-card">
                @if($product->image)

    <img
        src="{{ asset($product->image) }}"
        alt="{{ $product->name }}"
        class="product-image"
    >

@endif

                <h3>{{ $product->name }}</h3>

                <p>
                    {{ $product->description }}
                </p>

                <div class="price">
                    ₺{{ number_format($product->price, 2) }}
                </div>

                <div class="stock">
                    Stok: {{ $product->stock }}
                </div>

                @if(!$product->is_active)

    <button class="btn" disabled style="background:#9ca3af; cursor:not-allowed;">
        Satışta Değil
    </button>

@elseif($product->stock <= 0)

    <button class="btn" disabled style="background:#d97706; cursor:not-allowed;">
        Stokta Yok
    </button>

@else

    <form action="{{ route('cart.add', $product->id) }}" method="POST">
        @csrf

        <button type="submit" class="btn">
            Sepete Ekle
        </button>
    </form>

@endif

            </div>

        @empty

            <div class="empty">
                Henüz ürün bulunmuyor.
            </div>

        @endforelse

    </div>

</section>

</body>
</html>