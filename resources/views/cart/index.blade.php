@extends('layouts.main')
@section('title', 'Keranjang – Warner & Spencer')
@section('body_class', 'katalog-body')

@section('content')
<link rel="stylesheet" href="{{ asset('css/transaksi.css') }}">
<div class="trx-wrap">
    <h1>Keranjang Belanja</h1>
    @include('partials.trx-alert')

    @if ($carts->isEmpty())
        <div class="trx-box">
            <p>Keranjang masih kosong.</p>
            <p style="margin-top:16px"><a href="{{ url('/katalog') }}" class="trx-btn">Lihat Katalog</a></p>
        </div>
    @else
        <div class="trx-box">
            <table class="trx-table">
                <thead>
                    <tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($carts as $cart)
                        <tr>
                            <td>
                                <div class="trx-prod">
                                    @if (!empty($cart->product->image))
                                        <img src="{{ asset($cart->product->image) }}" alt="{{ $cart->product->name }}">
                                    @endif
                                    <span>{{ $cart->product->name }}</span>
                                </div>
                            </td>
                            <td>Rp {{ number_format($cart->product->price, 0, ',', '.') }}</td>
                            <td>
                                <form method="POST" action="{{ route('cart.update', $cart) }}" class="trx-qty">
                                    @csrf @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $cart->quantity }}" min="1" max="{{ $cart->product->stock }}">
                                    <button class="trx-btn" type="submit">Ubah</button>
                                </form>
                            </td>
                            <td>Rp {{ number_format($cart->subtotal, 0, ',', '.') }}</td>
                            <td>
                                <form method="POST" action="{{ route('cart.destroy', $cart) }}">
                                    @csrf @method('DELETE')
                                    <button class="trx-btn trx-btn-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3">Total</td>
                        <td colspan="2">Rp {{ number_format($total, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <a href="{{ route('checkout.index') }}" class="trx-btn">Lanjut ke Checkout</a>
    @endif
</div>
@endsection
