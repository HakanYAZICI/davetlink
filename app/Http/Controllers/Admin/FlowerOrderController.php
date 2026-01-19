<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Gift\Models\FlowerOrder;
use Illuminate\Http\Request;

class FlowerOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = FlowerOrder::with(['event', 'items.product'])
            ->latest();
        
        if ($request->status) {
            $query->where('order_status', $request->status);
        }
        
        if ($request->payment_status) {
            $query->where('payment_status', $request->payment_status);
        }
        
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('order_number', 'like', '%' . $request->search . '%')
                  ->orWhere('recipient_name', 'like', '%' . $request->search . '%')
                  ->orWhere('recipient_phone', 'like', '%' . $request->search . '%');
            });
        }
        
        $orders = $query->paginate(20);
        
        return \Inertia\Inertia::render('Admin/FlowerOrders/Index', [
            'orders' => $orders,
            'filters' => $request->only(['status', 'payment_status', 'search']),
        ]);
    }

    public function show($id)
    {
        $order = FlowerOrder::with(['event', 'items.product'])->findOrFail($id);
        
        return \Inertia\Inertia::render('Admin/FlowerOrders/Show', [
            'order' => $order,
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $order = FlowerOrder::findOrFail($id);
        
        $validated = $request->validate([
            'order_status' => 'required|in:pending,confirmed,preparing,shipped,delivered,cancelled',
            'admin_notes' => 'nullable|string',
        ]);
        
        $order->update($validated);
        
        return redirect()->back()->with('success', 'Sipariş durumu güncellendi');
    }
}
