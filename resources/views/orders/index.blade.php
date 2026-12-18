@extends('layouts.transaksi')
@section('title', 'Riwayat Pesanan')

@section('content')
<h2 class="font-serif-brand text-3xl font-bold mb-6">Riwayat Pesanan</h2>

@if ($orders->isEmpty())
    <div class="rounded-[2rem] p-8 text-center font-semibold" style="background-color:#f5ebd6;color:#4d0400;">Belum ada pesanan.</div>
@else
    <div class="rounded-[2rem] p-6 shadow-xl overflow-x-auto" style="background-color:#f5ebd6;color:#4d0400;">
        <table class="w-full text-left">
            <thead>
                <tr class="text-xs uppercase tracking-wider opacity-70">
                    <th class="py-2">Kode</th><th>Tanggal</th><th>Item</th><th>Total</th><th>Status</th><th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr class="border-t border-[#4d0400]/20">
                        <td class="py-3 font-semibold">{{ $order->kode }}</td>
                        <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ (int) ($order->items_sum_quantity ?? $order->items_count) }}</td>
                        <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td><span class="px-3 py-1 rounded-full text-xs font-bold capitalize" style="background-color:{{ $order->status === 'sudah dibayar' ? '#15803d' : '#4d0400' }};color:#f5ebd6;">{{ $order->status }}</span></td>
                        <td><a href="{{ route('orders.show', $order) }}" class="underline font-semibold">Detail</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
