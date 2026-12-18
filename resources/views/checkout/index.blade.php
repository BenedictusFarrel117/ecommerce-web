@extends('layouts.transaksi')
@section('title', 'Checkout')

@section('content')
<h2 class="font-serif-brand text-3xl font-bold mb-6">Checkout</h2>

<div class="grid md:grid-cols-2 gap-6">
    <div class="rounded-[2rem] p-6 shadow-xl" style="background-color:#f5ebd6;color:#4d0400;">
        <h3 class="font-bold uppercase tracking-wider text-sm mb-4">Ringkasan Pesanan</h3>
        @foreach ($carts as $cart)
            <div class="flex justify-between items-center gap-3 py-2 border-b border-[#4d0400]/20">
                <div>
                    <p class="font-semibold">{{ $cart->nama_produk }}</p>
                    <form method="POST" action="{{ route('cart.update', $cart) }}" class="flex items-center gap-2 mt-1">
                        @csrf @method('PATCH')
                        <span class="text-xs opacity-75">Jumlah:</span>
                        <input type="number" name="quantity" value="{{ $cart->quantity }}" min="1" max="{{ $cart->product->stock }}"
                               onchange="this.form.submit()"
                               class="w-16 rounded-lg border border-[#4d0400]/40 px-2 py-0.5 text-sm bg-white">
                        <button type="submit" class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase"
                                style="background-color:#4d0400;color:#f5ebd6;">Ubah</button>
                    </form>
                </div>
                <span class="font-semibold">Rp {{ number_format($cart->subtotal, 0, ',', '.') }}</span>
            </div>
        @endforeach
        <div class="flex justify-between pt-4 text-lg font-bold">
            <span>Total ({{ $carts->sum('quantity') }} barang)</span>
            <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
        </div>
    </div>

    <form method="POST" action="{{ route('checkout.store') }}" class="rounded-[2rem] p-6 shadow-xl space-y-3"
          style="background-color:#f5ebd6;color:#4d0400;">
        @csrf
        <h3 class="font-bold uppercase tracking-wider text-sm mb-2">Data Pengiriman</h3>

        <div>
            <label class="block text-sm font-semibold mb-1" for="nama_penerima">Nama Penerima</label>
            <input id="nama_penerima" name="nama_penerima" required value="{{ old('nama_penerima', auth()->user()->name) }}"
                   class="w-full rounded-lg border border-[#4d0400]/40 px-3 py-2 bg-white">
            @error('nama_penerima')<p class="text-sm text-red-700 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1" for="no_telepon">No. Telepon</label>
            <input id="no_telepon" name="no_telepon" required value="{{ old('no_telepon') }}"
                   class="w-full rounded-lg border border-[#4d0400]/40 px-3 py-2 bg-white">
            @error('no_telepon')<p class="text-sm text-red-700 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1" for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" rows="3" required
                      class="w-full rounded-lg border border-[#4d0400]/40 px-3 py-2 bg-white">{{ old('alamat') }}</textarea>
            @error('alamat')<p class="text-sm text-red-700 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1" for="catatan">Catatan (opsional)</label>
            <textarea id="catatan" name="catatan" rows="2"
                      class="w-full rounded-lg border border-[#4d0400]/40 px-3 py-2 bg-white">{{ old('catatan') }}</textarea>
        </div>

        <button type="submit" class="w-full py-3 rounded-full font-bold tracking-wider uppercase text-sm shadow-lg"
                style="background-color:#4d0400;color:#f5ebd6;">Buat Pesanan &amp; Lanjut Bayar</button>
    </form>
</div>
@endsection
