<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Warner &amp; Spencer &ndash; Tempat Pencarian Parfum Terbaik</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:700,800|figtree:400,500,600,700&display=swap"
        rel="stylesheet" />

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="font-sans antialiased min-h-screen flex flex-col justify-between items-center px-4 py-8"
    style="background-color: #4d0400; color: #f5ebd6;">
    <!-- Tengah: Header Brand + Slot Form menyatu -->
    <div class="w-full flex flex-col items-center my-auto">
        <!-- Header Brand -->
        <div class="text-center mb-8">
            <a href="/" class="block">
                <h1 class="text-4xl sm:text-5xl font-extrabold tracking-widest uppercase"
                    style="font-family: 'Playfair Display', Georgia, serif; color: #f5ebd6;">
                    WARNER &amp; SPENCER
                </h1>
                <p class="mt-2 text-xs sm:text-sm font-semibold tracking-[0.25em] uppercase" style="color: #f5ebd6;">
                    TEMPAT PENCARIAN PARFUM TERBAIK
                </p>
            </a>
        </div>

        <!-- Slot Form -->
        <div class="w-full max-w-md">
            {{ $slot }}
        </div>
    </div>

    <!-- Footer -->
    <footer class="mt-8 mb-2 text-xs tracking-[0.2em] uppercase" style="color: #f5ebd6;">
        WWW.WARNERSPENCER.COM
    </footer>
</body>

</html>