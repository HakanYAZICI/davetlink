<?php

namespace App\Modules\Guest\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function index()
    {
        // Get user's first event for now (MVP) or list all guests
        $event = auth()->user()->events()->first();
        
        if (!$event) {
            return redirect()->route('dashboard')->with('error', 'Lütfen önce bir etkinlik oluşturun.');
        }

        $guests = $event->guests()->latest()->get();

        return \Inertia\Inertia::render('Guests/Index', [
            'event' => $event,
            'guests' => $guests,
        ]);
    }

    public function store(Request $request)
    {
        $event = auth()->user()->events()->firstOrFail();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'plus_one' => 'integer|min:0',
        ]);

        $event->guests()->create($validated);

        return redirect()->back()->with('success', 'Davetli eklendi.');
    }

    public function destroy($id)
    {
        $guest = \App\Modules\Guest\Models\Guest::where('id', $id)->firstOrFail();
        // Check ownership
        if ($guest->event->user_id !== auth()->id()) {
            abort(403);
        }
        
        $guest->delete();

        return redirect()->back()->with('success', 'Davetli silindi.');
    }
}
