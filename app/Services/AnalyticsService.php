<?php

namespace App\Services;

use App\Modules\Event\Models\Event;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class AnalyticsService
{
    /**
     * Log a visit to an event
     */
    public function logVisit(Event $event, Request $request): void
    {
        // Don't log if user is the owner
        if ($request->user() && $request->user()->id === $event->user_id) {
            return;
        }

        $ip = $request->ip();
        $userAgent = $request->userAgent();
        $visitDate = now()->toDateString();
        // Hash IP for privacy (GDPR/KVKK compliance)
        $ipHash = hash('sha256', $ip . $visitDate . config('app.key'));
        
        // Simple mobile detection
        $isMobile = preg_match('/(android|iphone|ipad|ipod|mobile)/i', $userAgent);

        // Check if this visitor already visited today
        $exists = DB::table('event_visits')
            ->where('event_id', $event->id)
            ->where('visit_date', $visitDate)
            ->where('ip_hash', $ipHash)
            ->exists();

        if (!$exists) {
            DB::table('event_visits')->insert([
                'event_id' => $event->id,
                'ip_hash' => $ipHash,
                'user_agent' => substr($userAgent, 0, 255),
                'visit_date' => $visitDate,
                'is_mobile' => $isMobile,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Get analytics data for an event
     */
    public function getEventStats(Event $event, $days = 30): array
    {
        $startDate = now()->subDays($days);

        // Daily visits
        $dailyVisits = DB::table('event_visits')
            ->where('event_id', $event->id)
            ->where('visit_date', '>=', $startDate)
            ->select(DB::raw('visit_date as date'), DB::raw('count(*) as count'))
            ->groupBy('visit_date')
            ->orderBy('visit_date')
            ->get();

        // Device distribution
        $devices = DB::table('event_visits')
            ->where('event_id', $event->id)
            ->select(
                DB::raw('count(case when is_mobile = 1 then 1 end) as mobile'),
                DB::raw('count(case when is_mobile = 0 then 1 end) as desktop')
            )
            ->first();

        // RSVP Stats
        $rsvpStats = $event->rsvps()
            ->select('status', DB::raw('count(*) as count'), DB::raw('sum(guests_count) as total_guests'))
            ->groupBy('status')
            ->get();

        return [
            'total_views' => DB::table('event_visits')->where('event_id', $event->id)->count(),
            'daily_visits' => $dailyVisits,
            'devices' => $devices,
            'rsvp_stats' => $rsvpStats,
        ];
    }
}
