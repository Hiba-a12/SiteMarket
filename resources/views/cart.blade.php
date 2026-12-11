<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sepetim - SiteMarket</title>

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

        .cart {
            padding: 50px 8%;
        }

        .cart h1 {
            margin-bottom: 30px;
        }

        .cart-item {
            background: white;
            padding: 20px;
            border-radius: 14px;
            margin-bottom: 15px;
            border: 1px solid #eeeeee;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .cart-item h3 {
            margin-bottom: 8px;
        }

        .price {
            color: #16a34a;
            font-weight: bold;
            margin-top: 8px;
        }

        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 12px;
        }

        .quantity-btn {
            width: 36px;
            height: 36px;
            border: none;
            border-radius: 8px;
            background: #16a34a;
            color: white;
            font-size: 20px;
            cursor: pointer;
        }

        .quantity-number {
            min-width: 25px;
            text-align: center;
            font-weight: bold;
        }

        .remove-btn {
            background: #dc2626;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .empty {
            background: white;
            padding: 25px;
            border-radius: 14px;
        }

        .total {
            margin-top: 30px;
            font-size: 22px;
            font-weight: bold;
        }

        @media (max-width: 600px) {
            .cart-item {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="logo">SiteMarket</div>

    <a href="/store" class="back">
        ← Mağazaya Dön
    </a>
</header>

<section class="cart">

    <h1>Sepetim</h1>

    @php
        $total = 0;
    @endphp

    @forelse ($cart as $id => $item)

        @php
            $subtotal = $item['price'] * $item['quantity'];
            $total += $subtotal;
        @endphp

        <div class="cart-item">

            <div>
                <h3>{{ $item['name'] }}</h3>

                <div class="quantity-controls">

                    <form action="{{ route('cart.decrease', $id) }}" method="POST">
                        @csrf

                        <button type="submit" class="quantity-btn">
                            -
                        </button>
                    </form>

                    <span class="quantity-number">
                        {{ $item['quantity'] }}
                    </span>

                    <form action="{{ route('cart.increase', $id) }}" method="POST">
                        @csrf

                        <button type="submit" class="quantity-btn">
                            +
                        </button>
                    </form>

                </div>

                <div class="price">
                    ₺{{ number_format($subtotal, 2) }}
                </div>
            </div>

            <form action="{{ route('cart.remove', $id) }}" method="POST">
                @csrf

                <button type="submit" class="remove-btn">
                    Sil
                </button>
            </form>

        </div>

    @empty

        <div class="empty">
            Sepetiniz şu anda boş.
        </div>

    @endforelse

    @if(count($cart) > 0)

        <div class="total">
            Toplam: ₺{{ number_format($total, 2) }}
        </div>

    @endif

</section>
@if(!empty($cart))
    <div style="margin-top:30px;">
        <a href="{{ route('checkout') }}"
           style="
               display:block;
               text-align:center;
               background:#16a34a;
               color:white;
               padding:15px;
               border-radius:12px;
               text-decoration:none;
               font-weight:bold;
               font-size:17px;
           ">
            Siparişi Tamamla
        </a>
    </div>
@endif
</body>
</html>