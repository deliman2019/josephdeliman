@props(['report'])

{{-- One certificate of analysis: thumbnail that opens the full report, with its key numbers. --}}
<figure {{ $attributes->merge(['class' => 'flex flex-col overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-powder-100']) }}>
    <a href="{{ asset('images/coa/'.$report['image']) }}" target="_blank" rel="noopener"
       data-coa-open data-caption="{{ $report['product'] }} · {{ $report['purity'] }} purity · {{ $report['lab'] }}"
       class="group block overflow-hidden bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-powder-500">
        <img src="{{ asset('images/coa/'.$report['image']) }}" alt="{{ $report['lab'] }} lab report for {{ $report['product'] }}"
             loading="lazy" class="aspect-[3/4] w-full object-cover object-top transition duration-300 group-hover:scale-105">
    </a>
    <figcaption class="flex flex-1 flex-col gap-1 p-3 text-xs text-slate-500">
        <span class="font-display text-sm leading-tight font-bold text-slate-800">{{ $report['product'] }}</span>
        <span><strong class="text-emerald-600">{{ $report['purity'] }}</strong> purity · {{ $report['content'] }}</span>
        <span>Tested by {{ $report['lab'] }}</span>
        @isset($report['verify_key'])
            <a href="https://www.janoshik.com/verify/" target="_blank" rel="noopener" class="mt-auto pt-1 font-bold text-powder-700 hover:text-powder-900">
                Verify · <span class="font-mono">{{ $report['verify_key'] }}</span> →
            </a>
        @endisset
    </figcaption>
</figure>
