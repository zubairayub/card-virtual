<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(CartService $cart)
    {
        return view('cart.index', [
            'items' => $cart->items(),
            'subtotal' => $cart->subtotal(),
            'tax' => $cart->tax(),
            'total' => $cart->total(),
        ]);
    }

    public function update(Request $request, Cart $cart, CartService $service)
    {
        $data = $request->validate([
            'quantity' => 'required|integer|min:1|max:99',
        ]);

        $service->update($cart, $data);

        return back()->with('success', 'Cart updated.');
    }

    public function remove(Cart $cart, CartService $service)
    {
        $service->remove($cart);

        return back()->with('success', 'Item removed from cart.');
    }

    public function clear(CartService $service)
    {
        $service->clear();

        return redirect()->route('cart.index')->with('success', 'Cart cleared.');
    }

    public function count(CartService $cart)
    {
        return response()->json(['count' => $cart->count()]);
    }
}
