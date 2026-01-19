<?php

namespace App\Http\Controllers;

use App\Services\AnalyticsService;
use App\Modules\Event\Models\Event;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AnalyticsController extends Controller
{
    protected AnalyticsService $analyticsService;

    public function __construct(AnalyticsService $analyticsService)
    {
        $this->analyticsService = $analyticsService;
    }

    /**
     * Show analytics dashboard for an event
     */
    public function show(Request $request, Event $event)
    {
        // Ensure user owns the event
        if ($request->user()->id !== $event->user_id) {
            abort(403);
        }

        $stats = $this->analyticsService->getEventStats($event, $request->input('days', 30));

        return Inertia::render('Analytics/Index', [
            'event' => $event,
            'stats' => $stats,
            'days' => $request->input('days', 30),
        ]);
    }
}
