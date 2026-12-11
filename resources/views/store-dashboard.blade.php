<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mağaza Paneli - SiteMarket</title>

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

        .dashboard {
            padding: 40px 6%;
        }

        h1 {
            margin-bottom: 30px;
        }

        .order-card {
            background: white;
            border-radius: 16px;
            padding: 22px;
            margin-bottom: 20px;
            border: 1px solid #eeeeee;
        }

        .order-top {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 18px;
        }

        .order-number {
            font-size: 20px;
            font-weight: bold;
        }

        .status {
            background: #fef3c7;
            color: #92400e;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
        }

        .order-info {
            line-height: 1.8;
            color: #4b5563;
            margin-bottom: 18px;
        }

        .items {
            background: #f9fafb;
            padding: 15px;
            border-radius: 10px;
        }

        .item {
            display: flex;
            justify-content: space-between;
            padding: 7px 0;
        }

        .total {
            margin-top: 18px;
            font-size: 18px;
            font-weight: bold;
            color: #16a34a;
        }

        .empty {
            background: white;
            padding: 25px;
            border-radius: 14px;
        }
    </style>
</head>

<body>

<header>
    <div class="logo">SiteMarket</div>
    <div>Mağaza Paneli</div>
</header>

<section class="dashboard">

    <h1>Siparişler</h1>

    @forelse ($orders as $order)

        <div class="order-card">


            <div class="order-top">
<div class="status">
    {{
        match($order->status) {
            'pending' => 'Beklemede',
            'accepted' => 'Onaylandı',
            'preparing' => 'Hazırlanıyor',
            'out_for_delivery' => 'Yolda',
            'delivered' => 'Teslim Edildi',
            'cancelled' => 'İptal Edildi',
            default => $order->status,
        }
    }}
</div>
<form action="{{ route('store.orders.status', $order->id) }}" method="POST" style="margin-top: 15px;">
    @csrf

    <select name="status" style="padding: 10px; border-radius: 8px; border: 1px solid #ddd;">
        <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>
            Beklemede
        </option>

        <option value="accepted" {{ $order->status === 'accepted' ? 'selected' : '' }}>
            Onaylandı
        </option>

        <option value="preparing" {{ $order->status === 'preparing' ? 'selected' : '' }}>
            Hazırlanıyor
        </option>

        <option value="out_for_delivery" {{ $order->status === 'out_for_delivery' ? 'selected' : '' }}>
            Yolda
        </option>

        <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>
            Teslim Edildi
        </option>

        <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>
            İptal Edildi
        </option>
    </select>

    <button type="submit" style="
        padding: 10px 16px;
        background: #16a34a;
        color: white;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        margin-left: 8px;
    ">
        Güncelle
    </button>
</form>
                <div class="order-number">
                    Sipariş #{{ $order->id }}
                </div>

                <div class="status">
                   {{
    match($order->status) {
        'pending' => 'Beklemede',
        'accepted' => 'Onaylandı',
        'preparing' => 'Hazırlanıyor',
        'out_for_delivery' => 'Yolda',
        'delivered' => 'Teslim Edildi',
        'cancelled' => 'İptal Edildi',
        default => $order->status,
    }
}}
                </div>

            </div>

            <div class="order-info">

                <strong>Müşteri:</strong>
                {{ $order->customer_name }}

                <br>

                <strong>Telefon:</strong>
                {{ $order->phone }}

                <br>

                <strong>Adres:</strong>
                {{ $order->residential_complex }}
                -
                Blok {{ $order->block }}
                -
                Daire {{ $order->apartment_number }}

            </div>

            <div class="items">

                @foreach ($order->items as $item)

                    <div class="item">

                        <span>
                            {{ $item->product_name }}
                            × {{ $item->quantity }}
                        </span>

                        <span>
                            ₺{{ number_format($item->subtotal, 2) }}
                        </span>

                    </div>

                @endforeach

            </div>

            <div class="total">
                Toplam: ₺{{ number_format($order->total, 2) }}
            </div>

        </div>

    @empty

        <div class="empty">
            Henüz sipariş bulunmuyor.
        </div>

    @endforelse

</section>

</body>
</html>