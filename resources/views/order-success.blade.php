<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sipariş Alındı - SiteMarket</title>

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
            border-bottom: 1px solid #eeeeee;
        }

        .logo {
            font-size: 26px;
            font-weight: bold;
            color: #16a34a;
        }

        .success-page {
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .success-card {
            width: 100%;
            max-width: 650px;
            background: white;
            padding: 40px;
            border-radius: 22px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.06);
        }

        .success-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            border-radius: 50%;
            background: #dcfce7;
            color: #16a34a;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            font-weight: bold;
        }

        .title-area {
            text-align: center;
        }

        h1 {
            margin-bottom: 10px;
        }

        .subtitle {
            color: #6b7280;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .order-number {
            background: #f0fdf4;
            color: #15803d;
            padding: 15px;
            border-radius: 12px;
            font-size: 20px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 30px;
        }

        .info {
            border-top: 1px solid #eeeeee;
            padding-top: 15px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 13px 0;
            border-bottom: 1px solid #f3f4f6;
        }

        .label {
            color: #6b7280;
        }

        .status {
            color: #d97706;
            font-weight: bold;
        }

        .total {
            color: #16a34a;
            font-size: 18px;
            font-weight: bold;
        }

        .buttons {
            display: flex;
            gap: 16px;
            margin-top: 30px;
        }

        .btn {
            flex: 1;
            display: block;
            text-align: center;
            text-decoration: none;
            padding: 14px 18px;
            border-radius: 10px;
            font-weight: bold;
        }

        .btn-primary {
            background: #16a34a;
            color: white;
        }

        .btn-primary:hover {
            background: #15803d;
        }

        .btn-secondary {
            background: #f3f4f6;
            color: #1f2937;
        }

        .home-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #6b7280;
            text-decoration: none;
            font-size: 14px;
        }

        @media (max-width: 600px) {
            .success-card {
                padding: 25px 20px;
            }

            .buttons {
                flex-direction: column;
            }

            .info-row {
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="logo">SiteMarket</div>
</header>

@php
    $statusLabel = match($order->status) {
        'pending' => 'Beklemede',
        'accepted' => 'Onaylandı',
        'preparing' => 'Hazırlanıyor',
        'out_for_delivery' => 'Yolda',
        'delivered' => 'Teslim Edildi',
        'cancelled' => 'İptal Edildi',
        default => $order->status,
    };
@endphp

<section class="success-page">

    <div class="success-card">

        <div class="success-icon">
            ✓
        </div>

        <div class="title-area">

            <h1>Siparişiniz Alındı!</h1>

            <p class="subtitle">
                Siparişiniz başarıyla oluşturuldu.
                Mağaza siparişinizi kısa süre içinde inceleyecek.
            </p>

        </div>

        <div class="order-number">
            Sipariş No: #{{ $order->id }}
        </div>

        <div class="info">

            <div class="info-row">
                <span class="label">Müşteri</span>
                <strong>{{ $order->customer_name }}</strong>
            </div>

            <div class="info-row">
                <span class="label">Telefon</span>
                <strong>{{ $order->phone }}</strong>
            </div>

            <div class="info-row">
                <span class="label">Site</span>
                <strong>{{ $order->residential_complex }}</strong>
            </div>

            <div class="info-row">
                <span class="label">Blok / Daire</span>

                <strong>
                    {{ $order->block }} / {{ $order->apartment_number }}
                </strong>
            </div>

            @if($order->floor)

                <div class="info-row">
                    <span class="label">Kat</span>
                    <strong>{{ $order->floor }}</strong>
                </div>

            @endif

            <div class="info-row">
                <span class="label">Sipariş Durumu</span>
                <span class="status">
                    {{ $statusLabel }}
                </span>
            </div>

            <div class="info-row">
                <span class="label">Toplam</span>

                <span class="total">
                    ₺{{ number_format($order->total, 2) }}
                </span>
            </div>

        </div>

        <div class="buttons">

            <a
                href="{{ route('order.track', $order->id) }}"
                class="btn btn-primary"
            >
                Siparişi Takip Et
            </a>

            <a
                href="{{ route('home') }}"
                class="btn btn-secondary"
            >
                Alışverişe Devam Et
            </a>

        </div>

        <a href="/" class="home-link">
            Ana Sayfaya Dön
        </a>

    </div>

</section>

</body>
</html>
