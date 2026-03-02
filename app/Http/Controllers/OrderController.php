<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Cart;
use App\Models\OrderProduct;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function submitCheckout(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'alamat' => 'required|string|max:500',
            'telp' => 'required|string|max:20',
        ]);

        $user = Auth::user();
        $cart = Cart::where('user_id', $user->id)->with('items.product')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('shop')->with('error', 'Keranjang Anda masih kosong.');
        }

        try {
            DB::beginTransaction();

            $total_price = $cart->items->sum(function ($item) {
                return ($item->product->price ?? 0) * $item->quantity;
            });

            $order = Order::create([
                'user_id' => $user->id,
                'name' => $request->name,
                'telp' => $request->telp,
                'alamat' => $request->alamat,
                'total_price' => $total_price,
                'status' => 'pending'
            ]);

            foreach ($cart->items as $item) {
                OrderProduct::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity
                ]);
            }

            // Clear Cart
            $cart->items()->delete();

            DB::commit();

            $whatsAppUrl = $this->generateWhatsAppUrl($order);

            return view('order-success', compact('order', 'whatsAppUrl'));

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    public function orderSuccess()
    {
        $order = Order::where('user_id', Auth::id())->latest()->first();
        if (!$order) return redirect()->route('welcome');

        $whatsAppUrl = $this->generateWhatsAppUrl($order);

        return view('order-success', compact('order', 'whatsAppUrl'));
    }

    private function generateWhatsAppUrl($order)
    {
        $message = "*Pesanan Baru Terdeteksi!*\n\n";
        $message .= "*Data Pemesan:*\n";
        $message .= "- ID Order: #{$order->id}\n";
        $message .= "- Nama: {$order->name}\n";
        $message .= "- No HP: {$order->telp}\n";
        $message .= "- Alamat: {$order->alamat}\n\n";
        $message .= "*Daftar Produk:*\n";
        
        $items = DB::table('order_products')
                    ->join('products', 'order_products.product_id', '=', 'products.id')
                    ->where('order_id', $order->id)
                    ->select('products.title', 'order_products.quantity')
                    ->get();

        foreach($items as $item) {
            $message .= "- {$item->title} ({$item->quantity}x)\n";
        }

        $message .= "\n*Total Harga: Rp. " . number_format($order->total_price, 0, ',', '.') . "*\n\n";
        $message .= "Mohon informasi penjemputan/pengiriman. Terima kasih!";

        return "https://wa.me/6287758496840?text=" . urlencode($message);
    }

    public function markOrderDone($orderId)
    {
        $order = Order::findOrFail($orderId);
        $order->update(['status' => 'done']);

        return redirect()->back()->with('success', 'Order telah diselesaikan.');
    }
}
