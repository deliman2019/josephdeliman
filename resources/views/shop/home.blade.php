<x-shop-layout>
    {{-- Hero --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-powder-200 via-powder-100 to-blush-100">
        <div class="pointer-events-none absolute -top-24 -right-24 size-80 rounded-full bg-white/50 blur-2xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-32 -left-16 size-80 rounded-full bg-blush-200/50 blur-2xl" aria-hidden="true"></div>
        <div class="relative mx-auto grid max-w-6xl items-center gap-10 px-4 py-14 sm:px-6 md:grid-cols-2 md:py-20">
            <div>
                <span class="inline-flex rounded-full bg-white/80 px-3 py-1 text-xs font-extrabold tracking-wide text-emerald-600 ring-1 ring-emerald-200">🔬 Third-party lab tested</span>
                <h1 class="mt-4 font-display text-4xl leading-tight font-bold text-powder-900 sm:text-5xl">Lab-tested purity,<br>gently priced.</h1>
                <p class="mt-4 max-w-md text-base text-slate-600">Our batches are independently tested at <strong class="text-slate-700">99.5%+ purity</strong>, and you can see every report. Each set comes with its syringes included. Pay by GCash, bank transfer (BDO) or MariBank.</p>
                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="{{ route('shop.index') }}" class="btn-primary px-7 py-3">Shop all sets</a>
                    <a href="{{ route('coa') }}" class="btn-outline px-7 py-3">View COA</a>
                </div>
            </div>
            @php
                $heroCardClasses = [
                    'left-0 top-8 -rotate-6',
                    'left-1/2 top-0 z-10 -translate-x-1/2',
                    'right-0 top-8 rotate-6',
                ];
            @endphp
            <div class="relative mx-auto h-80 w-full max-w-md sm:h-[26rem]">
                @foreach (array_slice($labReports, 0, 3) as $index => $report)
                    <a href="{{ asset('images/coa/'.$report['image']) }}" target="_blank" rel="noopener"
                       class="absolute w-[52%] overflow-hidden rounded-2xl bg-white p-1.5 shadow-xl ring-1 ring-powder-100 transition duration-300 hover:z-20 hover:scale-105 {{ $heroCardClasses[$index] }}">
                        <img src="{{ asset('images/coa/'.$report['image']) }}" alt="{{ $report['lab'] }} lab report for {{ $report['product'] }}: {{ $report['purity'] }} purity"
                             class="aspect-[3/4] w-full rounded-xl object-cover object-top">
                    </a>
                @endforeach
                @if (count($labReports) > 0)
                    <a href="{{ route('coa') }}" class="absolute -bottom-3 left-1/2 z-30 -translate-x-1/2 rounded-full bg-white px-4 py-2 text-xs font-extrabold whitespace-nowrap text-emerald-600 shadow-lg ring-1 ring-emerald-100 hover:text-emerald-700">
                        ✓ {{ count($labReports) }} COAs · up to 99.9% pure
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- Categories --}}
    <section class="mx-auto max-w-6xl px-4 pt-14 sm:px-6">
        <div class="flex items-end justify-between gap-4">
            <h2 class="font-display text-2xl font-bold text-powder-900">Shop by set</h2>
            <a href="{{ route('shop.index') }}" class="text-sm font-bold text-powder-700 hover:text-powder-900">All sets →</a>
        </div>
        <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4 sm:gap-4 lg:grid-cols-7">
            @foreach ($categories as $category)
                <a href="{{ route('shop.index', ['category' => $category->slug]) }}"
                   class="group flex flex-col items-center rounded-3xl bg-white px-3 pt-4 pb-4 text-center shadow-sm ring-1 ring-powder-100 transition hover:-translate-y-0.5 hover:shadow-md hover:ring-2 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-powder-500"
                   style="--tile: {{ $category->accent_color }}">
                    <span class="flex h-24 w-full items-center justify-center rounded-2xl bg-[color-mix(in_srgb,var(--tile)_22%,white)] p-2 transition group-hover:bg-[color-mix(in_srgb,var(--tile)_35%,white)]">
                        <x-vial :color="$category->accent_color" :label="$category->name" class="h-full w-auto transition duration-300 group-hover:scale-110" />
                    </span>
                    <span class="mt-3 font-display text-base leading-tight font-bold text-slate-800">{{ $category->name }}</span>
                    <span class="mt-0.5 text-xs font-semibold text-slate-500">{{ $category->products_count }} {{ \Illuminate\Support\Str::plural('set', $category->products_count) }}</span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Bestsellers --}}
    <section class="mx-auto max-w-6xl px-4 pt-12 sm:px-6">
        <div class="flex items-end justify-between gap-4">
            <h2 class="font-display text-2xl font-bold text-powder-900">Bestsellers</h2>
            <a href="{{ route('shop.index') }}" class="text-sm font-bold text-powder-700 hover:text-powder-900">See all →</a>
        </div>
        <div class="mt-5 grid grid-cols-2 gap-4 sm:gap-6 lg:grid-cols-4">
            @foreach ($featuredProducts as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>

    {{-- COA --}}
    @if (count($labReports) > 0)
        <section id="coa" class="mx-auto max-w-6xl scroll-mt-24 px-4 pt-16 sm:px-6">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h2 class="font-display text-2xl font-bold text-powder-900">COA</h2>
                    <p class="mt-1 max-w-2xl text-sm text-slate-500">Certificates of analysis from independent labs. Janoshik reports can be checked yourself at janoshik.com/verify with the key shown.</p>
                </div>
                <a href="{{ route('coa') }}" class="text-sm font-bold text-powder-700 hover:text-powder-900">View all {{ count($labReports) }} COAs →</a>
            </div>
            <div class="mt-5 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
                @foreach (array_slice($labReports, 0, 6) as $report)
                    <x-lab-report-card :report="$report" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- How to order --}}
    <section id="how-to-order" class="mx-auto max-w-6xl scroll-mt-24 px-4 pt-16 sm:px-6">
        <div class="card grid gap-6 bg-gradient-to-br from-white to-powder-50 p-6 sm:grid-cols-3 sm:p-10">
            @foreach ([
                ['1', 'Pick your set', 'Browse the shop and add the sets you need to your cart.'],
                ['2', 'Check out', 'Enter your delivery details and choose GCash, bank transfer (BDO) or MariBank, then scan the QR code to pay.'],
                ['3', 'We confirm & ship', 'We message you to confirm your order, then pack and send it out.'],
            ] as [$number, $heading, $text])
                <div>
                    <span class="flex size-10 items-center justify-center rounded-2xl bg-blush-100 font-display text-lg font-bold text-blush-500">{{ $number }}</span>
                    <h3 class="mt-3 font-display text-lg font-bold text-slate-800">{{ $heading }}</h3>
                    <p class="mt-1 text-sm text-slate-500">{{ $text }}</p>
                </div>
            @endforeach
        </div>

        <div id="ways-to-pay" class="mt-10 scroll-mt-24">
            <h2 class="font-display text-2xl font-bold text-powder-900">Ways to pay</h2>
            <div class="mt-5 grid gap-4 md:grid-cols-3">
                @foreach (array_keys(\App\Models\Order::PAYMENT_METHODS) as $method)
                    <x-payment-qr :method="$method" stacked />
                @endforeach
            </div>
        </div>
    </section>
</x-shop-layout>
