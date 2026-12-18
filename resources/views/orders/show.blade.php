@extends('layouts.main')
@section('title', 'Pesanan ' . $order->kode . ' – Warner & Spencer')
@section('body_class', 'katalog-body')

@section('content')
<link rel="stylesheet" href="{{ asset('css/transaksi.css') }}">
<div class="trx-wrap">
    <h1>Pesanan {{ $order->kode }}</h1>
    @include('partials.trx-alert')

    <div class="trx-box">
        <p><span class="trx-badge">{{ $order->status }}</span> · {{ $order->created_at->format('d/m/Y H:i') }}</p>
        <p style="margin-top:12px"><strong>{{ $order->nama_penerima }}</strong> ({{ $order->no_telepon }})</p>
        <p>{{ $order->alamat }}</p>
        @if ($order->catatan)<p>Catatan: {{ $order->catatan }}</p>@endif
    </div>

    <div class="trx-box">
        <table class="trx-table">
            <thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr></thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->nama_produk }}</td>
                        <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot><tr><td colspan="3">Total</td><td>Rp {{ number_format($order->total, 0, ',', '.') }}</td></tr></tfoot>
        </table>
    </div>
    <a href="{{ route('orders.index') }}" class="trx-btn">Kembali</a>
</div>
@endsection
