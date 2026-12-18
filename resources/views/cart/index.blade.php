@extends('layouts.transaksi')
@section('title', 'Keranjang')

@section('content')
<h2 class="font-serif-brand text-3xl font-bold mb-6">Keranjang Belanja</h2>

@if ($carts->isEmpty())
    <div class="rounded-[2rem] p-8 text-center" style="background-color:#f5ebd6;color:#4d0400;">
        <p class="font-semibold mb-4">Keranjang masih kosong.</p>
        <a href="{{ route('katalog') }}" class="inline-block px-6 py-2.5 rounded-full font-bold uppercase text-sm"
           style="background-color:#4d0400;color:#f5ebd6;">Lihat Katalog</a>
    </div>
@else
    <div class="rounded-[2rem] p-6 shadow-xl overflow-x-auto" style="background-color:#f5ebd6;color:#4d0400;">
        <table class="w-full text-left">
            <thead>
                <tr class="text-xs uppercase tracking-wider opacity-70">
                    <th class="py-2">Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($carts as $cart)
                    <tr class="border-t border-[#4d0400]/20">
                        <td class="py-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ $cart->gambar_url }}" alt="{{ $cart->nama_produk }}" class="w-14 h-16 object-cover rounded-xl bg-white">
                                <span class="font-semibold">{{ $cart->nama_produk }}</span>
                            </div>
                        </td>
                        <td>Rp {{ number_format($cart->product->price, 0, ',', '.') }}</td>
                        <td>
                            <form method="POST" action="{{ route('cart.update', $cart) }}" class="flex gap-2 items-center">
                                @csrf @method('PATCH')
                                <input type="number" name="quantity" value="{{ $cart->quantity }}" min="1" max="{{ $cart->product->stock }}"
                                       onchange="this.form.submit()"
                                       class="w-16 rounded-lg border border-[#4d0400]/40 px-2 py-1 bg-white">
                                <button type="submit" class="px-3 py-1 rounded-full text-xs font-bold uppercase"
                                        style="background-color:#4d0400;color:#f5ebd6;">Ubah</button>
                            </form>
                        </td>
                        <td class="font-semibold">Rp {{ number_format($cart->subtotal, 0, ',', '.') }}</td>
                        <td>
                            <form method="POST" action="{{ route('cart.destroy', $cart) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-3 py-1 rounded-full text-xs font-bold uppercase border border-[#4d0400]">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="border-t-2 border-[#4d0400]/40 font-bold text-lg">
                    <td class="py-3" colspan="3">Total ({{ $carts->sum('quantity') }} barang)</td>
                    <td colspan="2">Rp {{ number_format($total, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
    <div class="mt-6">
        <a href="{{ route('checkout.index') }}" class="inline-block px-8 py-3 rounded-full font-bold tracking-wider uppercase text-sm shadow-lg"
           style="background-color:#f5ebd6;color:#4d0400;">Lanjut ke Checkout</a>
    </div>
@endif
@endsection
