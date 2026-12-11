<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StoreProductController extends Controller
{
    public function index()
    {
        $store = Store::with('products')
            ->where('name', 'Market 1')
            ->firstOrFail();

        return view('store-products.index', compact('store'));
    }

    public function create()
    {
        $store = Store::where('name', 'Market 1')
            ->firstOrFail();

        return view('store-products.create', compact('store'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'is_active' => 'required|boolean',
        ]);

        $store = Store::where('name', 'Market 1')
            ->firstOrFail();

        $imagePath = null;

        if ($request->hasFile('image')) {
            $folder = public_path('images/products');

            if (!file_exists($folder)) {
                mkdir($folder, 0755, true);
            }

            $file = $request->file('image');

            $filename =
                time() . '-' .
                Str::slug($request->name) . '.' .
                $file->getClientOriginalExtension();

            $file->move($folder, $filename);

            $imagePath = 'images/products/' . $filename;
        }

        Product::create([
            'store_id' => $store->id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $imagePath,
            'is_active' => $request->is_active,
        ]);

        return redirect()
            ->route('store.products.index')
            ->with('success', 'Ürün başarıyla eklendi.');
    }

    public function edit(Product $product)
    {
        return view('store-products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'is_active' => 'required|boolean',
        ]);

        $imagePath = $product->image;

        if ($request->hasFile('image')) {
            $folder = public_path('images/products');

            if (!file_exists($folder)) {
                mkdir($folder, 0755, true);
            }

            $file = $request->file('image');

            $filename =
                time() . '-' .
                Str::slug($request->name) . '.' .
                $file->getClientOriginalExtension();

            $file->move($folder, $filename);

            $imagePath = 'images/products/' . $filename;
        }

        $product->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $imagePath,
            'is_active' => $request->is_active,
        ]);

        return redirect()
            ->route('store.products.index')
            ->with('success', 'Ürün başarıyla güncellendi.');
    }public function destroy(Product $product)
{
    if ($product->image) {
        $imagePath = public_path($product->image);

        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    }

    $product->delete();

    return redirect()
        ->route('store.products.index')
        ->with('success', 'Ürün başarıyla silindi.');
}
}