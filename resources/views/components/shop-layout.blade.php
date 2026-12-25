@props(['title' => null])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' · ' : '' }}{{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/jpeppies-icon.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=nunito:400,600,700,800|quicksand:600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-powder-50 font-sans text-slate-700 antialiased">
    <div class="bg-blush-100 py-2 text-center text-xs font-bold text-blush-600">
        Free delivery on orders {{ \App\Models\Product::peso(\App\Models\Order::FREE_SHIPPING_FROM) }} and up · New set prices now live
    </div>

    <header class="sticky top-0 z-30 border-b border-powder-100 bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3 sm:px-6">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center">
                <img src="{{ asset('images/jpeppies-logo.png') }}" alt="JPeppies · Peptides Cebu" width="716" height="193" class="h-10 w-auto sm:h-12">
            </a>

            <nav class="hidden items-center gap-6 text-sm font-bold text-slate-600 sm:flex" aria-label="Main">
                <a href="{{ route('home') }}" @class(['hover:text-powder-700', 'text-powder-700' => request()->routeIs('home')])>Home</a>
                <a href="{{ route('shop.index') }}" @class(['hover:text-powder-700', 'text-powder-700' => request()->routeIs('shop.*')])>Shop</a>
                <a href="{{ route('home') }}#how-to-order" class="hover:text-powder-700">How to order</a>
                <a href="{{ route('coa') }}" @class(['hover:text-powder-700', 'text-powder-700' => request()->routeIs('coa')])>COA</a>
            </nav>

            <a href="{{ route('cart.show') }}" class="relative flex items-center gap-2 rounded-full bg-powder-100 px-4 py-2 text-sm font-bold text-powder-800 hover:bg-powder-200">
                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4h2l2.4 11.2a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.5L21 8H6.2M10 21a1 1 0 1 0 0-2 1 1 0 0 0 0 2Zm8 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z"/></svg>
                Cart
                @if ($cartCount > 0)
                    <span class="flex min-w-5 items-center justify-center rounded-full bg-blush-400 px-1.5 text-xs text-white">{{ $cartCount }}</span>
                @endif
            </a>
        </div>
        <nav class="flex justify-center gap-6 border-t border-powder-100 py-2 text-sm font-bold text-slate-600 sm:hidden" aria-label="Main">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('shop.index') }}">Shop</a>
            <a href="{{ route('home') }}#how-to-order">How to order</a>
            <a href="{{ route('coa') }}">COA</a>
        </nav>
    </header>

    @if (session('status') || session('error') || $errors->has('cart'))
        <div class="mx-auto max-w-6xl px-4 pt-5 sm:px-6">
            @if (session('status'))
                <p class="rounded-2xl bg-powder-100 px-4 py-3 text-sm font-bold text-powder-800 ring-1 ring-powder-200" role="status">{{ session('status') }}</p>
            @endif
            @if (session('error') || $errors->has('cart'))
                <p class="rounded-2xl bg-blush-100 px-4 py-3 text-sm font-bold text-blush-600 ring-1 ring-blush-200" role="alert">{{ session('error') ?? $errors->first('cart') }}</p>
            @endif
        </div>
    @endif

    <main>
        {{ $slot }}
    </main>

    <footer class="mt-20 bg-white">
        <div class="mx-auto grid max-w-6xl gap-8 px-4 py-10 text-sm sm:grid-cols-3 sm:px-6">
            <div>
                <img src="{{ asset('images/jpeppies-logo.png') }}" alt="JPeppies · Peptides Cebu" width="716" height="193" class="h-12 w-auto">
                <a href="{{ route('home') }}#ways-to-pay" class="mt-3 inline-block font-bold text-powder-700 hover:text-powder-900">Ways to pay →</a>
                <p class="mt-2 text-slate-500">Complete sets, honest prices, packed with care.</p>
            </div>
            <div>
                <p class="font-bold text-slate-800">Shop</p>
                <ul class="mt-2 space-y-1 text-slate-500">
                    <li><a href="{{ route('shop.index') }}" class="hover:text-powder-700">All products</a></li>
                    <li><a href="{{ route('coa') }}" class="hover:text-powder-700">COA (lab reports)</a></li>
                    <li><a href="{{ route('cart.show') }}" class="hover:text-powder-700">Your cart</a></li>
                </ul>
            </div>
            <div>
                <p class="font-bold text-slate-800">Contact</p>
                <ul class="mt-2 space-y-1 text-slate-500">
                    @if (config('shop.contact_phone'))
                        <li>{{ config('shop.contact_phone') }}</li>
                    @endif
                    <li><a href="mailto:{{ config('shop.contact_email') }}" class="hover:text-powder-700">{{ config('shop.contact_email') }}</a></li>
                </ul>
            </div>
        </div>
        <p class="border-t border-powder-100 py-4 text-center text-xs text-slate-400">© {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
    </footer>
</body>
</html>
