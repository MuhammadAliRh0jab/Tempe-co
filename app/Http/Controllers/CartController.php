<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function cart()
    {
        $user = Auth::user();
        $cart = Cart::with('items.product')->firstOrCreate(['user_id' => $user->id]);
        $cartItems = $cart->items;

        return view('cart', compact('cart', 'cartItems', 'user'));
    }

    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);

        $cartItem = CartItem::where('cart_id', $cart->id)
                            ->where('product_id', $request->product_id)
                            ->first();

        if ($cartItem) {
            $cartItem->increment('quantity');
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $request->product_id,
                'quantity' => 1,
            ]);
        }

        return redirect()->route('chart')->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function updateQty($id, Request $request)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cartItem = CartItem::whereHas('cart', function($q) {
            $q->where('user_id', Auth::id());
        })->findOrFail($id);

        $cartItem->update(['quantity' => $request->quantity]);

        return redirect()->back()->with('success', 'Jumlah produk diperbarui.');
    }

    public function removeFromCart($id)
    {
        $cartItem = CartItem::whereHas('cart', function($q) {
            $q->where('user_id', Auth::id());
        })->findOrFail($id);
        
        $cartItem->delete();

        return redirect()->back()->with('success', 'Produk dihapus dari keranjang.');
    }
}
