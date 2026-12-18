<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $carts = $request->user()->carts()->with('product')->latest()->get();
        $total = $carts->sum(fn (Cart $c) => $c->subtotal);

        return view('cart.index', compact('carts', 'total'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity'   => ['nullable', 'integer', 'min:1'],
        ]);

        $product = Product::findOrFail($data['product_id']);
        $qty = $data['quantity'] ?? 1;

        $cart = Cart::firstOrNew([
            'user_id'    => $request->user()->id,
            'product_id' => $product->id,
        ]);
        $newQty = ($cart->exists ? $cart->quantity : 0) + $qty;

        if ($newQty > $product->stock) {
            return back()->with('error', "Stok {$product->nama_produk} hanya tersisa {$product->stock}.");
        }

        $cart->quantity = $newQty;
        $cart->save();

        return redirect()->route('cart.index')->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, Cart $cart): RedirectResponse
    {
        abort_unless($cart->user_id === $request->user()->id, 403);

        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1']]);

        if ($data['quantity'] > $cart->product->stock) {
            return back()->with('error', "Stok {$cart->nama_produk} hanya tersisa {$cart->product->stock}.");
        }

        $cart->update(['quantity' => $data['quantity']]);

        return back()->with('success', 'Jumlah diperbarui.');
    }

    public function destroy(Request $request, Cart $cart): RedirectResponse
    {
        abort_unless($cart->user_id === $request->user()->id, 403);

        $cart->delete();

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}
