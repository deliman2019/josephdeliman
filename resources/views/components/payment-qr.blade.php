@props(['method', 'amount' => null, 'reference' => null, 'stacked' => false])

@php
    $qrCodes = [
        'gcash' => [
            'title' => 'Pay via GCash',
            'image' => 'images/gcash-qr.jpg',
            'width' => 1205,
            'height' => 1645,
            'alt' => 'GCash QR code for JNC',
            'scan' => 'Open <strong>GCash</strong>, tap <strong>QR</strong> and scan this code (or save it and upload it from your gallery).',
            'pay' => 'Pay',
        ],
        'bank' => [
            'title' => 'Pay via bank transfer (BDO)',
            'image' => 'images/bdo-qr.jpg',
            'width' => 1062,
            'height' => 1695,
            'alt' => 'BDO InstaPay QR code',
            'scan' => 'Open your <strong>bank app</strong> and scan this InstaPay QR. BDO to BDO transfers are free; other banks may charge a small fee.',
            'pay' => 'Transfer',
        ],
        'maribank' => [
            'title' => 'Pay via MariBank',
            'image' => 'images/maribank-qr.png',
            'width' => 590,
            'height' => 697,
            'alt' => 'MariBank InstaPay QR code',
            'scan' => 'Open <strong>MariBank</strong> or any bank or e-wallet app with <strong>InstaPay</strong> and scan this QR.',
            'pay' => 'Transfer',
        ],
    ];
    $qr = $qrCodes[$method];
@endphp

{{-- Scan-to-pay card for one payment method. --}}
<div {{ $attributes->merge(['class' => 'flex flex-col items-center gap-5 rounded-3xl bg-white p-5 ring-1 ring-powder-100'.($stacked ? '' : ' sm:flex-row sm:items-center')]) }}>
    <a href="{{ asset($qr['image']) }}" target="_blank" rel="noopener" class="shrink-0">
        <img src="{{ asset($qr['image']) }}" alt="{{ $qr['alt'] }}" width="{{ $qr['width'] }}" height="{{ $qr['height'] }}" loading="lazy" class="w-44 rounded-xl sm:w-40">
    </a>
    <div class="text-sm text-slate-600">
        <p class="font-display text-lg font-bold text-slate-800">{{ $qr['title'] }}</p>
        <ol class="mt-2 list-decimal space-y-1 pl-4">
            <li>{!! $qr['scan'] !!}</li>
            @if ($amount)
                <li>{{ $qr['pay'] }} <strong class="text-slate-800">{{ $amount }}</strong>.</li>
            @else
                <li>{{ $qr['pay'] }} your order total.</li>
            @endif
            @if ($reference)
                <li>Put <strong class="text-slate-800">{{ $reference }}</strong> in the message or send us a screenshot so we can match your payment.</li>
            @else
                <li>Send us a screenshot of your payment with your order number.</li>
            @endif
        </ol>
    </div>
</div>
