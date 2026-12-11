<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ürün Yönetimi - SiteMarket</title>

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
            padding: 18px 6%;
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
            color: #374151;
        }

        .container {
            padding: 40px 6%;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .top h1 {
            font-size: 32px;
        }

        .add-btn {
            background: #16a34a;
            color: white;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 10px;
            font-weight: bold;
        }

        .products {
            display: grid;
            gap: 15px;
        }

        .product {
            background: white;
            border: 1px solid #eeeeee;
            border-radius: 14px;
            padding: 20px;
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 20px;
            align-items: center;
        }

        .product h3 {
            margin-bottom: 8px;
        }

        .meta {
            color: #6b7280;
            line-height: 1.7;
        }

        .price {
            color: #16a34a;
            font-weight: bold;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .edit-btn,
        .delete-btn {
            border: none;
            padding: 10px 14px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
        }

        .edit-btn {
            background: #fef3c7;
            color: #92400e;
        }

        .delete-btn {
            background: #fee2e2;
            color: #b91c1c;
        }

        .inactive {
            color: #dc2626;
        }

        @media (max-width: 700px) {
            .top {
                align-items: flex-start;
                flex-direction: column;
            }

            .product {
    background: white;
    border: 1px solid #eeeeee;
    border-radius: 14px;
    padding: 20px;
    display: grid;
    grid-template-columns: 90px 1fr auto;
    gap: 20px;
    align-items: center;
} 
    .product-image {
    width: 90px;
    height: 90px;
    object-fit: cover;
    border-radius: 12px;
    background: #f3f4f6;
}

            .actions {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="logo">SiteMarket</div>

    <a href="/store-dashboard" class="back">
        ← Mağaza Paneli
    </a>
</header>

<section class="container">

    <div class="top">

        <div>
            <h1>Ürün Yönetimi</h1>
            <p>{{ $store->name }}</p>
        </div>

        <a href="{{ route('store.products.create') }}" class="add-btn">
    + Yeni Ürün Ekle
</a>

    </div>

    <div class="products">

        @forelse($store->products as $product)

            <div class="product">

            @if($product->image)
    <img
        src="{{ asset($product->image) }}"
        alt="{{ $product->name }}"
        class="product-image"
    >
@else
    <div class="product-image"></div>
@endif

                <div>

                    <h3>{{ $product->name }}</h3>

                    <div class="meta">

                        <span class="price">
                            ₺{{ number_format($product->price, 2) }}
                        </span>

                        <br>

                        Stok: {{ $product->stock }}

                        <br>

                       @if(!$product->is_active)

    <span class="inactive">Pasif</span>

@elseif($product->stock <= 0)

    <span style="color: #d97706; font-weight: bold;">
        Stokta Yok
    </span>

@else

    <span style="color: #16a34a; font-weight: bold;">
        Aktif
    </span>

@endif

                    </div>

                </div>

                <div class="actions">

                    <a href="{{ route('store.products.edit', $product->id) }}" class="edit-btn">
    Düzenle
</a>

                   <form action="{{ route('store.products.destroy', $product->id) }}" method="POST">
    @csrf
    @method('DELETE')

    <button
        type="submit"
        class="delete-btn"
        onclick="return confirm('Bu ürünü silmek istediğinize emin misiniz?')"
    >
        Sil
    </button>
</form>

                </div>

            </div>

        @empty

            <p>Henüz ürün bulunmuyor.</p>

        @endforelse

    </div>

</section>

</body>
</html>