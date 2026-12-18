<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Warner &amp; Spencer</title>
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

        @media print {
            body {
                background-color: #ffffff !important;
                color: #000000 !important;
            }

            .no-print {
                display: none !important;
            }

            main {
                max-width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }
        }
    </style>
</head>

<body class="min-h-screen antialiased">
    @php
        $cartCount = Auth::check() ? Auth::user()->carts()->sum('quantity') : 0;
    @endphp

    <header class="no-print fixed top-0 left-0 right-0 z-40 rounded-b-[2.5rem] shadow-2xl px-6 md:px-12 py-4 sm:py-5"
        style="background-color: #f5ebd6; color: #4d0400;">
        <div class="flex items-center justify-between gap-4">
            <a href="{{ route('katalog') }}">
                <h1
                    class="font-serif-brand text-xl sm:text-2xl md:text-3xl font-bold tracking-widest uppercase leading-tight">
                    Warner &amp; Spencer
                </h1>
            </a>

            <div class="flex items-center gap-5">
                <nav class="hidden sm:flex items-center gap-2 text-xs font-bold tracking-wider uppercase">
                    <a href="{{ route('katalog') }}"
                        class="px-4 py-2 rounded-full border border-[#4d0400]/30 transition hover:bg-[#4d0400] hover:text-[#f5ebd6]">
                        Katalog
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
            <a href="{{ route('katalog') }}"
                class="px-3.5 py-1.5 rounded-full border border-[#4d0400]/30 transition hover:bg-[#4d0400] hover:text-[#f5ebd6]">
                Katalog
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

    <main class="max-w-5xl mx-auto px-6 pt-44 sm:pt-36 pb-20">
        @if (session('success'))
            <div class="no-print mb-6 rounded-2xl px-5 py-3 font-semibold bg-green-700/80">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="no-print mb-6 rounded-2xl px-5 py-3 font-semibold bg-black/60">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>
</body>

</html>