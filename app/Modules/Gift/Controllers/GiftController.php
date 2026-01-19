<?php

namespace App\Modules\Gift\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GiftController extends Controller
{
    public function index()
    {
        $event = auth()->user()->events()->firstOrFail();
        
        return \Inertia\Inertia::render('Gifts/Index', [
            'event' => $event,
            'giftSettings' => $event->gift_settings,
            'registryItems' => $event->giftItems,
            'flowerOrders' => \App\Modules\Gift\Models\FlowerOrder::where('event_id', $event->id)->latest()->get(),
        ]);
    }

    public function updateSettings(Request $request)
    {
        $event = auth()->user()->events()->firstOrFail();
        
        $validated = $request->validate([
            'iban' => 'nullable|string',
            'bank_name' => 'nullable|string',
            'account_holder' => 'nullable|string',
        ]);

        $event->update([
            'gift_settings' => $validated,
        ]);

        return redirect()->back()->with('success', 'Hediye/IBAN ayarları güncellendi.');
    }

    public function storeRegistryItem(Request $request)
    {
        $event = auth()->user()->events()->firstOrFail();

        $validated = $request->validate([
            'name' => 'required|string',
            'link' => 'nullable|url',
        ]);

        $event->giftItems()->create($validated); // Need relation in Event model

        return redirect()->back()->with('success', 'Hediye listesine eklendi.');
    }

    public function destroyRegistryItem($id)
    {
        $item = \App\Modules\Gift\Models\GiftItem::findOrFail($id);
        if ($item->event->user_id !== auth()->id()) abort(403);
        
        $item->delete();
        return redirect()->back()->with('success', 'Silindi.');
    }

    // Public Methods

    public function showFlowerPage($slug)
    {
        $event = \App\Modules\Event\Models\Event::where('slug', $slug)->firstOrFail();
        
        if (!$event->show_flower_section) {
            abort(404);
        }
        
        $flowerProducts = \App\Modules\Gift\Models\FlowerProduct::active()->ordered()->get();
        
        return \Inertia\Inertia::render('Gift/SendFlower', [
            'event' => $event,
            'flowerProducts' => $flowerProducts,
        ]);
    }

    public function showGiftPage($slug)
    {
        $event = \App\Modules\Event\Models\Event::where('slug', $slug)->firstOrFail();
        
        if (!$event->show_gift_section) {
            abort(404);
        }
        
        $giftTemplates = \App\Modules\Gift\Models\GiftTemplate::active()
            ->ordered()
            ->get()
            ->groupBy('category');
        
        return \Inertia\Inertia::render('Gift/SendGift', [
            'event' => $event,
            'giftTemplates' => $giftTemplates,
        ]);
    }

    public function storeFlowerOrder(Request $request, $slug)
    {
        $event = \App\Modules\Event\Models\Event::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'sender_name' => 'required|string',
            'flower_code' => 'required|string',
            'message' => 'nullable|string',
        ]);

        $order = \App\Modules\Gift\Models\FlowerOrder::create([
            'event_id' => $event->id,
            'sender_name' => $validated['sender_name'],
            'flower_code' => $validated['flower_code'],
            'message' => $validated['message'],
            'status' => 'pending', // In real app, redirect to payment
        ]);

        $event->user->notify(new \App\Modules\Gift\Notifications\NewFlowerOrder($order));

        return redirect()->back()->with('success', 'Çiçek siparişiniz alındı (Demo).');
    }
}
