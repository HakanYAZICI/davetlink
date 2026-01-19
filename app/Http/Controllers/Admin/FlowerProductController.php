<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Gift\Models\FlowerProduct;
use Illuminate\Http\Request;

class FlowerProductController extends Controller
{
    public function index()
    {
        $flowers = FlowerProduct::orderBy('sort_order')->get();
        
        return \Inertia\Inertia::render('Admin/Flowers/Index', [
            'flowers' => $flowers
        ]);
    }

    public function create()
    {
        return \Inertia\Inertia::render('Admin/Flowers/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:flower_products,code',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image_url' => 'nullable|url',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer',
        ]);

        $validated['is_active'] = $validated['is_active'] ?? true;
        $validated['sort_order'] = $validated['sort_order'] ?? FlowerProduct::max('sort_order') + 1;

        FlowerProduct::create($validated);

        return redirect()->route('admin.flowers.index')
            ->with('success', 'Çiçek ürünü başarıyla eklendi.');
    }

    public function edit($id)
    {
        $flower = FlowerProduct::findOrFail($id);
        
        return \Inertia\Inertia::render('Admin/Flowers/Edit', [
            'flower' => $flower
        ]);
    }

    public function update(Request $request, $id)
    {
        $flower = FlowerProduct::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:flower_products,code,' . $id,
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image_url' => 'nullable|url',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer',
        ]);

        $flower->update($validated);

        return redirect()->route('admin.flowers.index')
            ->with('success', 'Çiçek ürünü güncellendi.');
    }

    public function destroy($id)
    {
        $flower = FlowerProduct::findOrFail($id);
        $flower->delete();

        return redirect()->route('admin.flowers.index')
            ->with('success', 'Çiçek ürünü silindi.');
    }
}
