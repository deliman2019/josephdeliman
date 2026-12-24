<x-shop-layout title="COA">
    <section class="bg-gradient-to-br from-powder-200 via-powder-100 to-blush-100">
        <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6">
            <span class="inline-flex rounded-full bg-white/80 px-3 py-1 text-xs font-extrabold tracking-wide text-emerald-600 ring-1 ring-emerald-200">🔬 Third-party lab tested</span>
            <h1 class="mt-4 font-display text-4xl font-bold text-powder-900">Certificates of Analysis (COA)</h1>
            <p class="mt-3 max-w-2xl text-slate-600">Independent lab reports for our batches. Tap any report to view it full size. Janoshik reports can be checked yourself at <a href="https://www.janoshik.com/verify/" target="_blank" rel="noopener" class="font-bold text-powder-700 underline hover:text-powder-900">janoshik.com/verify</a> with the key shown.</p>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 pt-10 sm:px-6">
        @if (count($labReports) > 0)
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 sm:gap-6 lg:grid-cols-4">
                @foreach ($labReports as $report)
                    <x-lab-report-card :report="$report" />
                @endforeach
            </div>
        @else
            <p class="card p-6 text-center text-slate-500">Lab reports are coming soon.</p>
        @endif
    </section>

    {{-- Full-size viewer, opened by resources/js/app.js; without JS each report opens in a new tab. --}}
    <dialog id="coa-viewer" class="m-auto max-h-none max-w-none bg-transparent p-0 backdrop:bg-slate-900/85" aria-label="Lab report viewer">
        <div class="flex h-dvh w-screen flex-col items-center justify-center gap-3 p-4">
            <div class="flex w-full max-w-3xl items-center justify-between gap-3 text-white">
                <p data-coa-caption class="font-display text-lg font-bold"></p>
                <button type="button" data-coa-close class="rounded-full bg-white/15 px-4 py-2 text-sm font-bold hover:bg-white/25">Close ✕</button>
            </div>
            <div class="flex min-h-0 w-full max-w-3xl flex-1 items-center gap-2">
                <button type="button" data-coa-step="-1" class="shrink-0 rounded-full bg-white/15 p-3 text-xl font-bold text-white hover:bg-white/25" aria-label="Previous report">‹</button>
                <img data-coa-image src="" alt="" class="mx-auto max-h-full min-w-0 rounded-xl bg-white object-contain shadow-2xl">
                <button type="button" data-coa-step="1" class="shrink-0 rounded-full bg-white/15 p-3 text-xl font-bold text-white hover:bg-white/25" aria-label="Next report">›</button>
            </div>
            <p data-coa-counter class="text-xs font-bold text-white/70"></p>
        </div>
    </dialog>
</x-shop-layout>
