<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog - Warner &amp; Spencer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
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

    <!-- HEADER FIXED (Tidak ikut scroll) -->
    <header class="fixed top-0 left-0 right-0 z-40 rounded-b-[2.5rem] shadow-2xl px-12 py-5 flex items-center justify-between"
            style="background-color: #f5ebd6; color: #4d0400;">
        <!-- Kiri: Nama Brand -->
        <div>
            <h1 class="font-serif-brand text-3xl font-bold tracking-widest uppercase leading-tight">
                Warner &amp; Spencer
            </h1>
            <p class="text-xs font-semibold tracking-[0.2em] uppercase opacity-75 mt-0.5">
                Tempat Pencarian Parfum Terbaik
            </p>
        </div>

        <!-- Kanan: Hello + tombol Logout di bawahnya -->
        <div class="flex flex-col items-end">
            <span class="text-sm font-semibold">
                Hello, {{ Auth::user()->username ?? Auth::user()->name }}
            </span>
            <form method="POST" action="{{ route('logout') }}" class="mt-1.5">
                @csrf
                <button type="submit"
                    class="px-5 py-1.5 rounded-full text-xs font-bold tracking-wider uppercase transition hover:opacity-90"
                    style="background-color: #4d0400; color: #f5ebd6;">
                    Logout
                </button>
            </form>
        </div>
    </header>

    <!-- KONTEN KATALOG (Scrollable, 5 kolom di PC 1920px) -->
    <main class="max-w-[1800px] mx-auto px-10 xl:px-12 pt-36 pb-20">
        @if($products->isEmpty())
            <div class="text-center py-24 opacity-80">
                <p class="text-lg font-semibold">Belum ada produk di katalog.</p>
            </div>
        @else
            <div class="grid grid-cols-5 gap-6 2xl:gap-8">
                @foreach($products as $product)
                    @php
                        $imageUrl = \Illuminate\Support\Str::startsWith($product->image, ['http://', 'https://'])
                            ? $product->image
                            : asset('images/' . $product->image);
                        $formattedPrice = 'Rp ' . number_format($product->price, 0, ',', '.');
                    @endphp

                    <!-- Kartu Produk: hanya Foto & Harga -->
                    <button type="button"
                        data-image="{{ $imageUrl }}"
                        data-description="{{ $product->description }}"
                        data-price="{{ $formattedPrice }}"
                        data-payment-url="{{ route('payment', $product->id) }}"
                        onclick="openProductModal(this)"
                        class="group w-full text-left bg-[#f5ebd6] rounded-[2rem] p-5 shadow-xl transition duration-200 hover:-translate-y-1 hover:shadow-2xl focus:outline-none">
                        <div class="w-full aspect-[4/5] bg-white rounded-[1.5rem] overflow-hidden shadow-inner">
                            <img src="{{ $imageUrl }}"
                                 alt="Foto Produk"
                                 class="w-full h-full object-cover transition duration-300 group-hover:scale-105">
                        </div>
                        <p class="mt-4 text-center text-lg font-bold tracking-wide" style="color: #4d0400;">
                            {{ $formattedPrice }}
                        </p>
                    </button>
                @endforeach
            </div>
        @endif
    </main>

    <!-- POP-UP MODAL DETAIL PRODUK -->
    <div id="productModal"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 backdrop-blur-sm p-6"
         onclick="if(event.target === this) closeProductModal()">

        <div class="relative w-full max-w-4xl rounded-[2rem] p-10 shadow-2xl border border-[#f5ebd6]/30"
             style="background-color: #6b0f0a; color: #f5ebd6;">

            <!-- Tombol Close (X) -->
            <button type="button"
                onclick="closeProductModal()"
                aria-label="Tutup"
                class="absolute top-5 right-5 w-10 h-10 rounded-full bg-[#f5ebd6] font-bold text-lg flex items-center justify-center shadow hover:opacity-90 transition"
                style="color: #4d0400;">
                &times;
            </button>

            <!-- Atas: Kiri Foto, Kanan Deskripsi -->
            <div class="flex flex-col md:flex-row gap-8 items-stretch">
                <div class="w-full md:w-[42%] aspect-[4/5] bg-white rounded-[1.75rem] overflow-hidden shadow-lg flex-shrink-0">
                    <img id="modalImage" src="" alt="Foto Produk" class="w-full h-full object-cover">
                </div>

                <div class="w-full md:w-[58%] flex flex-col justify-center py-2 pr-2">
                    <div class="max-h-80 overflow-y-auto pr-2 text-base leading-relaxed opacity-95">
                        <p id="modalDescription" class="whitespace-pre-line"></p>
                    </div>
                </div>
            </div>

            <!-- Bawah Tengah: Harga & Tombol Beli Sekarang -->
            <div class="mt-8 text-center">
                <p id="modalPrice" class="text-2xl font-bold tracking-wide mb-4"></p>
                <a id="modalBuyBtn"
                   href="#"
                   class="inline-block w-full max-w-xs py-3.5 rounded-full font-bold tracking-wider uppercase text-sm transition hover:opacity-90 shadow-lg"
                   style="background-color: #f5ebd6; color: #4d0400;">
                    Beli Sekarang
                </a>
            </div>
        </div>
    </div>

    <script>
        function openProductModal(el) {
            document.getElementById('modalImage').src = el.dataset.image;
            document.getElementById('modalDescription').textContent = el.dataset.description;
            document.getElementById('modalPrice').textContent = el.dataset.price;
            document.getElementById('modalBuyBtn').href = el.dataset.paymentUrl;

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