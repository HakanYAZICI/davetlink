<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PartnerApplication;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;

class PartnerApplicationController extends Controller
{
    /**
     * Display all partner applications
     */
    public function index(Request $request)
    {
        $query = PartnerApplication::query();

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by partner type
        if ($request->filled('type')) {
            $query->where('partner_type', $request->type);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('company_name', 'like', "%{$search}%")
                  ->orWhere('contact_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $applications = $query->latest()
            ->paginate(15)
            ->withQueryString();

        // Get stats
        $stats = [
            'total' => PartnerApplication::count(),
            'pending' => PartnerApplication::where('status', 'pending')->count(),
            'approved' => PartnerApplication::where('status', 'approved')->count(),
            'rejected' => PartnerApplication::where('status', 'rejected')->count(),
        ];

        return Inertia::render('Admin/PartnerApplications/Index', [
            'applications' => $applications,
            'stats' => $stats,
            'partnerTypes' => PartnerApplication::partnerTypes(),
            'filters' => $request->only(['search', 'status', 'type']),
        ]);
    }

    /**
     * Show a single application
     */
    public function show(PartnerApplication $application)
    {
        $application->load('approver');

        return Inertia::render('Admin/PartnerApplications/Show', [
            'application' => $application,
            'partnerTypes' => PartnerApplication::partnerTypes(),
        ]);
    }

    /**
     * Approve application and create dealer account
     */
    public function approve(Request $request, PartnerApplication $application)
    {
        if (!$application->isPending()) {
            return back()->with('error', 'Bu başvuru zaten değerlendirilmiş.');
        }

        // Check if user with this email already exists
        $user = User::where('email', $application->email)->first();

        if (!$user) {
            // Create new user
            $password = Str::random(10);
            $user = User::create([
                'name' => $application->contact_name,
                'email' => $application->email,
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ]);

            // Assign dealer role
            $user->assignRole('dealer');

            // TODO: Send welcome email with password
        } else {
            // Existing user - add dealer role if not already
            if (!$user->hasRole('dealer')) {
                $user->assignRole('dealer');
            }
        }

        // Update application
        $application->update([
            'status' => PartnerApplication::STATUS_APPROVED,
            'approved_by' => auth()->id(),
            'reviewed_at' => now(),
            'admin_notes' => $request->admin_notes,
        ]);

        return back()->with('success', 'Başvuru onaylandı ve bayi hesabı oluşturuldu.');
    }

    /**
     * Reject application
     */
    public function reject(Request $request, PartnerApplication $application)
    {
        $request->validate([
            'admin_notes' => 'required|string|max:500',
        ]);

        if (!$application->isPending()) {
            return back()->with('error', 'Bu başvuru zaten değerlendirilmiş.');
        }

        $application->update([
            'status' => PartnerApplication::STATUS_REJECTED,
            'approved_by' => auth()->id(),
            'reviewed_at' => now(),
            'admin_notes' => $request->admin_notes,
        ]);

        // TODO: Send rejection email

        return back()->with('success', 'Başvuru reddedildi.');
    }
}
