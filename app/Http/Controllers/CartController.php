<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        $discount = session()->get('cart_discount', 0);
        $coupon = session()->get('cart_coupon', null);
        $finalTotal = $total - ($total * $discount / 100);

        return view('cart.index', compact('cart', 'total', 'discount', 'coupon', 'finalTotal'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:menu_items,id',
            'quantity' => 'required|integer|min:1|max:10'
        ]);

        $item = MenuItem::findOrFail($request->item_id);
        $cart = session()->get('cart', []);

        if (isset($cart[$item->id])) {
            $cart[$item->id]['quantity'] += $request->quantity;
        } else {
            $cart[$item->id] = [
                'id' => $item->id,
                'name' => $item->name,
                'price' => $item->price,
                'image' => $item->image,
                'canteen' => $item->canteen->name ?? 'Campus Bites',
                'quantity' => $request->quantity
            ];
        }

        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'message' => $item->name . ' added to cart!',
            'cart_count' => array_sum(array_column($cart, 'quantity'))
        ]);
    }

    public function update(Request $request)
    {
        $request->validate(['item_id' => 'required', 'quantity' => 'required|integer|min:0']);
        $cart = session()->get('cart', []);

        if ($request->quantity == 0) {
            unset($cart[$request->item_id]);
        } else {
            $cart[$request->item_id]['quantity'] = $request->quantity;
        }

        session()->put('cart', $cart);
        return redirect()->route('cart.index')->with('success', 'Cart updated!');
    }

    public function remove(Request $request)
    {
        $cart = session()->get('cart', []);
        unset($cart[$request->item_id]);
        session()->put('cart', $cart);
        return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
    }

    public function clear()
    {
        session()->forget(['cart', 'cart_discount', 'cart_coupon']);
        return redirect()->route('cart.index')->with('success', 'Cart cleared.');
    }

    public function applyCoupon(Request $request)
    {
        $coupons = [
            'FIRST20' => 20,
            'CAMPUS10' => 10,
            'BITES15' => 15,
            'SAVE25' => 25,
        ];

        $code = strtoupper(trim($request->coupon));

        if (isset($coupons[$code])) {
            session()->put('cart_discount', $coupons[$code]);
            session()->put('cart_coupon', $code);
            return redirect()->route('cart.index')->with('success', "Coupon applied! {$coupons[$code]}% discount.");
        }

        return redirect()->route('cart.index')->with('error', 'Invalid coupon code.');
    }
}