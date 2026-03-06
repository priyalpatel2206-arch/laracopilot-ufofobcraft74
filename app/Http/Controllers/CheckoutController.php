<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        $discount = session()->get('cart_discount', 0);
        $finalTotal = $total - ($total * $discount / 100);

        return view('checkout.index', compact('cart', 'total', 'discount', 'finalTotal'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'pickup_location' => 'required|string|max:255',
            'payment_method' => 'required|in:cash,online',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        $discount = session()->get('cart_discount', 0);
        $finalTotal = $total - ($total * $discount / 100);

        $order = Order::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'pickup_location' => $request->pickup_location,
            'payment_method' => $request->payment_method,
            'coupon' => session()->get('cart_coupon'),
            'discount' => $discount,
            'subtotal' => $total,
            'total' => $finalTotal,
            'status' => 'pending',
            'order_number' => 'CB-' . strtoupper(uniqid()),
        ]);

        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'menu_item_id' => $item['id'],
                'name' => $item['name'],
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'subtotal' => $item['price'] * $item['quantity'],
            ]);
        }

        session()->forget(['cart', 'cart_discount', 'cart_coupon']);

        return redirect()->route('checkout.success', $order->id);
    }

    public function success($orderId)
    {
        $order = Order::with('items')->findOrFail($orderId);
        return view('checkout.success', compact('order'));
    }
}