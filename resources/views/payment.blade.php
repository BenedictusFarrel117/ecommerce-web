<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Warner &amp; Spencer</title>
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
<body class="min-h-screen flex items-center justify-center p-6 antialiased">
    <div class="w-full max-w-md rounded-[2rem] shadow-2xl p-8 text-center"
         style="background-color: #f5ebd6; color: #4d0400;">
        <p class="font-serif-brand text-sm font-bold tracking-[0.2em] uppercase opacity-75 mb-1">
            Warner &amp; Spencer
        </p>
        <h2 class="text-xl font-bold tracking-widest uppercase mb-6">
            Halaman Pembayaran
        </h2>

        <div class="bg-white/80 rounded-2xl p-5 mb-6 shadow-inner">
            <p class="text-xs font-semibold uppercase tracking-wider opacity-70 mb-1">
                Total yang harus dibayar
            </p>
            <p class="text-3xl font-bold">
                Rp {{ number_format($product->price, 0, ',', '.') }}
            </p>
        </div>

        <a href="{{ route('katalog') }}"
           class="inline-block w-full py-3 rounded-full font-bold tracking-wider uppercase text-sm transition hover:opacity-90 shadow-lg"
           style="background-color: #4d0400; color: #f5ebd6;">
            Kembali ke Katalog
        </a>
    </div>
</body>
</html>