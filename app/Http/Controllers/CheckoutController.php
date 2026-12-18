<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $carts = $request->user()->carts()->with('product')->get();

        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        $total = $carts->sum(fn (Cart $c) => $c->subtotal);

        return view('checkout.index', compact('carts', 'total'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_penerima' => ['required', 'string', 'max:255'],
            'no_telepon'    => ['required', 'string', 'max:20'],
            'alamat'        => ['required', 'string'],
            'catatan'       => ['nullable', 'string'],
        ]);

        $user = $request->user();
        $carts = $user->carts()->get();

        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        try {
            $order = DB::transaction(function () use ($carts, $data, $user) {
                $total = 0;
                $items = [];

                foreach ($carts as $cart) {
                    $product = Product::lockForUpdate()->findOrFail($cart->product_id);

                    if ($cart->quantity > $product->stock) {
                        throw new \RuntimeException("Stok {$product->nama_produk} tidak mencukupi (sisa {$product->stock}).");
                    }

                    $subtotal = (int) $product->price * $cart->quantity;
                    $total += $subtotal;

                    $items[] = [
                        'product_id'  => $product->id,
                        'nama_produk' => $product->nama_produk,
                        'harga'       => (int) $product->price,
                        'quantity'    => $cart->quantity,
                        'subtotal'    => $subtotal,
                    ];

                    $product->decrement('stock', $cart->quantity);
                }

                $order = Order::create($data + [
                    'user_id' => $user->id,
                    'kode'    => 'ORD-' . now()->format('Ymd') . '-' . Str::upper(Str::random(5)),
                    'total'   => $total,
                    'status'  => 'pending',
                ]);

                $order->items()->createMany($items);
                $user->carts()->delete();

                return $order;
            });
        } catch (\RuntimeException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        return redirect()->route('orders.show', $order)->with('success', 'Pesanan berhasil dibuat.');
    }
}
