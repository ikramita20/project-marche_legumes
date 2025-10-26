<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function show()
    {
        $cartItems = session('cart', []);
        
        if (empty($cartItems)) {
            return redirect()->route('cart.index')
                ->with('error', 'Votre panier est vide');
        }

        return view('checkout', [
            'cartItems' => $cartItems,
            'subtotal' => $this->calculateSubtotal($cartItems),
            'deliveryFee' => $this->calculateDeliveryFee($cartItems),
            'total' => $this->calculateTotal($cartItems)
        ]);
    }

    public function process(Request $request)
    {
        $validated = $this->validateCheckoutRequest($request);
        $cartItems = session('cart', []);

        $order = $this->createOrder($validated, $cartItems);
        $this->createOrderItems($order, $cartItems);

        session()->forget('cart');

        return redirect()->route('checkout.confirmation', $order->id);
    }

    public function confirmation($orderId)
{
    $order = \App\Models\Order::with('items.product')->findOrFail($orderId);
    
    // Pas besoin de décoder puisque customer_info est déjà casté en array
    $customerInfo = $order->customer_info;

    return view('checkout.confirmation', [
        'order' => $order,
        'customerInfo' => $customerInfo, // Envoyez directement le tableau
        'cartItems' => $order->items->map(function($item) {
            return [
                'name' => $item->product->name,
                'price' => $item->price,
                'quantity' => $item->quantity,
                'image' => $item->product->image
            ];
        }),
        'subtotal' => $order->subtotal,
        'total' => $order->total
    ]);
}

    // Méthodes privées helpers
    private function validateCheckoutRequest(Request $request)
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
            'notes' => 'nullable|string|max:500'
        ]);
    }

    private function createOrder(array $data, array $cartItems)
    {
        return Order::create([
            'user_id' => auth()->id(),
            'status' => 'en attente',
            'subtotal' => $this->calculateSubtotal($cartItems),
            'delivery_fee' => $this->calculateDeliveryFee($cartItems),
            'total' => $this->calculateTotal($cartItems),
            'shipping_address' => $data['address'],
            'shipping_city' => $data['city'],
            'shipping_postal_code' => $data['postal_code'],
            'customer_info' => [
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone']
            ],
            'notes' => $data['notes']
        ]);
    }

    private function createOrderItems(Order $order, array $cartItems)
    {
        foreach ($cartItems as $id => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $id,
                'quantity' => $item['quantity'],
                'price' => $item['price']
            ]);
        }
    }

    private function formatOrderItems(Order $order)
    {
        return $order->items->map(function($item) {
            return [
                'name' => $item->product->name,
                'price' => $item->price,
                'quantity' => $item->quantity,
                'image' => $item->product->image
            ];
        });
    }

    private function calculateSubtotal(array $cartItems)
    {
        return array_reduce($cartItems, fn($carry, $item) => 
            $carry + ($item['price'] * $item['quantity']), 0);
    }

    private function calculateDeliveryFee(array $cartItems)
    {
        return $this->calculateSubtotal($cartItems) >= 30 ? 0 : 5.90;
    }

    private function calculateTotal(array $cartItems)
    {
        return $this->calculateSubtotal($cartItems) + $this->calculateDeliveryFee($cartItems);
    }
}