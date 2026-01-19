<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class UserController extends Controller
{
    /**
     * Display a listing of all users
     */
    public function index(Request $request)
    {
        $query = User::query()->with('roles')->select('users.*');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter by role
        if ($request->filled('role')) {
            $query->role($request->role);
        }

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'verified') {
                $query->whereNotNull('email_verified_at');
            } elseif ($request->status === 'unverified') {
                $query->whereNull('email_verified_at');
            }
        }

        $users = $query->latest()
            ->paginate(15)
            ->withQueryString();

        // Load packages for display
        $packages = \App\Models\Product::active()->packages()->get()->keyBy('slug');
        
        // Attach package info to each user
        $users->getCollection()->transform(function ($user) use ($packages) {
            if ($user->plan_slug) {
                $user->package = $packages->get($user->plan_slug);
            }
            return $user;
        });

        // Get stats
        $stats = [
            'total' => User::count(),
            'verified' => User::whereNotNull('email_verified_at')->count(),
            'this_month' => User::whereMonth('created_at', now()->month)->count(),
        ];

        return Inertia::render('Admin/Users/Index', [
            'users' => $users,
            'stats' => $stats,
            'filters' => $request->only(['search', 'role', 'status']),
        ]);
    }

    /**
     * Display the specified user
     */
    public function show(User $user)
    {
        $user->load(['roles', 'events' => function ($q) {
            $q->withCount('guests', 'photos')->latest()->take(10);
        }]);

        // Get user's payments
        $payments = \App\Modules\Billing\Models\Payment::where('user_id', $user->id)
            ->latest()
            ->take(10)
            ->get();

        return Inertia::render('Admin/Users/Show', [
            'user' => $user,
            'payments' => $payments,
        ]);
    }

    /**
     * Update the specified user
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
        ]);

        $user->update($validated);

        return back()->with('success', 'Kullanıcı güncellendi.');
    }

    /**
     * Remove the specified user
     */
    public function destroy(User $user)
    {
        // Prevent deleting admin
        if ($user->hasRole('admin')) {
            return back()->with('error', 'Admin kullanıcı silinemez.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Kullanıcı silindi.');
    }
}
