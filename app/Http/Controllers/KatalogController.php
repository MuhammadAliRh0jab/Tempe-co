<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class KatalogController extends Controller
{
    public function index() {
        $data = Product::latest()->get();
        return view('admin.katalog-list', compact('data'));
    }

    public function addKatalog() {
        return view('admin.add-katalog');
    }

    public function saveKatalog(Request $request) {
        $validated = $request->validate([
            'image' => 'required|image|mimes:webp,jpeg,png,jpg,gif,svg|max:2048',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->extension();
            $image->move(public_path('img'), $imageName);
            $validated['image'] = $imageName;
        }

        Product::create($validated);

        return redirect()->route('admin.katalog')->with('success', 'Produk berhasil ditambahkan ke katalog.');
    }

    public function editKatalog($id) {
        $data = Product::findOrFail($id);
        return view('admin.edit-katalog', compact('data'));
    }

    public function updateKatalog(Request $request) {
        $validated = $request->validate([
            'id' => 'required|exists:products,id',
            'image' => 'nullable|image|mimes:webp,jpeg,png,jpg,gif,svg|max:2048',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
        ]);

        $product = Product::findOrFail($request->id);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($product->image && File::exists(public_path('img/' . $product->image))) {
                File::delete(public_path('img/' . $product->image));
            }

            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->extension();
            $image->move(public_path('img'), $imageName);
            $validated['image'] = $imageName;
        }

        $product->update($validated);

        return redirect()->route('admin.katalog')->with('success', 'Katalog berhasil diperbarui.');
    }

    public function deleteKatalog($id) {
        $product = Product::findOrFail($id);
        
        // Check if product is in any active order
        $existsInOrders = OrderProduct::where('product_id', $id)->exists();
        if ($existsInOrders) {
            return redirect()->back()->with('error', 'Produk tidak dapat dihapus karena sudah ada dalam riwayat pesanan.');
        }

        if ($product->image && File::exists(public_path('img/' . $product->image))) {
            File::delete(public_path('img/' . $product->image));
        }
        
        $product->delete();
    
        return redirect()->back()->with('success', 'Produk berhasil dihapus dari katalog.');
    }
    
    public function deleteorder($id) {
        $order = Order::findOrFail($id);
        $order->delete();
        return redirect()->back()->with('success', 'Pesanan berhasil dihapus.');
    }
}
