<?php

namespace App\Http\Controllers;

use App\Modules\Event\Models\Event;
use App\Modules\Gift\Models\FlowerProduct;
use App\Modules\Gift\Models\FlowerOrder;
use App\Modules\Gift\Models\FlowerOrderItem;
use Illuminate\Http\Request;
use Inertia\Inertia;

class FlowerCartController extends Controller
{
    public function addToCart(Request $request, $slug)
    {
        $validated = $request->validate([
            'flower_id' => 'required|exists:flower_products,id',
            'quantity' => 'required|integer|min:1|max:10',
        ]);

        $flower = FlowerProduct::findOrFail($validated['flower_id']);
        
        $cart = session()->get('flower_cart', []);
        
        if (isset($cart[$flower->id])) {
            $cart[$flower->id]['quantity'] += $validated['quantity'];
        } else {
            $cart[$flower->id] = [
                'id' => $flower->id,
                'name' => $flower->name,
                'price' => $flower->price,
                'image_url' => $flower->image_url,
                'quantity' => $validated['quantity'],
            ];
        }
        
        session()->put('flower_cart', $cart);
        
        return back()->with('success', 'Sepete eklendi');
    }

    public function viewCart($slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();
        $cart = session()->get('flower_cart', []);
        
        $total = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });
        
        return Inertia::render('Gift/Cart', [
            'event' => $event,
            'cartItems' => array_values($cart),
            'total' => $total,
        ]);
    }

    public function updateCart(Request $request, $slug)
    {
        $validated = $request->validate([
            'flower_id' => 'required|integer',
            'quantity' => 'required|integer|min:0|max:10',
        ]);
        
        $cart = session()->get('flower_cart', []);
        
        if ($validated['quantity'] == 0) {
            unset($cart[$validated['flower_id']]);
        } else {
            if (isset($cart[$validated['flower_id']])) {
                $cart[$validated['flower_id']]['quantity'] = $validated['quantity'];
            }
        }
        
        session()->put('flower_cart', $cart);
        
        return back();
    }

    public function checkout($slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();
        $cart = session()->get('flower_cart', []);
        
        if (empty($cart)) {
            return redirect()->route('gifts.public.flower.page', $slug)
                ->with('error', 'Sepetiniz boş');
        }
        
        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
        
        return Inertia::render('Gift/Checkout', [
            'event' => $event,
            'cartItems' => array_values($cart),
            'total' => $total,
        ]);
    }

    public function placeOrder(Request $request, $slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();
        $cart = session()->get('flower_cart', []);
        
        if (empty($cart)) {
            return redirect()->route('gifts.public.flower.page', $slug)
                ->with('error', 'Sepetiniz boş');
        }
        
        $validated = $request->validate([
            'sender_name' => 'required|string|max:255',
            'recipient_name' => 'required|string|max:255',
            'recipient_phone' => 'required|string|max:20',
            'delivery_address' => 'required|string',
            'delivery_date' => 'required|date|after_or_equal:today',
            'delivery_time' => 'nullable|string',
            'message' => 'nullable|string|max:500',
        ]);
        
        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
        
        // Create order
        $order = FlowerOrder::create([
            'event_id' => $event->id,
            'sender_name' => $validated['sender_name'],
            'recipient_name' => $validated['recipient_name'],
            'recipient_phone' => $validated['recipient_phone'],
            'delivery_address' => $validated['delivery_address'],
            'delivery_date' => $validated['delivery_date'],
            'delivery_time' => $validated['delivery_time'] ?? null,
            'message' => $validated['message'] ?? null,
            'total_amount' => $total,
            'payment_status' => 'pending',
            'payment_method' => 'unknown', // Will be updated after payment
            'order_status' => 'pending',
        ]);
        
        // Create order items
        foreach ($cart as $item) {
            FlowerOrderItem::create([
                'flower_order_id' => $order->id,
                'flower_product_id' => $item['id'],
                'quantity' => $item['quantity'],
                'price_per_item' => $item['price'],
                'subtotal' => $item['price'] * $item['quantity'],
            ]);
        }
        
        // Clear cart
        session()->forget('flower_cart');
        
        // Store order ID in session for payment
        session(['flower_order_id' => $order->id]);
        
        // Redirect to payment page
        return redirect()->route('flower.payment', $slug);
    }
    
    /**
     * Show payment page for flower order
     */
    public function showPayment($slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();
        $orderId = session('flower_order_id');
        
        if (!$orderId) {
            return redirect()->route('gifts.public.flower.page', $slug)
                ->with('error', 'Sipariş bulunamadı');
        }
        
        $order = FlowerOrder::with('items.product')->findOrFail($orderId);
        
        return inertia('Gift/FlowerPayment', [
            'event' => $event,
            'order' => $order,
            'paymentToken' => session('flower_payment_token'),
        ]);
    }
    
    /**
     * Process flower order payment
     */
    public function processPayment(Request $request, $slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();
        $orderId = session('flower_order_id');
        
        if (!$orderId) {
            return redirect()->route('gifts.public.flower.page', $slug)
                ->with('error', 'Sipariş bulunamadı');
        }
        
        $order = FlowerOrder::findOrFail($orderId);
        $paymentMethod = $request->input('payment_method', 'paytr');
        
        if ($paymentMethod === 'bank_transfer') {
            $order->update(['payment_method' => 'bank_transfer']);
            session()->forget('flower_order_id');
            return redirect()->route('flower.order.success', [$slug, $order->order_number]);
        }
        
        // PayTR payment
        if ($paymentMethod === 'paytr') {
            $paytrService = app(\App\Services\PayTRService::class);
            
            $paymentData = [
                'amount' => $order->total_amount,
                'order_id' => 'FLW' . time() . rand(1000, 9999),
                'user_name' => $order->sender_name,
                'user_phone' => $order->recipient_phone,
                'email' => 'flower@davetlink.tr',
                'user_address' => $order->delivery_address,
                'items' => $order->items->map(fn($item) => [
                    'name' => $item->product->name,
                    'price' => $item->price_per_item,
                    'quantity' => $item->quantity
                ])->toArray()
            ];
            
            $result = $paytrService->createPaymentToken($paymentData);
            
            if (!$result['success']) {
                return redirect()->route('flower.payment', $slug)
                    ->with('error', $result['error'] ?? 'Ödeme hazırlanamadı.');
            }
            
            // Store payment data
            session([
                'flower_payment_token' => $result['token'],
                'flower_merchant_oid' => $result['merchant_oid']
            ]);
            
            // Create Payment record (for flower order, not package purchase)
            \App\Models\Payment::create([
                'user_id' => null, // Guest purchase
                'amount' => $order->total_amount,
                'currency' => 'TRY',
                'provider' => 'paytr',
                'status' => 'pending',
                'provider_reference' => $paymentData['order_id'],
            ]);
            
            $order->update(['payment_method' => 'paytr']);
            
            return redirect()->route('flower.payment', $slug);
        }
        
        return redirect()->route('flower.order.success', [$slug, $order->order_number]);
    }

    public function orderSuccess($slug, $orderNumber)
    {
        $event = Event::where('slug', $slug)->firstOrFail();
        $order = FlowerOrder::where('order_number', $orderNumber)->with('items.product')->firstOrFail();
        
        return Inertia::render('Gift/OrderSuccess', [
            'event' => $event,
            'order' => $order,
        ]);
    }
}
