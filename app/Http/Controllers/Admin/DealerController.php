<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DealerController extends Controller
{
    /**
     * Display a listing of all dealers
     */
    public function index(Request $request)
    {
        $query = User::role('dealer')
            ->withCount('events');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $dealers = $query->latest()
            ->paginate(15)
            ->withQueryString();

        // Calculate earnings for each dealer (demo calculation)
        $dealers->getCollection()->transform(function ($dealer) {
            // In real scenario, this would come from a commissions table
            $dealer->total_sales = rand(5, 50);
            $dealer->total_earnings = $dealer->total_sales * 89.7; // 30% of average 299 TL
            return $dealer;
        });

        // Get stats
        $stats = [
            'total_dealers' => User::role('dealer')->count(),
            'active_dealers' => User::role('dealer')->whereNotNull('email_verified_at')->count(),
            'this_month' => User::role('dealer')->whereMonth('created_at', now()->month)->count(),
        ];

        return Inertia::render('Admin/Dealers/Index', [
            'dealers' => $dealers,
            'stats' => $stats,
            'filters' => $request->only(['search']),
        ]);
    }

    /**
     * Display the specified dealer
     */
    public function show(User $dealer)
    {
        // Verify this is a dealer
        if (!$dealer->hasRole('dealer')) {
            abort(404);
        }

        $dealer->load('events');

        // Demo sales data
        $salesData = [
            'total_sales' => rand(20, 100),
            'total_earnings' => rand(5000, 25000),
            'this_month_sales' => rand(5, 20),
            'this_month_earnings' => rand(1000, 5000),
            'pending_payout' => rand(500, 3000),
        ];

        // Demo recent sales
        $recentSales = collect([
            ['id' => 1, 'customer' => 'Ahmet Yılmaz', 'product' => 'Premium Paket', 'amount' => 299, 'commission' => 89.7, 'date' => now()->subDays(1)->format('d.m.Y')],
            ['id' => 2, 'customer' => 'Mehmet Kaya', 'product' => 'Basic Paket', 'amount' => 149, 'commission' => 44.7, 'date' => now()->subDays(3)->format('d.m.Y')],
            ['id' => 3, 'customer' => 'Ayşe Demir', 'product' => 'VIP Paket', 'amount' => 599, 'commission' => 179.7, 'date' => now()->subDays(5)->format('d.m.Y')],
        ]);

        return Inertia::render('Admin/Dealers/Show', [
            'dealer' => $dealer,
            'salesData' => $salesData,
            'recentSales' => $recentSales,
        ]);
    }

    /**
     * Approve a dealer application
     */
    public function approve(User $dealer)
    {
        $dealer->email_verified_at = now();
        $dealer->save();

        return back()->with('success', 'Bayi onaylandı.');
    }

    /**
     * Suspend a dealer
     */
    public function suspend(User $dealer)
    {
        $dealer->email_verified_at = null;
        $dealer->save();

        return back()->with('success', 'Bayi askıya alındı.');
    }
}
