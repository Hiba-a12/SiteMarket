<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

use App\Models\Store;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;

use App\Http\Controllers\StoreDashboardController;
use App\Http\Controllers\StoreProductController;


/*
|--------------------------------------------------------------------------
| ANA SAYFA
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    $stores = Store::where('is_active', true)
        ->get();

    return view('home', compact('stores'));

})->name('home');


/*
|--------------------------------------------------------------------------
| MAĞAZA
|--------------------------------------------------------------------------
*/

Route::get('/store/{store}', function (Store $store) {

    abort_unless($store->is_active, 404);

    $store->load([
        'products' => function ($query) {
            $query->where('is_active', true);
        }
    ]);

    return view('store', compact('store'));

})->name('store');


/*
|--------------------------------------------------------------------------
| SEPETE ÜRÜN EKLE
|--------------------------------------------------------------------------
*/

Route::post('/cart/add/{product}', function (Product $product) {

    if (!$product->is_active) {
        return back()->with('error', 'Bu ürün şu anda satışta değil.');
    }

    if ($product->stock <= 0) {
        return back()->with('error', 'Bu ürün stokta yok.');
    }

    $cart = session()->get('cart', []);

    /*
     * Şimdilik bir sepette sadece tek mağazanın
     * ürünlerini kabul ediyoruz.
     */
    $cartStoreId = session()->get('cart_store_id');

    if ($cartStoreId && (int) $cartStoreId !== (int) $product->store_id) {
        return back()->with(
            'error',
            'Aynı sepette farklı mağazalardan ürün ekleyemezsiniz.'
        );
    }

    $currentQuantity = $cart[$product->id]['quantity'] ?? 0;

    if ($currentQuantity >= $product->stock) {
        return back()->with(
            'error',
            'Stok miktarından fazla ürün ekleyemezsiniz.'
        );
    }

    if (isset($cart[$product->id])) {

        $cart[$product->id]['quantity']++;

    } else {

        $cart[$product->id] = [
            'name' => $product->name,
            'price' => $product->price,
            'quantity' => 1,
        ];
    }

    session()->put('cart', $cart);
    session()->put('cart_store_id', $product->store_id);

    return back();

})->name('cart.add');


/*
|--------------------------------------------------------------------------
| SEPET
|--------------------------------------------------------------------------
*/

Route::get('/cart', function () {

    $cart = session()->get('cart', []);

    return view('cart', compact('cart'));

})->name('cart');


/*
|--------------------------------------------------------------------------
| SEPETTEN ÜRÜN SİL
|--------------------------------------------------------------------------
*/

Route::post('/cart/remove/{id}', function ($id) {

    $cart = session()->get('cart', []);

    if (isset($cart[$id])) {
        unset($cart[$id]);
    }

    session()->put('cart', $cart);

    if (empty($cart)) {
        session()->forget('cart_store_id');
    }

    return back();

})->name('cart.remove');


/*
|--------------------------------------------------------------------------
| ÜRÜN ADEDİ ARTTIR
|--------------------------------------------------------------------------
*/

Route::post('/cart/increase/{id}', function ($id) {

    $cart = session()->get('cart', []);

    if (!isset($cart[$id])) {
        return back();
    }

    $product = Product::find($id);

    if (!$product) {
        return back()->with('error', 'Ürün bulunamadı.');
    }

    if (!$product->is_active) {
        return back()->with('error', 'Bu ürün şu anda satışta değil.');
    }

    if ($cart[$id]['quantity'] >= $product->stock) {
        return back()->with(
            'error',
            'Stok miktarından fazla ürün ekleyemezsiniz.'
        );
    }

    $cart[$id]['quantity']++;

    session()->put('cart', $cart);

    return back();

})->name('cart.increase');


/*
|--------------------------------------------------------------------------
| ÜRÜN ADEDİ AZALT
|--------------------------------------------------------------------------
*/

Route::post('/cart/decrease/{id}', function ($id) {

    $cart = session()->get('cart', []);

    if (!isset($cart[$id])) {
        return back();
    }

    $cart[$id]['quantity']--;

    if ($cart[$id]['quantity'] <= 0) {
        unset($cart[$id]);
    }

    session()->put('cart', $cart);

    if (empty($cart)) {
        session()->forget('cart_store_id');
    }

    return back();

})->name('cart.decrease');


/*
|--------------------------------------------------------------------------
| CHECKOUT SAYFASI
|--------------------------------------------------------------------------
*/

Route::get('/checkout', function () {

    $cart = session()->get('cart', []);

    if (empty($cart)) {
        return redirect()->route('home');
    }

    return view('checkout', compact('cart'));

})->name('checkout');


/*
|--------------------------------------------------------------------------
| SİPARİŞİ KAYDET
|--------------------------------------------------------------------------
*/

