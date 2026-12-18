<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Warner & Spencer – Tempat Pencarian Parfum Terbaik')</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}" />
</head>

<body class="@yield('body_class', 'home-body')">
    <div class="container">
        <header class="home-header" style="display: flex; justify-content: space-between; align-items: center;">
            <p>&copy; 2026 Warner &amp; Spencer</p>
            <nav style="display: flex; gap: 18px; align-items: center;">
                <a href="{{ url('/') }}" style="color: #f5ebd6; text-decoration: none; font-weight: 600;">Beranda</a>
                <a href="{{ url('/katalog') }}" style="color: #f5ebd6; text-decoration: none; font-weight: 600;">Katalog</a>
                @guest
                    <a href="{{ route('login') }}" style="color: #f5ebd6; text-decoration: none; font-weight: 600;">Login</a>
                    <a href="{{ route('register') }}" style="color: #f5ebd6; text-decoration: none; font-weight: 600;">Register</a>
                @else
                    <a href="{{ route('cart.index') }}" style="color: #f5ebd6; text-decoration: none; font-weight: 600;">Keranjang</a>
                    <a href="{{ route('orders.index') }}" style="color: #f5ebd6; text-decoration: none; font-weight: 600;">Pesanan</a>
                    <span style="color: #f5ebd6; opacity: 0.85;">Halo, {{ Auth::user()->username ?? Auth::user()->name }}</span>
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ url('/admin/products') }}" style="color: #fbbf24; text-decoration: none; font-weight: 600;">Kelola Produk</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" style="display: inline; margin: 0;">
                        @csrf
                        <button type="submit"
                            style="cursor: pointer; background-color: #f5ebd6; color: #4d0400; border: none; padding: 6px 14px; border-radius: 9999px; font-weight: 700; font-size: 0.85rem;">Logout</button>
                    </form>
                @endguest
            </nav>
        </header>

        @yield('content')

        <footer class="home-footer">
            <p>WWW.WARNERSPENCER.COM</p>
        </footer>
    </div>
</body>

</html>
