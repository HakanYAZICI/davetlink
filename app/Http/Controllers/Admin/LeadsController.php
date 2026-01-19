<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OtpVerification;
use App\Models\FailedPayment;
use Illuminate\Http\Request;
use Inertia\Inertia;

class LeadsController extends Controller
{
    /**
     * Display leads from OTP requests and wizard progress
     */
    public function index(Request $request)
    {
        // Get OTP verifications with latest first
        $otpLeads = OtpVerification::query()
            ->selectRaw('phone, 
                MAX(created_at) as last_request, 
                MAX(verified_at) as verified_at,
                COUNT(*) as request_count')
            ->groupBy('phone')
            ->orderBy('last_request', 'desc')
            ->paginate(50);

        // Get failed payments for context
        $failedPayments = FailedPayment::orderBy('created_at', 'desc')
            ->take(20)
            ->get();

        return Inertia::render('Admin/Leads/Index', [
            'leads' => $otpLeads,
            'failedPayments' => $failedPayments,
        ]);
    }
}