Route::post('/checkout', function (Request $request) {

    $request->validate([
        'customer_name' => 'required|string|max:255',
        'phone' => 'required|string|max:30',
        'residential_complex' => 'required|string|max:100',
        'block' => 'required|string|max:50',
        'floor' => 'nullable|string|max:50',
        'apartment_number' => 'required|string|max:50',
        'delivery_notes' => 'nullable|string|max:1000',
    ]);

    $cart = session()->get('cart', []);
    $storeId = session()->get('cart_store_id');

    if (empty($cart) || !$storeId) {
        return redirect()->route('home');
    }

    $store = Store::findOrFail($storeId);

    $products = Product::whereIn('id', array_keys($cart))
        ->get()
        ->keyBy('id');

    $subtotal = 0;

    /*
     * Son stok kontrolü.
     */
    foreach ($cart as $productId => $item) {

        $product = $products->get($productId);

        if (!$product) {
            return redirect()
                ->route('cart')
                ->with('error', 'Sepetteki bir ürün artık bulunmuyor.');
        }

        if ((int) $product->store_id !== (int) $store->id) {
            return redirect()
                ->route('cart')
                ->with('error', 'Sepette farklı mağazaya ait ürün bulundu.');
        }

        if (!$product->is_active) {
            return redirect()
                ->route('cart')
                ->with('error', $product->name . ' şu anda satışta değil.');
        }

        $quantity = max(1, (int) $item['quantity']);

        if ($quantity > $product->stock) {
            return redirect()
                ->route('cart')
                ->with(
                    'error',
                    $product->name . ' için yeterli stok bulunmuyor.'
                );
        }

        $subtotal += $product->price * $quantity;
    }

    $deliveryFee = $store->delivery_fee;
    $total = $subtotal + $deliveryFee;

    $order = DB::transaction(function () use (
        $request,
        $cart,
        $store,
        $subtotal,
        $deliveryFee,
        $total
    ) {

        $order = Order::create([
            'store_id' => $store->id,
            'customer_name' => $request->customer_name,
            'phone' => $request->phone,
            'residential_complex' => $request->residential_complex,
            'block' => $request->block,
            'floor' => $request->floor,
            'apartment_number' => $request->apartment_number,
            'delivery_notes' => $request->delivery_notes,
            'payment_method' => 'cash',
            'status' => 'pending',
            'subtotal' => $subtotal,
            'delivery_fee' => $deliveryFee,
            'total' => $total,
        ]);

        foreach ($cart as $productId => $item) {

            /*
             * داخل Transaction نقرأ المنتج مرة ثانية
             * ونقفله مؤقتًا لحماية المخزون.
             */
            $product = Product::where('id', $productId)
                ->lockForUpdate()
                ->firstOrFail();

            $quantity = max(1, (int) $item['quantity']);

            if ($quantity > $product->stock) {
                throw new \RuntimeException(
                    $product->name . ' için yeterli stok bulunmuyor.'
                );
            }

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'price' => $product->price,
                'quantity' => $quantity,
                'subtotal' => $product->price * $quantity,
            ]);

            $product->decrement('stock', $quantity);
        }

        return $order;
    });

    session()->forget([
        'cart',
        'cart_store_id',
    ]);

    return redirect()->route('order.success', $order);

})->name('checkout.store');


/*
|--------------------------------------------------------------------------
| SİPARİŞ BAŞARILI
|--------------------------------------------------------------------------
*/

Route::get('/order-success/{order}', function (Order $order) {

    return view('order-success', compact('order'));

})->name('order.success');


/*
|--------------------------------------------------------------------------
| SİPARİŞ TAKİBİ
|--------------------------------------------------------------------------
*/

Route::get('/order/{order}/track', function (Order $order) {

    $order->load('items');

    return view('order-track', compact('order'));

})->name('order.track');


/*
|--------------------------------------------------------------------------
| MAĞAZA PANELİ
|--------------------------------------------------------------------------
*/

Route::get(
    '/store-dashboard',
    [StoreDashboardController::class, 'index']
)->name('store.dashboard');


/*
|--------------------------------------------------------------------------
| SİPARİŞ DURUMU GÜNCELLE
|--------------------------------------------------------------------------
*/

Route::post(
    '/store-dashboard/orders/{order}/status',
    function (Request $request, Order $order) {

        $request->validate([
            'status' => [
                'required',
                'in:pending,accepted,preparing,out_for_delivery,delivered,cancelled'
            ],
        ]);

        $order->update([
            'status' => $request->status,
        ]);

        return back();

    }
)->name('store.orders.status');


/*
|--------------------------------------------------------------------------
| ÜRÜN YÖNETİMİ
|--------------------------------------------------------------------------
*/

Route::get(
    '/store-dashboard/products',
    [StoreProductController::class, 'index']
)->name('store.products.index');


Route::get(
    '/store-dashboard/products/create',
    [StoreProductController::class, 'create']
)->name('store.products.create');


Route::post(
    '/store-dashboard/products',
    [StoreProductController::class, 'store']
)->name('store.products.store');


Route::get(
    '/store-dashboard/products/{product}/edit',
    [StoreProductController::class, 'edit']
)->name('store.products.edit');


Route::put(
    '/store-dashboard/products/{product}',
    [StoreProductController::class, 'update']
)->name('store.products.update');


Route::delete(
    '/store-dashboard/products/{product}',
    [StoreProductController::class, 'destroy']
)->name('store.products.destroy');