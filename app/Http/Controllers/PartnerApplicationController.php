<?php

namespace App\Http\Controllers;

use App\Models\PartnerApplication;
use App\Models\User;
use App\Notifications\NewPartnerApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Inertia\Inertia;

class PartnerApplicationController extends Controller
{
    /**
     * Show the partner application form
     */
    public function create()
    {
        return Inertia::render('Partner/Apply', [
            'partnerTypes' => PartnerApplication::partnerTypes(),
        ]);
    }

    /**
     * Store a new partner application
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'contact_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'partner_type' => 'required|in:organizer,venue,dealer,photographer',
            'city' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:500',
            'tax_no' => 'nullable|string|max:50',
            'website' => 'nullable|url|max:255',
            'social_media' => 'nullable|string|max:255',
            'message' => 'nullable|string|max:1000',
            'expected_monthly_sales' => 'nullable|integer|min:1|max:10000',
        ]);

        $application = PartnerApplication::create($validated);

        // Notify admins
        $admins = User::role('admin')->get();
        Notification::send($admins, new NewPartnerApplication($application));

        return Inertia::render('Partner/Success', [
            'application' => $application,
        ]);
    }

    /**
     * Show thank you page
     */
    public function success()
    {
        return Inertia::render('Partner/Success');
    }
}
