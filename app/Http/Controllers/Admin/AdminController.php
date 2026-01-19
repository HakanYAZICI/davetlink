<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Modules\Event\Models\Event;
use App\Modules\Billing\Models\Payment;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminController extends Controller
{
    /**
     * Admin Dashboard with real statistics
     */
    public function dashboard()
    {
        // Get real statistics
        $stats = [
            'total_users' => User::count(),
            'total_events' => Event::count(),
            'revenue' => number_format(Payment::where('status', 'paid')->sum('amount'), 0, ',', '.'),
            'dealers' => User::role('dealer')->count(),
            'this_month_users' => User::whereMonth('created_at', now()->month)->count(),
            'this_month_events' => Event::whereMonth('created_at', now()->month)->count(),
            'this_month_revenue' => number_format(Payment::where('status', 'paid')->whereMonth('created_at', now()->month)->sum('amount'), 0, ',', '.'),
        ];

        // Get recent users
        $recentUsers = User::latest()
            ->take(5)
            ->get(['id', 'name', 'email', 'created_at']);

        // Get recent events
        $recentEvents = Event::with('user:id,name')
            ->latest()
            ->take(5)
            ->get(['id', 'title', 'type', 'status', 'user_id', 'created_at']);

        // Get recent payments
        $recentPayments = Payment::with('user:id,name')
            ->latest()
            ->take(5)
            ->get();

        // Get pending counts
        $pendingDealers = User::role('dealer')->whereNull('email_verified_at')->count();

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats,
            'recentUsers' => $recentUsers,
            'recentEvents' => $recentEvents,
            'recentPayments' => $recentPayments,
            'pendingDealers' => $pendingDealers,
        ]);
    }
}
