<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Gift\Models\GiftTemplate;
use Illuminate\Http\Request;

class GiftTemplateController extends Controller
{
    public function index()
    {
        $gifts = GiftTemplate::orderBy('category')->orderBy('sort_order')->get();
        
        return \Inertia\Inertia::render('Admin/Gifts/Index', [
            'gifts' => $gifts
        ]);
    }

    public function create()
    {
        return \Inertia\Inertia::render('Admin/Gifts/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'nullable|string',
            'suggested_price' => 'nullable|numeric|min:0',
            'link' => 'nullable|url',
            'image_url' => 'nullable|url',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer',
        ]);

        $validated['is_active'] = $validated['is_active'] ?? true;
        $validated['sort_order'] = $validated['sort_order'] ?? GiftTemplate::max('sort_order') + 1;

        GiftTemplate::create($validated);

        return redirect()->route('admin.gifts.index')
            ->with('success', 'Hediye şablonu başarıyla eklendi.');
    }

    public function edit($id)
    {
        $gift = GiftTemplate::findOrFail($id);
        
        return \Inertia\Inertia::render('Admin/Gifts/Edit', [
            'gift' => $gift
        ]);
    }

    public function update(Request $request, $id)
    {
        $gift = GiftTemplate::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'nullable|string',
            'suggested_price' => 'nullable|numeric|min:0',
            'link' => 'nullable|url',
            'image_url' => 'nullable|url',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer',
        ]);

        $gift->update($validated);

        return redirect()->route('admin.gifts.index')
            ->with('success', 'Hediye şablonu güncellendi.');
    }

    public function destroy($id)
    {
        $gift = GiftTemplate::findOrFail($id);
        $gift->delete();

        return redirect()->route('admin.gifts.index')
            ->with('success', 'Hediye şablonu silindi.');
    }
}
