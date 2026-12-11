<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ürün Düzenle - SiteMarket</title>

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
            max-width: 700px;
            margin: 40px auto;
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
        textarea,
        select {
            width: 100%;
            padding: 13px;
            border: 1px solid #d1d5db;
            border-radius: 9px;
            font-size: 15px;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .current-image {
            width: 140px;
            height: 140px;
            object-fit: cover;
            border-radius: 14px;
            margin-bottom: 12px;
            border: 1px solid #eeeeee;
        }

        .btn {
            width: 100%;
            border: none;
            background: #16a34a;
            color: white;
            padding: 14px;
            border-radius: 10px;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
        }

        @media (max-width: 600px) {
            .row {
                grid-template-columns: 1fr;
            }

            .container {
                margin: 20px;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="logo">SiteMarket</div>

    <a href="{{ route('store.products.index') }}" class="back">
        ← Ürünlere Dön
    </a>
</header>

<section class="container">

    <h1>Ürünü Düzenle</h1>

    <form
        action="{{ route('store.products.update', $product->id) }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf
        @method('PUT')

        <div class="field">
            <label>Ürün Adı</label>

            <input
                type="text"
                name="name"
                value="{{ old('name', $product->name) }}"
                required
            >
        </div>

        <div class="field">
            <label>Açıklama</label>

            <textarea name="description">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="row">

            <div class="field">
                <label>Fiyat</label>

                <input
                    type="number"
                    step="0.01"
                    name="price"
                    value="{{ old('price', $product->price) }}"
                    required
                >
            </div>

            <div class="field">
                <label>Stok</label>

                <input
                    type="number"
                    name="stock"
                    min="0"
                    value="{{ old('stock', $product->stock) }}"
                    required
                >
            </div>

        </div>

        <div class="field">
            <label>Mevcut Fotoğraf</label>

            @if($product->image)

                <img
                    src="{{ asset($product->image) }}"
                    alt="{{ $product->name }}"
                    class="current-image"
                >

            @else

                <p>Fotoğraf yok.</p>

            @endif
        </div>

        <div class="field">
            <label>Yeni Fotoğraf</label>
            <input type="file" name="image" accept="image/*">
        </div>

        <div class="field">
            <label>Durum</label>

            <select name="is_active">

                <option
                    value="1"
                    {{ $product->is_active ? 'selected' : '' }}
                >
                    Aktif
                </option>

                <option
                    value="0"
                    {{ !$product->is_active ? 'selected' : '' }}
                >
                    Pasif
                </option>

            </select>
        </div>

        <button type="submit" class="btn">
            Değişiklikleri Kaydet
        </button>

    </form>

</section>

</body>
</html>