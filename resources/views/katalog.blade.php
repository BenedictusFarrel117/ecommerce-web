<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog - Warner &amp; Spencer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        body {
            background-color: #4d0400;
            color: #f5ebd6;
            font-family: 'Inter', sans-serif;
        }

        .font-serif-brand {
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>

<body class="min-h-screen antialiased">

    @php
        $cartCount = Auth::check() ? Auth::user()->carts()->sum('quantity') : 0;
    @endphp

    <!-- HEADER FIXED -->
    <header class="fixed top-0 left-0 right-0 z-40 rounded-b-[2.5rem] shadow-2xl px-6 md:px-12 py-4 sm:py-5"
        style="background-color: #f5ebd6; color: #4d0400;">
        <div class="flex items-center justify-between gap-4">
            <div>
                <a href="{{ url('/') }}">
                    <h1
                        class="font-serif-brand text-xl sm:text-2xl md:text-3xl font-bold tracking-widest uppercase leading-tight">
                        Warner &amp; Spencer
                    </h1>
                </a>
                <p class="text-[10px] sm:text-xs font-semibold tracking-[0.2em] uppercase opacity-75 mt-0.5">
                    Tempat Pencarian Parfum Terbaik
                </p>
            </div>

            <div class="flex items-center gap-5">
                <nav class="hidden sm:flex items-center gap-2 text-xs font-bold tracking-wider uppercase">
                    <a href="{{ url('/') }}"
                        class="px-4 py-2 rounded-full border border-[#4d0400]/30 transition hover:bg-[#4d0400] hover:text-[#f5ebd6]">
                        Beranda
                    </a>

                    <a href="{{ route('cart.index') }}"
                        class="relative px-4 py-2 rounded-full border border-[#4d0400]/30 transition hover:bg-[#4d0400] hover:text-[#f5ebd6]">
                        Keranjang
                        @if($cartCount > 0)
                            <span
                                class="absolute -top-2 -right-2 min-w-[20px] h-5 px-1.5 rounded-full text-[11px] font-extrabold flex items-center justify-center shadow-md ring-2 ring-[#f5ebd6]"
                                style="background-color: #dc2626; color: #ffffff;">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>

                    <a href="{{ route('orders.index') }}"
                        class="px-4 py-2 rounded-full border border-[#4d0400]/30 transition hover:bg-[#4d0400] hover:text-[#f5ebd6]">
                        Pesanan
                    </a>
                </nav>

                <div class="hidden sm:block h-6 w-px bg-[#4d0400]/20"></div>

                <div class="flex items-center gap-4">
                    <span class="hidden sm:inline text-sm font-semibold">
                        Hello, {{ Auth::user()->username ?? Auth::user()->name }}
                    </span>
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit"
                            class="px-4 sm:px-5 py-2 rounded-full text-xs font-bold tracking-wider uppercase whitespace-nowrap transition hover:opacity-85 shadow-sm"
                            style="background-color: #4d0400; color: #f5ebd6;">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- NAVIGASI MOBILE -->
        <nav
            class="flex sm:hidden items-center justify-center gap-2 mt-3 pt-3 border-t border-[#4d0400]/15 text-[11px] font-bold tracking-wider uppercase">
            <a href="{{ url('/') }}"
                class="px-3.5 py-1.5 rounded-full border border-[#4d0400]/30 transition hover:bg-[#4d0400] hover:text-[#f5ebd6]">
                Beranda
            </a>

            <a href="{{ route('cart.index') }}"
                class="relative px-3.5 py-1.5 rounded-full border border-[#4d0400]/30 transition hover:bg-[#4d0400] hover:text-[#f5ebd6]">
                Keranjang
                @if($cartCount > 0)
                    <span
                        class="absolute -top-2 -right-2 min-w-[18px] h-[18px] px-1 rounded-full text-[10px] font-extrabold flex items-center justify-center shadow-md ring-2 ring-[#f5ebd6]"
                        style="background-color: #dc2626; color: #ffffff;">
                        {{ $cartCount }}
                    </span>
                @endif
            </a>

            <a href="{{ route('orders.index') }}"
                class="px-3.5 py-1.5 rounded-full border border-[#4d0400]/30 transition hover:bg-[#4d0400] hover:text-[#f5ebd6]">
                Pesanan
            </a>
        </nav>
    </header>

    <!-- KONTEN KATALOG -->
    <main class="max-w-[1800px] mx-auto px-6 md:px-10 xl:px-12 pt-44 sm:pt-36 pb-20">
        @if(session('success'))
            <div class="mb-6 rounded-2xl px-5 py-3 font-semibold bg-green-700/80 shadow-lg">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 rounded-2xl px-5 py-3 font-semibold bg-black/60">
                {{ session('error') }}
            </div>
        @endif

        @if($products->isEmpty())
            <div class="text-center py-24 opacity-80">
                <p class="text-lg font-semibold">Belum ada produk di katalog.</p>
            </div>
        @else
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-6 2xl:gap-8">
                @foreach($products as $product)
                    @php
                        $imageUrl = $product->gambar_url;
                        $formattedPrice = 'Rp ' . number_format($product->price, 0, ',', '.');
                        $productName = $product->nama_produk;
                        $productDescription = $product->deskripsi_singkat;
                    @endphp

                    <button type="button" data-product-id="{{ $product->id }}" data-name="{{ $productName }}"
                        data-image="{{ $imageUrl }}" data-description="{{ $productDescription }}"
                        data-price="{{ $formattedPrice }}" data-stock="{{ $product->stock }}"
                        data-payment-url="{{ route('payment', $product->id) }}" onclick="openProductModal(this)"
                        class="group w-full h-full flex flex-col justify-between text-center bg-[#f5ebd6] rounded-[2rem] p-5 shadow-xl transition duration-200 hover:-translate-y-1 hover:shadow-2xl focus:outline-none">

                        <div class="w-full aspect-[4/5] shrink-0 bg-white rounded-[1.5rem] overflow-hidden shadow-inner">
                            <img src="{{ $imageUrl }}" alt="{{ $productName }}"
                                class="w-full h-full object-cover transition duration-300 group-hover:scale-105">
                        </div>

                        <div class="mt-4 flex flex-col items-center justify-between flex-1 w-full">
                            <div class="min-h-[3rem] flex items-center justify-center">
                                <p class="font-serif-brand text-base md:text-[1.1rem] font-bold leading-snug line-clamp-2"
                                    style="color: #4d0400;">
                                    {{ $productName }}
                                </p>
                            </div>

                            <div class="w-full mt-2.5 pt-2.5 border-t border-[#4d0400]/15">
                                <p class="text-base md:text-lg font-extrabold tracking-wide" style="color: #855210;">
                                    {{ $formattedPrice }}
                                </p>
                            </div>
                        </div>
                    </button>
                @endforeach
            </div>
        @endif
    </main>

    <!-- POP-UP MODAL DETAIL PRODUK -->
    <div id="productModal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 backdrop-blur-sm p-4 sm:p-6"
        onclick="if(event.target === this) closeProductModal()">

        <div class="relative w-full max-w-4xl max-h-[90vh] overflow-y-auto rounded-[2rem] p-6 sm:p-8 md:p-10 shadow-2xl border border-[#f5ebd6]/30"
            style="background-color: #6b0f0a; color: #f5ebd6;">

            <button type="button" onclick="closeProductModal()" aria-label="Tutup"
                class="absolute top-4 right-4 sm:top-5 sm:right-5 z-10 w-10 h-10 rounded-full bg-[#f5ebd6] font-bold text-lg flex items-center justify-center shadow hover:opacity-90 transition"
                style="color: #4d0400;">
                &times;
            </button>

            <div class="flex flex-col md:flex-row gap-8 items-stretch">
                <div
                    class="w-full md:w-[42%] aspect-[4/5] bg-white rounded-[1.75rem] overflow-hidden shadow-lg flex-shrink-0">
                    <img id="modalImage" src="" alt="Foto Produk" class="w-full h-full object-cover">
                </div>

                <div class="w-full md:w-[58%] flex flex-col justify-center py-2 pr-2 md:pr-6">
                    <h2 id="modalName" class="text-2xl md:text-4xl font-extrabold tracking-tight leading-tight mb-4">
                    </h2>

                    <div class="max-h-72 overflow-y-auto pr-2 text-base leading-relaxed opacity-95">
                        <p id="modalDescription" class="whitespace-pre-line"></p>
                    </div>
                </div>
            </div>

            <div class="mt-8 text-center">
                <p id="modalPrice" class="text-2xl font-bold tracking-wide mb-3"></p>
                <div class="flex items-center justify-center gap-3 mb-4">
                    <label for="modalQty" class="text-sm font-semibold">Jumlah:</label>
                    <input type="number" id="modalQty" value="1" min="1" max="1" oninput="syncModalQuantity()"
                        class="w-20 text-center rounded-lg px-2 py-1.5 font-bold bg-[#f5ebd6] disabled:opacity-50 disabled:cursor-not-allowed"
                        style="color: #4d0400;">
                    <span id="modalStockText" class="text-xs opacity-75"></span>
                </div>
                <form id="modalBuyForm" method="POST" action="#" class="m-0">
                    @csrf
                    <input type="hidden" name="quantity" id="modalBuyQty" value="1">
                    <button id="modalBuyBtn" type="submit"
                        class="inline-block w-full max-w-xs py-3.5 rounded-full font-bold tracking-wider uppercase text-sm transition hover:opacity-90 shadow-lg disabled:opacity-40 disabled:cursor-not-allowed"
                        style="background-color: #f5ebd6; color: #4d0400;">
                        Beli Sekarang
                    </button>
                </form>
                <form method="POST" action="{{ route('cart.store') }}" class="mt-3">
                    @csrf
                    <input type="hidden" name="product_id" id="modalProductId">
                    <input type="hidden" name="quantity" id="modalCartQty" value="1">
                    <button id="modalCartBtn" type="submit"
                        class="inline-block w-full max-w-xs py-3 rounded-full font-bold tracking-wider uppercase text-sm transition hover:opacity-90 border border-[#f5ebd6] disabled:opacity-40 disabled:cursor-not-allowed">
                        + Tambah ke Keranjang
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        let currentPaymentBaseUrl = '#';

        function syncModalQuantity() {
            const qtyInput = document.getElementById('modalQty');
            const max = parseInt(qtyInput.max || '0', 10);

            if (isNaN(max) || max <= 0) {
                document.getElementById('modalCartQty').value = 0;
                document.getElementById('modalBuyQty').value = 0;
                document.getElementById('modalBuyForm').action = currentPaymentBaseUrl;
                return;
            }

            let qty = parseInt(qtyInput.value || '1', 10);
            if (isNaN(qty) || qty < 1) qty = 1;
            if (qty > max) qty = max;

            document.getElementById('modalCartQty').value = qty;
            document.getElementById('modalBuyQty').value = qty;
            document.getElementById('modalBuyForm').action = currentPaymentBaseUrl;
        }

        function openProductModal(el) {
            currentPaymentBaseUrl = el.dataset.paymentUrl;
            document.getElementById('modalProductId').value = el.dataset.productId;
            document.getElementById('modalName').textContent = el.dataset.name;
            document.getElementById('modalImage').src = el.dataset.image;
            document.getElementById('modalDescription').textContent = el.dataset.description;
            document.getElementById('modalPrice').textContent = el.dataset.price;

            const parsedStock = parseInt(el.dataset.stock, 10);
            const stock = isNaN(parsedStock) ? 0 : Math.max(0, parsedStock);
            const qtyInput = document.getElementById('modalQty');
            const buyBtn = document.getElementById('modalBuyBtn');
            const cartBtn = document.getElementById('modalCartBtn');
            const stockText = document.getElementById('modalStockText');

            if (stock <= 0) {
                qtyInput.min = '0';
                qtyInput.max = '0';
                qtyInput.value = '0';
                qtyInput.disabled = true;
                buyBtn.disabled = true;
                cartBtn.disabled = true;
                stockText.textContent = '(Stok habis)';
            } else {
                qtyInput.min = '1';
                qtyInput.max = stock;
                qtyInput.value = '1';
                qtyInput.disabled = false;
                buyBtn.disabled = false;
                cartBtn.disabled = false;
                stockText.textContent = '(Stok: ' + stock + ')';
            }

            syncModalQuantity();

            const modal = document.getElementById('productModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeProductModal() {
            const modal = document.getElementById('productModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeProductModal();
        });
    </script>
</body>

</html>