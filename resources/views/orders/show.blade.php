@extends('layouts.transaksi')
@section('title', 'Pesanan ' . $order->kode)

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6 no-print">
    <h2 class="font-serif-brand text-3xl font-bold">
        {{ $order->status === 'sudah dibayar' ? 'Nota Pesanan' : 'Detail & Pembayaran Pesanan' }}
    </h2>
    @if ($order->status === 'sudah dibayar')
        <button type="button" onclick="window.print()"
                class="px-6 py-2.5 rounded-full font-bold uppercase text-sm shadow-lg"
                style="background-color:#f5ebd6;color:#4d0400;">
            Cetak Nota
        </button>
    @endif
</div>

@if ($order->status === 'pending')
    <div class="no-print rounded-[2rem] p-6 shadow-xl mb-6 border-2 border-[#4d0400]/20" style="background-color:#f5ebd6;color:#4d0400;">
        <h3 class="font-bold uppercase tracking-wider text-sm mb-3">Simulasi Pembayaran</h3>
        <p class="text-sm opacity-80 mb-4">
            Tekan tombol <strong>Bayar</strong> untuk mensimulasikan pembayaran. Status pesanan akan berubah menjadi
            <strong>sudah dibayar</strong> dan nota akan ditampilkan dengan tombol cetak.
        </p>
        <form method="POST" action="{{ route('orders.pay', $order) }}" class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-end">
            @csrf
            <div class="flex-1">
                <label for="metode_pembayaran" class="block text-xs font-bold uppercase tracking-wider mb-1">Metode Pembayaran</label>
                <select id="metode_pembayaran" name="metode_pembayaran"
                        class="w-full rounded-lg border border-[#4d0400]/40 px-3 py-2 bg-white font-semibold">
                    <option value="Transfer Bank">Transfer Bank </option>
                    <option value="QRIS">QRIS </option>
                    <option value="E-Wallet">E-Wallet </option>
                    <option value="COD">COD / Bayar di Tempat </option>
                </select>
            </div>
            <button type="submit"
                    class="px-8 py-2.5 rounded-full font-bold tracking-wider uppercase text-sm shadow-lg hover:opacity-90"
                    style="background-color:#15803d;color:#ffffff;">
                Bayar Sekarang
            </button>
        </form>
    </div>
@endif

<div id="nota-print-area" class="rounded-[2rem] p-6 md:p-8 shadow-xl mb-6 print:shadow-none print:border print:border-black/20"
     style="background-color:#f5ebd6;color:#4d0400;">
    <div class="flex flex-wrap justify-between items-start gap-4 pb-4 mb-4 border-b border-[#4d0400]/20">
        <div>
            <h3 class="font-serif-brand text-2xl font-bold tracking-widest uppercase">Warner &amp; Spencer</h3>
            <p class="text-xs uppercase tracking-[0.18em] opacity-75">Nota Pembelian Parfum</p>
        </div>
        <div class="text-left sm:text-right">
            <p class="font-bold text-lg">{{ $order->kode }}</p>
            <p class="text-xs opacity-75">{{ $order->created_at->format('d/m/Y H:i') }}</p>
            <span class="inline-block mt-1 px-3 py-1 rounded-full text-xs font-bold uppercase"
                  style="background-color:{{ $order->status === 'sudah dibayar' ? '#15803d' : '#4d0400' }};color:#ffffff;">
                {{ $order->status }}
            </span>
        </div>
    </div>

    <div class="grid sm:grid-cols-2 gap-4 mb-6 text-sm">
        <div>
            <p class="text-xs uppercase tracking-wider opacity-70 font-bold mb-1">Penerima</p>
            <p class="font-semibold">{{ $order->nama_penerima }} ({{ $order->no_telepon }})</p>
            <p>{{ $order->alamat }}</p>
            @if ($order->catatan)
                <p class="opacity-80 mt-1">Catatan: {{ $order->catatan }}</p>
            @endif
        </div>
        <div class="sm:text-right">
            <p class="text-xs uppercase tracking-wider opacity-70 font-bold mb-1">Info Pembayaran</p>
            @if ($order->status === 'sudah dibayar')
                <p class="font-semibold">{{ $order->metode_pembayaran ?? 'Simulasi Pembayaran' }}</p>
                <p class="text-xs opacity-80">
                    Dibayar pada {{ ($order->paid_at ?? $order->updated_at)->format('d/m/Y H:i') }}
                </p>
            @else
                <p class="opacity-80">Menunggu pembayaran</p>
            @endif
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="text-xs uppercase tracking-wider opacity-70">
                    <th class="py-2">Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr class="border-t border-[#4d0400]/20">
                        <td class="py-3 font-semibold">{{ $item->nama_produk }}</td>
                        <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="border-t-2 border-[#4d0400]/40 font-bold text-lg">
                    <td class="py-3" colspan="2">Total ({{ $order->items->sum('quantity') }} barang)</td>
                    <td>{{ $order->items->sum('quantity') }}</td>
                    <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<div class="mt-6 flex flex-wrap gap-3 no-print">
    @if ($order->status === 'sudah dibayar')
        <button type="button" onclick="window.print()"
                class="px-6 py-2.5 rounded-full font-bold uppercase text-sm shadow-lg"
                style="background-color:#f5ebd6;color:#4d0400;">
            Cetak Nota
        </button>
    @endif
    <a href="{{ route('orders.index') }}" class="inline-block px-6 py-2.5 rounded-full font-bold uppercase text-sm border border-[#f5ebd6]">
        Kembali ke Riwayat Pesanan
    </a>
</div>
@endsection
