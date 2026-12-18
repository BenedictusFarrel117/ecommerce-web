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
        <nav style="display: flex; gap: 15px; align-items: center;">
          <a href="{{ url('/') }}">Beranda</a>
          <a href="{{ url('/katalog') }}">Katalog</a>
          @guest
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Register</a>
          @else
            <a href="{{ route('cart.index') }}">Keranjang</a>
            <a href="{{ route('orders.index') }}">Pesanan</a>
            <span>Halo, {{ Auth::user()->name }}</span>
            @if(Auth::user()->role === 'admin')
              <a href="{{ url('/admin/products') }}">Kelola Produk</a>
            @endif
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
              @csrf
              <button type="submit" style="cursor: pointer;">Logout</button>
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
