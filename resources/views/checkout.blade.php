<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Siparişi Tamamla - SiteMarket</title>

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

        .checkout {
            max-width: 700px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 18px;
        }

        h1 {
            margin-bottom: 25px;
        }

        .field {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #d1d5db;
            border-radius: 9px;
            font-size: 15px;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .btn {
            width: 100%;
            background: #16a34a;
            color: white;
            border: none;
            padding: 15px;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
            font-size: 16px;
        }

        @media (max-width: 600px) {
            .row {
                grid-template-columns: 1fr;
            }

            .checkout {
                margin: 20px;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="logo">SiteMarket</div>
</header>

<section class="checkout">

    <h1>Siparişi Tamamla</h1>

    <form action="{{ route('checkout.store') }}" method="POST">
    @csrf

        <div class="field">
            <label>Ad Soyad</label>
            <input type="text" name="customer_name">
        </div>

        <div class="field">
            <label>Telefon</label>
            <input type="text" name="phone">
        </div>

        <div class="field">
            <label>Site</label>

            <select name="residential_complex">
                <option value="Nşehir 1">Nşehir 1</option>
                <option value="Nşehir 2">Nşehir 2</option>
            </select>
        </div>

        <div class="row">

            <div class="field">
                <label>Blok</label>
                <input type="text" name="block">
            </div>

            <div class="field">
                <label>Kat</label>
                <input type="text" name="floor">
            </div>

        </div>

        <div class="field">
            <label>Daire No</label>
            <input type="text" name="apartment_number">
        </div>

        <div class="field">
            <label>Teslimat Notu</label>
            <textarea name="delivery_notes"></textarea>
        </div>

        <button type="submit" class="btn">
            Siparişi Onayla
        </button>

    </form>

</section>

</body>
</html>