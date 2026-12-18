<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Warner &amp; Spencer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { background-color: #4d0400; color: #f5ebd6; font-family: 'Inter', sans-serif; }
        .font-serif-brand { font-family: 'Playfair Display', serif; }
        @media print {
            body { background-color: #ffffff !important; color: #000000 !important; }
            .no-print { display: none !important; }
            main { max-width: 100% !important; padding: 0 !important; margin: 0 !important; }
        }
    </style>
</head>
<body class="min-h-screen antialiased">
    <header class="no-print fixed top-0 left-0 right-0 z-40 rounded-b-[2.5rem] shadow-2xl px-6 md:px-12 py-5 flex items-center justify-between"
            style="background-color: #f5ebd6; color: #4d0400;">
        <a href="{{ route('katalog') }}">
            <h1 class="font-serif-brand text-2xl md:text-3xl font-bold tracking-widest uppercase leading-tight">Warner &amp; Spencer</h1>
        </a>
        <div class="flex flex-col items-end">
            <div class="flex gap-4 text-xs font-bold tracking-wider uppercase">
                <a href="{{ route('katalog') }}" class="hover:opacity-70">Katalog</a>
                <a href="{{ route('cart.index') }}" class="hover:opacity-70">Keranjang</a>
                <a href="{{ route('orders.index') }}" class="hover:opacity-70">Pesanan</a>
            </div>
            <span class="text-sm font-semibold mt-1">Hello, {{ Auth::user()->username ?? Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" class="mt-1">
                @csrf
                <button type="submit" class="px-5 py-1 rounded-full text-xs font-bold tracking-wider uppercase hover:opacity-90"
                        style="background-color: #4d0400; color: #f5ebd6;">Logout</button>
            </form>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-6 pt-40 pb-20">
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
