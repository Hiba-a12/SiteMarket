<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SiteMarket - Nşehir</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f7f8f6;
            color: #1f2937;
        }

        /* HEADER */

        header {
            background: white;
            padding: 18px 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #eeeeee;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            font-size: 27px;
            font-weight: bold;
            color: #16a34a;
            text-decoration: none;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 26px;
        }

        nav a {
            text-decoration: none;
            color: #374151;
            font-weight: 500;
        }

        nav a:hover {
            color: #16a34a;
        }

        .cart-link {
            background: #f0fdf4;
            color: #15803d;
            padding: 10px 16px;
            border-radius: 10px;
            font-weight: bold;
        }

        /* HERO */

        .hero {
            min-height: 72vh;
            display: flex;
            align-items: center;
            gap: 55px;
            padding: 60px 8%;
        }

        .hero-content {
            flex: 1;
            max-width: 650px;
        }

        .hero-badge {
            display: inline-block;
            background: #dcfce7;
            color: #15803d;
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-size: 52px;
            line-height: 1.12;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 18px;
            color: #6b7280;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .hero-buttons {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            text-decoration: none;
            padding: 14px 24px;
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
            background: white;
            color: #1f2937;
            border: 1px solid #e5e7eb;
        }

        .hero-image {
            width: 45%;
            margin-left: auto;
        }

        .hero-image img {
            width: 100%;
            height: 420px;
            object-fit: cover;
            border-radius: 24px;
            box-shadow: 0 18px 45px rgba(0, 0, 0, 0.12);
        }

        /* STORES */

        .stores {
            padding: 75px 8%;
            background: white;
        }

        .section-header {
            margin-bottom: 30px;
        }

        .section-header h2 {
            font-size: 34px;
            margin-bottom: 8px;
        }

        .section-header p {
            color: #6b7280;
        }

        .store-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .store-card {
            background: #f8faf8;
            border: 1px solid #e8eee8;
            border-radius: 18px;
            padding: 24px;
            transition: 0.25s;
            min-height: 190px;
        }

        .store-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 14px 30px rgba(0, 0, 0, 0.08);
            border-color: #bbf7d0;
        }

        .store-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .store-type {
            color: #16a34a;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .store-card h3 {
            font-size: 23px;
            margin-bottom: 14px;
        }

        .store-info {
            color: #6b7280;
            line-height: 1.8;
        }

        .open {
            display: inline-block;
            margin-top: 16px;
            background: #dcfce7;
            color: #15803d;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
        }

        .closed {
            display: inline-block;
            margin-top: 16px;
            background: #fee2e2;
            color: #b91c1c;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
        }

        .empty {
            grid-column: 1 / -1;
            background: #f9fafb;
            padding: 30px;
            border-radius: 16px;
            color: #6b7280;
        }

        /* HOW IT WORKS */

        .how {
            padding: 70px 8%;
            background: #f7f8f6;
        }

        .how-grid {
            margin-top: 30px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .how-card {
            background: white;
            border-radius: 18px;
            padding: 25px;
        }

        .number {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #dcfce7;
            color: #15803d;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .how-card h3 {
            margin-bottom: 8px;
        }

        .how-card p {
            color: #6b7280;
            line-height: 1.7;
        }

        /* FOOTER */

        footer {
            background: #111827;
            color: white;
            padding: 35px 8%;
            display: flex;
            justify-content: space-between;
            gap: 20px;
        }

        footer p {
            color: #9ca3af;
        }

        /* MOBILE */

        @media (max-width: 900px) {
            nav {
                display: none;
            }

            .hero {
                flex-direction: column;
                align-items: flex-start;
            }

            .hero-image {
                width: 100%;
            }

            .hero-image img {
                height: 320px;
            }

            .store-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .how-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            header {
                padding: 16px 5%;
            }

            .hero {
                padding: 45px 6%;
                gap: 35px;
            }

            .hero h1 {
                font-size: 37px;
            }

            .hero p {
                font-size: 16px;
            }

            .hero-image img {
                height: 260px;
                border-radius: 18px;
            }

            .stores,
            .how {
                padding: 50px 6%;
            }

            .store-grid {
                grid-template-columns: 1fr;
            }

            .section-header h2 {
                font-size: 28px;
            }

            footer {
                flex-direction: column;
                padding: 30px 6%;
            }
        }
    </style>
</head>

<body>

<header>

    <a href="/" class="logo">
        SiteMarket
    </a>

    <nav>
        <a href="#magazalar">Mağazalar</a>
        <a href="#nasil-calisir">Nasıl Çalışır?</a>

        <a href="{{ route('cart') }}" class="cart-link">
            Sepetim 🛒
        </a>
    </nav>

</header>


<section class="hero">

    <div class="hero-content">

        <span class="hero-badge">
            Nşehir 1 & Nşehir 2
        </span>

        <h1>
            Nşehir sakinlerinin ihtiyaçları kapınıza gelsin.
        </h1>

        <p>
            Nşehir çevresindeki market ve mağazalardan kolayca
            sipariş verin. Siparişinizi doğrudan blok ve daire
            numaranıza teslim alın.
        </p>

        <div class="hero-buttons">

            <a href="#magazalar" class="btn btn-primary">
                Siparişe Başla
            </a>

            <a href="#nasil-calisir" class="btn btn-secondary">
                Nasıl Çalışır?
            </a>

        </div>

    </div>

    <div class="hero-image">

        <img
            src="{{ asset('images/nsehir.jpg') }}"
            alt="Nşehir Sitesi"
        >

    </div>

</section>


<section class="stores" id="magazalar">

    <div class="section-header">

        <h2>Yakındaki Mağazalar</h2>

        <p>
            Nşehir çevresindeki mağazalardan hızlıca sipariş verin.
        </p>

    </div>

    <div class="store-grid">

        @forelse($stores as $store)

            <a
                href="{{ route('store', $store->id) }}"
                class="store-card store-link"
            >

                <div class="store-type">
                    {{ $store->type }}
                </div>

                <h3>
                    {{ $store->name }}
                </h3>

                <div class="store-info">

                    {{ $store->delivery_time }} dk teslimat

                    <br>

                    Minimum sipariş:
                    ₺{{ number_format($store->minimum_order, 0) }}

                    @if($store->delivery_fee > 0)

                        <br>

                        Teslimat:
                        ₺{{ number_format($store->delivery_fee, 0) }}

                    @endif

                </div>

                @if($store->is_open)

                    <span class="open">
                        Açık
                    </span>

                @else

                    <span class="closed">
                        Kapalı
                    </span>

                @endif

            </a>

        @empty

            <div class="empty">
                Henüz aktif mağaza bulunmuyor.
            </div>

        @endforelse

    </div>

</section>


<section class="how" id="nasil-calisir">

    <div class="section-header">

        <h2>Nasıl Çalışır?</h2>

        <p>
            Siparişinizi birkaç basit adımda oluşturun.
        </p>

    </div>

    <div class="how-grid">

        <div class="how-card">

            <div class="number">1</div>

            <h3>Mağazanı Seç</h3>

            <p>
                Yakındaki market veya manavı seç.
            </p>

        </div>

        <div class="how-card">

            <div class="number">2</div>

            <h3>Ürünlerini Ekle</h3>

            <p>
                İhtiyacın olan ürünleri sepete ekle.
            </p>

        </div>

        <div class="how-card">

            <div class="number">3</div>

            <h3>Kapına Gelsin</h3>

            <p>
                Blok ve daire bilgilerini gir, siparişini takip et.
            </p>

        </div>

    </div>

</section>


<footer>

    <div>
        <strong>SiteMarket</strong>

        <p>
            Nşehir sakinleri için yerel alışveriş platformu.
        </p>
    </div>

    <p>
        Nşehir 1 & Nşehir 2
    </p>

</footer>

</body>
</html>