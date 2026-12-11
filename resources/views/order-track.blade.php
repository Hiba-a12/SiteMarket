<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sipariş Takibi - SiteMarket</title>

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

        .tracking-page {
            max-width: 750px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            border: 1px solid #eeeeee;
        }

        h1 {
            margin-bottom: 8px;
        }

        .order-number {
            color: #6b7280;
            margin-bottom: 30px;
        }

        .timeline {
            margin-top: 30px;
        }

        .step {
            display: flex;
            gap: 16px;
            position: relative;
            padding-bottom: 30px;
        }

        .step:not(:last-child)::after {
            content: "";
            position: absolute;
            left: 17px;
            top: 35px;
            width: 3px;
            height: calc(100% - 10px);
            background: #e5e7eb;
        }

        .step.completed:not(:last-child)::after {
            background: #16a34a;
        }

        .circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #e5e7eb;
            color: #6b7280;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            flex-shrink: 0;
            z-index: 2;
        }

        .completed .circle {
            background: #16a34a;
            color: white;
        }

        .current .circle {
            background: #16a34a;
            color: white;
            box-shadow: 0 0 0 6px #dcfce7;
        }

        .step-content h3 {
            margin-bottom: 5px;
        }

        .step-content p {
            color: #6b7280;
            font-size: 14px;
        }

        .order-info {
            margin-top: 30px;
            border-top: 1px solid #eeeeee;
            padding-top: 20px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
        }

        .total {
            color: #16a34a;
            font-weight: bold;
        }

        .back {
            display: inline-block;
            margin-top: 25px;
            background: #16a34a;
            color: white;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 10px;
        }
    </style>
</head>

<body>

<header>
    <div class="logo">SiteMarket</div>
</header>

<section class="tracking-page">

    <div class="card">

        <h1>Sipariş Takibi</h1>

        <div class="order-number">
            Sipariş No: #{{ $order->id }}
        </div>

        @php
            $steps = [
                'pending',
                'accepted',
                'preparing',
                'out_for_delivery',
                'delivered'
            ];

            $currentIndex = array_search($order->status, $steps);

            if ($currentIndex === false) {
                $currentIndex = 0;
            }
        @endphp

        <div class="timeline">

            @php
                $labels = [
                    'pending' => ['Sipariş Alındı', 'Siparişiniz sisteme ulaştı.'],
                    'accepted' => ['Onaylandı', 'Mağaza siparişinizi onayladı.'],
                    'preparing' => ['Hazırlanıyor', 'Ürünleriniz hazırlanıyor.'],
                    'out_for_delivery' => ['Yolda', 'Siparişiniz teslimat için yola çıktı.'],
                    'delivered' => ['Teslim Edildi', 'Siparişiniz teslim edildi.'],
                ];
            @endphp

            @foreach ($steps as $index => $step)

                <div class="step
                    {{ $index < $currentIndex ? 'completed' : '' }}
                    {{ $index === $currentIndex ? 'current' : '' }}
                ">

                    <div class="circle">
                        {{ $index < $currentIndex ? '✓' : $index + 1 }}
                    </div>

                    <div class="step-content">
                        <h3>{{ $labels[$step][0] }}</h3>
                        <p>{{ $labels[$step][1] }}</p>
                    </div>

                </div>

            @endforeach

        </div>

        <div class="order-info">

            <div class="info-row">
                <span>Müşteri</span>
                <strong>{{ $order->customer_name }}</strong>
            </div>

            <div class="info-row">
                <span>Site</span>
                <strong>{{ $order->residential_complex }}</strong>
            </div>

            <div class="info-row">
                <span>Blok / Daire</span>
                <strong>{{ $order->block }} / {{ $order->apartment_number }}</strong>
            </div>

            <div class="info-row">
                <span>Toplam</span>
                <span class="total">
                    ₺{{ number_format($order->total, 2) }}
                </span>
            </div>

        </div>

        <a href="/" class="back">
            Ana Sayfaya Dön
        </a>

    </div>

</section>

</body>
</html>