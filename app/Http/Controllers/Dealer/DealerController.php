<?php

namespace App\Http\Controllers\Dealer;

use App\Http\Controllers\Controller;
use App\Models\Commission;
use App\Models\PayoutRequest;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DealerController extends Controller
{
    /**
     * Dealer Dashboard
     */
    public function dashboard()
    {
        $user = auth()->user();
        
        // Get real commission data
        $commissions = Commission::where('dealer_id', $user->id)
            ->latest()
            ->take(10)
            ->get();

        // Calculate stats
        $stats = [
            'total_sales' => Commission::where('dealer_id', $user->id)->count(),
            'total_earnings' => Commission::where('dealer_id', $user->id)
                ->whereIn('status', ['approved', 'paid'])
                ->sum('commission_amount'),
            'pending_earnings' => Commission::where('dealer_id', $user->id)
                ->where('status', 'pending')
                ->sum('commission_amount'),
            'available_balance' => Commission::where('dealer_id', $user->id)
                ->where('status', 'approved')
                ->sum('commission_amount'),
            'this_month_sales' => Commission::where('dealer_id', $user->id)
                ->whereMonth('created_at', now()->month)
                ->count(),
            'this_month_earnings' => Commission::where('dealer_id', $user->id)
                ->whereMonth('created_at', now()->month)
                ->whereIn('status', ['approved', 'paid'])
                ->sum('commission_amount'),
        ];

        // Get pending payout requests
        $pendingPayouts = PayoutRequest::where('dealer_id', $user->id)
            ->where('status', 'pending')
            ->sum('amount');
        
        $stats['available_balance'] -= $pendingPayouts;

        // Get products for commission rates
        $products = Product::active()->ordered()->get()->groupBy('type');

        return Inertia::render('Dealer/Dashboard', [
            'stats' => $stats,
            'recentSales' => $commissions,
            'packages' => $products->get('package', collect()),
            'addons' => $products->get('addon', collect()),
            'eventTypes' => Commission::EVENT_TYPES,
        ]);
    }

    /**
     * List all sales/commissions
     */
    public function sales(Request $request)
    {
        $user = auth()->user();
        
        $query = Commission::where('dealer_id', $user->id);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $commissions = $query->latest()->paginate(15)->withQueryString();

        return Inertia::render('Dealer/Sales', [
            'commissions' => $commissions,
            'filters' => $request->only(['status']),
            'eventTypes' => Commission::EVENT_TYPES,
        ]);
    }

    /**
     * Show form to record a new sale
     */
    public function createSale()
    {
        $products = Product::active()->ordered()->get();

        return Inertia::render('Dealer/CreateSale', [
            'products' => $products,
            'eventTypes' => Commission::EVENT_TYPES,
        ]);
    }

    /**
     * Store a new sale record
     */
    public function storeSale(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'event_type' => 'required|in:wedding,engagement,birthday,circumcision',
            'product_id' => 'required|exists:products,id',
            'notes' => 'nullable|string|max:500',
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $user = auth()->user();

        // Use product-specific commission rate (fallback 20%)
        $commissionRate = $product->dealer_commission_rate ?? 20;

        Commission::create([
            'dealer_id' => $user->id,
            'product_id' => $product->id,
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'event_type' => $validated['event_type'],
            'sale_amount' => $product->price,
            'commission_rate' => $commissionRate,
            'commission_amount' => Commission::calculateCommission($product->price, $commissionRate),
            'notes' => $validated['notes'],
            'status' => 'pending',
        ]);

        return redirect()->route('dealer.sales')->with('success', 'Satış kaydedildi. Onay sonrası komisyonunuz hesabınıza eklenecektir.');
    }

    /**
     * Payout requests list
     */
    public function payouts()
    {
        $user = auth()->user();
        
        $payouts = PayoutRequest::where('dealer_id', $user->id)
            ->latest()
            ->paginate(15);

        $availableBalance = Commission::where('dealer_id', $user->id)
            ->where('status', 'approved')
            ->sum('commission_amount');

        $pendingPayouts = PayoutRequest::where('dealer_id', $user->id)
            ->where('status', 'pending')
            ->sum('amount');

        return Inertia::render('Dealer/Payouts', [
            'payouts' => $payouts,
            'availableBalance' => $availableBalance - $pendingPayouts,
            'minimumPayout' => PayoutRequest::MINIMUM_PAYOUT,
        ]);
    }

    /**
     * Request a payout
     */
    public function requestPayout(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:' . PayoutRequest::MINIMUM_PAYOUT,
            'iban' => 'required|string|max:34',
            'account_holder' => 'required|string|max:255',
        ]);

        $user = auth()->user();

        // Check available balance
        $availableBalance = Commission::where('dealer_id', $user->id)
            ->where('status', 'approved')
            ->sum('commission_amount');

        $pendingPayouts = PayoutRequest::where('dealer_id', $user->id)
            ->where('status', 'pending')
            ->sum('amount');

        $actualBalance = $availableBalance - $pendingPayouts;

        if ($validated['amount'] > $actualBalance) {
            return back()->withErrors(['amount' => 'Yetersiz bakiye. Mevcut bakiyeniz: ' . number_format($actualBalance, 2) . ' ₺']);
        }

        PayoutRequest::create([
            'dealer_id' => $user->id,
            'amount' => $validated['amount'],
            'iban' => strtoupper(str_replace(' ', '', $validated['iban'])),
            'account_holder' => $validated['account_holder'],
            'status' => 'pending',
        ]);

        return redirect()->route('dealer.payouts')->with('success', 'Ödeme talebiniz alındı. En kısa sürede işleme alınacaktır.');
    }

    /**
     * Show form to create free invitation for customer
     */
    public function createInvitation()
    {
        return Inertia::render('Dealer/CreateInvitation', [
            'eventTypes' => [
                'dugun' => 'Düğün',
                'nisan' => 'Nişan',
                'dogum_gunu' => 'Doğum Günü',
                'sunnet' => 'Sünnet',
                'kina' => 'Kına Gecesi',
                'bekarliga-veda' => 'Bekarlığa Veda',
            ],
        ]);
    }

    /**
     * Store free invitation for customer
     */
    public function storeInvitation(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:dugun,nisan,dogum_gunu,sunnet,kina,bekarliga-veda',
            'date' => 'required|date|after:today',
            'time' => 'required',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'location_name' => 'nullable|string|max:255',
            'location_address' => 'nullable|string|max:500',
            'special_message' => 'nullable|string|max:1000',
        ]);

        $user = auth()->user();

        // Generate unique slug
        $slug = \Illuminate\Support\Str::slug($validated['title']) . '-' . \Illuminate\Support\Str::random(6);

        // Create the event with dealer attribution
        $event = \App\Modules\Event\Models\Event::create([
            'user_id' => $user->id, // Dealer owns this for now, can transfer later
            'dealer_id' => $user->id,
            'is_free' => true,
            'title' => $validated['title'],
            'type' => $validated['type'],
            'slug' => strtolower($slug),
            'date' => $validated['date'],
            'time' => $validated['time'],
            'location' => [
                'name' => $validated['location_name'] ?? '',
                'address' => $validated['location_address'] ?? '',
            ],
            'special_message' => $validated['special_message'],
            'status' => 'active',
        ]);

        return redirect()->route('dealer.invitations')->with('success', 'Davetiye oluşturuldu! Link: davetlink.tr/davet/' . $event->slug);
    }

    /**
     * List dealer's created invitations
     */
    public function invitations()
    {
        $user = auth()->user();
        
        $invitations = \App\Modules\Event\Models\Event::where('dealer_id', $user->id)
            ->latest()
            ->paginate(15);

        return Inertia::render('Dealer/Invitations', [
            'invitations' => $invitations,
        ]);
    }
}
