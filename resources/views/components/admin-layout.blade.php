@props(['title'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · {{ config('app.name') }} Admin</title>
    <link rel="icon" type="image/png" href="{{ asset('images/jpeppies-icon.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=nunito:400,600,700,800|quicksand:600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-powder-50 font-sans text-slate-700 antialiased">
    <header class="border-b border-powder-100 bg-white">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-3 sm:px-6">
            <div class="flex items-center gap-6">
                <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-2">
                    <img src="{{ asset('images/jpeppies-logo.png') }}" alt="JPeppies" width="716" height="193" class="h-9 w-auto">
                    <span class="text-sm font-semibold text-slate-400">Admin</span>
                </a>
                <nav class="flex gap-4 text-sm font-bold" aria-label="Admin">
                    <a href="{{ route('admin.orders.index') }}" @class(['inline-flex items-center gap-1.5', 'text-powder-700' => request()->routeIs('admin.orders.*'), 'text-slate-500 hover:text-powder-700' => ! request()->routeIs('admin.orders.*')])>
                        Orders
                        <span data-pending-badge @class(['min-w-5 rounded-full bg-blush-500 px-1.5 text-center text-xs leading-5 text-white', 'hidden' => $pendingCount === 0]) title="Pending orders">{{ $pendingCount }}</span>
                    </a>
                    <a href="{{ route('admin.products.index') }}" @class(['text-powder-700' => request()->routeIs('admin.products.*'), 'text-slate-500 hover:text-powder-700' => ! request()->routeIs('admin.products.*')])>Products</a>
                    <a href="{{ route('home') }}" target="_blank" class="text-slate-500 hover:text-powder-700">View shop ↗</a>
                </nav>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="text-sm font-bold text-slate-500 hover:text-blush-600">Sign out</button>
            </form>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
        @if (session('status'))
            <p class="mb-5 rounded-2xl bg-powder-100 px-4 py-3 text-sm font-bold text-powder-800 ring-1 ring-powder-200" role="status">{{ session('status') }}</p>
        @endif
        @if (session('error'))
            <p class="mb-5 rounded-2xl bg-blush-50 px-4 py-3 text-sm font-bold text-blush-600 ring-1 ring-blush-200" role="alert">{{ session('error') }}</p>
        @endif
        @if ($pendingCount > 0 && ! request()->routeIs('admin.orders.show'))
            <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" data-pending-banner class="mb-5 flex items-center justify-between gap-3 rounded-2xl bg-blush-50 px-4 py-3 text-sm font-bold text-blush-600 ring-1 ring-blush-200 hover:bg-blush-100">
                <span>🔔 <span data-pending-text>{{ $pendingCount }} {{ Str::plural('order', $pendingCount) }} waiting for your confirmation</span></span>
                <span>Review →</span>
            </a>
        @endif
        {{ $slot }}
    </main>

    <div data-new-order-toast hidden class="fixed right-4 bottom-4 z-50 max-w-xs rounded-2xl bg-white p-4 shadow-xl ring-2 ring-blush-300" role="status" aria-live="polite">
        <p class="font-display text-lg font-bold text-blush-600">🛍️ New order received!</p>
        <p class="mt-1 text-sm text-slate-600">A customer just placed an order that needs your confirmation.</p>
        <div class="mt-3 flex gap-2">
            <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="btn-pink px-4 py-2 text-sm">View pending</a>
            <button type="button" data-toast-close class="btn-outline px-4 py-2 text-sm">Dismiss</button>
        </div>
    </div>

    <script>
        (() => {
            const pendingUrl = @js(route('admin.orders.pending'));
            const baseTitle = document.title;
            let latestPendingId = @js($latestPendingId);
            const badge = document.querySelector('[data-pending-badge]');
            const toast = document.querySelector('[data-new-order-toast]');

            toast.querySelector('[data-toast-close]').addEventListener('click', () => { toast.hidden = true; });

            const chime = () => {
                try {
                    const audio = new AudioContext();
                    [880, 1320].forEach((frequency, index) => {
                        const oscillator = audio.createOscillator();
                        const gain = audio.createGain();
                        const start = audio.currentTime + index * 0.18;
                        oscillator.frequency.value = frequency;
                        gain.gain.setValueAtTime(0.0001, start);
                        gain.gain.exponentialRampToValueAtTime(0.2, start + 0.02);
                        gain.gain.exponentialRampToValueAtTime(0.0001, start + 0.5);
                        oscillator.connect(gain).connect(audio.destination);
                        oscillator.start(start);
                        oscillator.stop(start + 0.55);
                    });
                } catch (error) {
                    // Browsers may block sound until the page has been clicked once.
                }
            };

            const showCount = (count) => {
                badge.textContent = count;
                badge.classList.toggle('hidden', count === 0);
                document.title = count > 0 ? `(${count}) ${baseTitle}` : baseTitle;
                const bannerText = document.querySelector('[data-pending-text]');
                if (bannerText) {
                    bannerText.textContent = `${count} ${count === 1 ? 'order' : 'orders'} waiting for your confirmation`;
                }
            };

            const check = async () => {
                try {
                    const response = await fetch(pendingUrl, { headers: { Accept: 'application/json' } });
                    if (! response.ok) {
                        return;
                    }
                    const { count, latestId } = await response.json();
                    showCount(count);
                    if (latestId > latestPendingId) {
                        toast.hidden = false;
                        chime();
                    }
                    latestPendingId = Math.max(latestPendingId, latestId);
                } catch (error) {
                    // Offline for a moment; try again on the next tick.
                }
            };

            showCount(@js($pendingCount));
            setInterval(check, 30000);
        })();
    </script>
</body>
</html>
