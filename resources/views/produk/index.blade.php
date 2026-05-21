<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Daftar Produk</title>
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                /*! tailwindcss v4.0.7 | MIT License | https://tailwindcss.com */
            </style>
        @endif
    </head>
    <body class="bg-slate-50 text-slate-900 min-h-screen">
        <div class="min-h-screen bg-gradient-to-br from-slate-50 via-slate-100 to-sky-50 py-10">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <section class="rounded-[2rem] border border-slate-200 bg-white/90 p-8 shadow-xl shadow-slate-200/60 backdrop-blur-xl">
                    <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                        <div class="max-w-2xl">
                            <p class="text-sm font-semibold uppercase tracking-[0.35em] text-slate-500">Toko Katalog Alifandra </p>
                            <h1 class="mt-4 text-4xl font-semibold tracking-tight text-slate-900 sm:text-5xl">Selamat datang </h1>
                            <p class="mt-4 text-base leading-7 text-slate-600">Lihat daftar produk yang tersedia lengkap dengan kategori, harga, dan jumlah stok. Pilih produk yang paling cocok untuk kebutuhan Anda.</p>
                        </div>
                        <div class="rounded-3xl bg-slate-900 px-6 py-4 text-white shadow-lg shadow-slate-900/10">
                            <p class="text-sm uppercase tracking-[0.35em] text-slate-400">Total Produk</p>
                            <p class="mt-2 text-3xl font-semibold">{{ count($daftarProduk) }}</p>
                            <p class="mt-1 text-sm text-slate-300">Ketersediaan produk terbaru.</p>
                        </div>
                    </div>
                </section>

                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($daftarProduk as $produk)
                        <article class="group overflow-hidden rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                            <div class="flex items-center justify-between gap-3">
                                <span class="inline-flex rounded-full bg-sky-50 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-sky-700">{{ $produk['Kategori'] }}</span>
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium uppercase tracking-[0.18em] text-slate-600">Stok {{ $produk['Stok'] }}</span>
                            </div>

                            <h2 class="mt-6 text-2xl font-semibold text-slate-900 transition-colors duration-300 group-hover:text-sky-700">{{ $produk['Nama'] }}</h2>
                            <p class="mt-4 text-sm leading-6 text-slate-600">Produk berkualitas dengan ketersediaan stok yang selalu terupdate. Ideal untuk penggunaan sehari-hari maupun kebutuhan spesial.</p>

                            <div class="mt-6 flex items-center justify-between gap-3 text-sm text-slate-500">
                                <div>
                                    <p class="text-xs uppercase tracking-[0.25em] text-slate-400">Harga</p>
                                    <p class="mt-1 text-lg font-semibold text-slate-900">Rp{{ number_format($produk['harga'], 0, ',', '.') }}</p>
                                </div>
                                <a href="#" class="inline-flex items-center rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700">Lihat Detail</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </body>
</html>
