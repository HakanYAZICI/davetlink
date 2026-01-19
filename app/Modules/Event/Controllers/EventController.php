<?php

namespace App\Modules\Event\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class EventController extends Controller
{
    private function ensureOwner($event): void
    {
        if ($event->user_id !== auth()->id()) {
            abort(403, 'Bu etkinliği düzenleme yetkiniz yok.');
        }
    }

    public function create()
    {
        $products = Product::active()->ordered()->get()->groupBy('type');

        return \Inertia\Inertia::render('Events/Create', [
            'packages' => $products->get('package', collect()),
            'addons' => $products->get('addon', collect()),
            'domains' => $products->get('domain', collect()),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string',
            'date' => 'required|date',
            'time' => 'required',
            'location_name' => 'nullable|string',
            'location_address' => 'nullable|string',
            'package_id' => 'nullable|exists:products,id',
            'addon_ids' => 'nullable|array',
            'domain_id' => 'nullable|exists:products,id',
        ]);

        $slug = \Illuminate\Support\Str::slug($validated['title']) . '-' . rand(1000, 9999);

        $event = auth()->user()->events()->create([
            'title' => $validated['title'],
            'type' => $validated['type'],
            'date' => $validated['date'],
            'time' => $validated['time'],
            'slug' => $slug,
            'location' => [
                'name' => $validated['location_name'],
                'address' => $validated['location_address'],
            ],
            'status' => 'published',
            'album_expires_at' => \Carbon\Carbon::parse($validated['date'])->addDays(30),
        ]);

        // TODO: Process payment and attach purchased features to event
        
        return redirect()->route('dashboard')->with('success', 'Etkinlik oluşturuldu.');
    }

    public function edit(\App\Modules\Event\Models\Event $event)
    {
        $this->ensureOwner($event);

        return \Inertia\Inertia::render('Events/Edit', [
            'event' => $event,
        ]);
    }

    public function update(Request $request, \App\Modules\Event\Models\Event $event)
    {
        $this->ensureOwner($event);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string',
            'date' => 'required|date',
            'time' => 'required',
            'location_name' => 'nullable|string',
            'location_address' => 'nullable|string',
        ]);

        $event->update([
            'title' => $validated['title'],
            'type' => $validated['type'],
            'date' => $validated['date'],
            'time' => $validated['time'],
            'location' => [
                'name' => $validated['location_name'] ?? null,
                'address' => $validated['location_address'] ?? null,
            ],
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Etkinlik bilgileri güncellendi.');
    }
}
