@extends('layouts.main')
@section('title', 'Checkout – Warner & Spencer')
@section('body_class', 'katalog-body')

@section('content')
<link rel="stylesheet" href="{{ asset('css/transaksi.css') }}">
<div class="trx-wrap">
    <h1>Checkout</h1>
    @include('partials.trx-alert')

    <div class="trx-grid">
        <div class="trx-box">
            <h3>Ringkasan Pesanan</h3>
            <table class="trx-table">
                <tbody>
                    @foreach ($carts as $cart)
                        <tr>
                            <td>{{ $cart->product->name }} × {{ $cart->quantity }}</td>
                            <td style="text-align:right">Rp {{ number_format($cart->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr><td>Total</td><td style="text-align:right">Rp {{ number_format($total, 0, ',', '.') }}</td></tr>
                </tfoot>
            </table>
        </div>

        <form method="POST" action="{{ route('checkout.store') }}" class="trx-box trx-form">
            @csrf
            <h3>Data Pengiriman</h3>

            <label for="nama_penerima">Nama Penerima</label>
            <input id="nama_penerima" name="nama_penerima" value="{{ old('nama_penerima', auth()->user()->name) }}" required>
            @error('nama_penerima')<div class="trx-err">{{ $message }}</div>@enderror

            <label for="no_telepon">No. Telepon</label>
            <input id="no_telepon" name="no_telepon" value="{{ old('no_telepon') }}" required>
            @error('no_telepon')<div class="trx-err">{{ $message }}</div>@enderror

            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" rows="3" required>{{ old('alamat') }}</textarea>
            @error('alamat')<div class="trx-err">{{ $message }}</div>@enderror

            <label for="catatan">Catatan (opsional)</label>
            <textarea id="catatan" name="catatan" rows="2">{{ old('catatan') }}</textarea>

            <p style="margin-top:18px"><button class="trx-btn" type="submit">Buat Pesanan</button></p>
        </form>
    </div>
</div>
@endsection
