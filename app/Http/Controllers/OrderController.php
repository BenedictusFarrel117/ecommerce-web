<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = $request->user()
            ->orders()
            ->withCount('items')
            ->withSum('items', 'quantity')
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        $order->load('items');

        return view('orders.show', compact('order'));
    }

    /**
     * Simulate order payment and mark status as 'sudah dibayar'.
     */
    public function pay(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        if ($order->status === 'sudah dibayar') {
            return redirect()
                ->route('orders.show', $order)
                ->with('success', 'Pesanan ini sudah dibayar.');
        }

        if ($order->status !== 'pending') {
            return back()->with('error', 'Pesanan tidak dapat dibayar.');
        }

        $data = $request->validate([
            'metode_pembayaran' => ['nullable', 'string', 'in:Transfer Bank,QRIS,E-Wallet,COD'],
        ]);

        $order->update([
            'status'            => 'sudah dibayar',
            'metode_pembayaran' => $data['metode_pembayaran'] ?? 'Transfer Bank',
            'paid_at'           => now(),
        ]);

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Pembayaran berhasil! Status pesanan berubah menjadi sudah dibayar.');
    }
}
