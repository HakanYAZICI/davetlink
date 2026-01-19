<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductController extends Controller
{
    /**
     * Display a listing of products.
     */
    public function index()
    {
        $products = Product::ordered()->get()->groupBy('type');

        return Inertia::render('Admin/Products/Index', [
            'packages' => $products->get('package', collect()),
        ]);
    }

    /**
     * Store a new product.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'slug' => 'required|string|max:255|unique:products,slug',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'icon' => 'nullable|string|max:10',
            'price' => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'dealer_commission_rate' => 'required|numeric|min:0|max:100',
            'is_active' => 'boolean',
            'is_popular' => 'boolean',
            'is_refundable' => 'boolean',
            'features' => 'nullable|array',
        ]);

        $validated['type'] = 'package';
        $validated['sort_order'] = Product::max('sort_order') + 1;

        Product::create($validated);

        return back()->with('success', 'Ürün başarıyla eklendi.');
    }

    /**
     * Update a product.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'icon' => 'nullable|string|max:10',
            'price' => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'dealer_commission_rate' => 'required|numeric|min:0|max:100',
            'is_active' => 'boolean',
            'is_popular' => 'boolean',
            'is_refundable' => 'boolean',
            'features' => 'nullable|array',
        ]);

        $product->update($validated);

        return back()->with('success', 'Ürün başarıyla güncellendi.');
    }

    /**
     * Toggle product active status.
     */
    public function toggleActive(Product $product)
    {
        $product->update(['is_active' => !$product->is_active]);

        return back()->with('success', 'Ürün durumu güncellendi.');
    }

    /**
     * Delete a product.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return back()->with('success', 'Ürün başarıyla silindi.');
    }
}
