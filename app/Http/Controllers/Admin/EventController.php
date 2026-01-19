<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Modules\Event\Models\Event;
use Illuminate\Http\Request;
use Inertia\Inertia;

class EventController extends Controller
{
    /**
     * Display a listing of all events
     */
    public function index(Request $request)
    {
        $query = Event::with(['user' => function ($q) {
                $q->select('id', 'name', 'email', 'plan_slug');
            }])
            ->withCount('guests', 'photos');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $events = $query->latest()
            ->paginate(15)
            ->withQueryString();

        // Load packages for display
        $packages = Product::active()->packages()->get()->keyBy('slug');
        
        // Attach package info to each event's user
        $events->getCollection()->transform(function ($event) use ($packages) {
            if ($event->user && $event->user->plan_slug) {
                $event->user->package = $packages->get($event->user->plan_slug);
            }
            return $event;
        });

        // Get stats
        $stats = [
            'total' => Event::count(),
            'published' => Event::where('status', 'published')->count(),
            'draft' => Event::where('status', 'draft')->count(),
            'this_month' => Event::whereMonth('created_at', now()->month)->count(),
        ];

        // Event types for filter
        $types = [
            'dugun' => 'Düğün',
            'nisan' => 'Nişan',
            'dogum_gunu' => 'Doğum Günü',
            'sunnet' => 'Sünnet',
        ];

        return Inertia::render('Admin/Events/Index', [
            'events' => $events,
            'stats' => $stats,
            'types' => $types,
            'filters' => $request->only(['search', 'type', 'status']),
        ]);
    }

    /**
     * Display the specified event
     */
    public function show(Event $event)
    {
        $event->load([
            'user:id,name,email,phone,plan_slug',
            'guests',
            'photos',
            'design',
        ]);

        $packages = Product::active()->packages()->ordered()->get(['id', 'name', 'slug', 'price', 'is_popular']);
        $currentPackage = $packages->firstWhere('slug', $event->user?->plan_slug);

        return Inertia::render('Admin/Events/Show', [
            'event' => $event,
            'package' => $currentPackage,
            'packages' => $packages,
        ]);
    }

    /**
     * Update event status
     */
    public function updateStatus(Request $request, Event $event)
    {
        $validated = $request->validate([
            'status' => 'required|in:draft,published,archived',
        ]);

        $event->update($validated);

        return back()->with('success', 'Davetiye durumu güncellendi.');
    }

    /**
     * Update the package (plan) for the event owner
     */
    public function updatePackage(Request $request, Event $event)
    {
        $validated = $request->validate([
            'package_slug' => 'required|exists:products,slug',
        ]);

        $package = Product::where('slug', $validated['package_slug'])->firstOrFail();

        if ($event->user) {
            $event->user->update(['plan_slug' => $package->slug]);
        }

        // Free packages should show attribution text
        $event->update(['is_free' => $package->price <= 0]);

        return back()->with('success', 'Paket güncellendi.');
    }

    /**
     * Remove the specified event
     */
    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()->route('admin.events.index')->with('success', 'Davetiye silindi.');
    }
}
