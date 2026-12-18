@extends('layouts.main')
@section('title', 'Riwayat Pesanan – Warner & Spencer')
@section('body_class', 'katalog-body')

@section('content')
<link rel="stylesheet" href="{{ asset('css/transaksi.css') }}">
<div class="trx-wrap">
    <h1>Riwayat Pesanan</h1>
    @include('partials.trx-alert')

    @if ($orders->isEmpty())
        <div class="trx-box"><p>Belum ada pesanan.</p></div>
    @else
        <div class="trx-box">
            <table class="trx-table">
                <thead>
                    <tr><th>Kode</th><th>Tanggal</th><th>Item</th><th>Total</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td>{{ $order->kode }}</td>
                            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $order->items_count }}</td>
                            <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                            <td><span class="trx-badge">{{ $order->status }}</span></td>
                            <td><a class="trx-btn" href="{{ route('orders.show', $order) }}">Detail</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
