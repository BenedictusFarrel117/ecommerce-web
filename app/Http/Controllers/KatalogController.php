<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KatalogController extends Controller
{
    /**
     * Display the product catalog page.
     */
    public function index(): View
    {
        $products = Product::orderBy('id')->get();

        return view('katalog', compact('products'));
    }

    /**
     * Add requested product quantity to cart and proceed directly to checkout.
     */
    public function payment(Request $request, Product $product): RedirectResponse
    {
        $qty = max(1, (int) $request->integer('quantity', 1));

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

        return redirect()->route('checkout.index');
    }
}
