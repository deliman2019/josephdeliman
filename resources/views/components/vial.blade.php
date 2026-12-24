@props(['color' => '#9fd3e0', 'label' => '', 'sublabel' => null])
{{--
    Placeholder product picture: a glass vial with a coloured cap and a label showing the product name.
    $color tints the cap and label band (the product's category colour).
--}}
@php($id = 'vial-'.\Illuminate\Support\Str::random(6))
<svg viewBox="0 0 200 240" role="img" aria-label="{{ $label }} vial" {{ $attributes->merge(['class' => 'h-full w-full']) }}>
    <defs>
        <linearGradient id="{{ $id }}-glass" x1="0" x2="1">
            <stop offset="0" stop-color="#ffffff" stop-opacity="0.95"/>
            <stop offset="0.45" stop-color="#eef8fb" stop-opacity="0.9"/>
            <stop offset="1" stop-color="#d6eef4" stop-opacity="0.95"/>
        </linearGradient>
        <linearGradient id="{{ $id }}-cap" x1="0" x2="1">
            <stop offset="0" stop-color="{{ $color }}"/>
            <stop offset="0.5" stop-color="#ffffff" stop-opacity="0.55"/>
            <stop offset="1" stop-color="{{ $color }}"/>
        </linearGradient>
        <linearGradient id="{{ $id }}-liquid" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#ffffff" stop-opacity="0.2"/>
            <stop offset="1" stop-color="{{ $color }}" stop-opacity="0.45"/>
        </linearGradient>
    </defs>

    <ellipse cx="100" cy="226" rx="52" ry="7" fill="#2c525e" opacity="0.08"/>

    {{-- Cap and crimp --}}
    <rect x="66" y="18" width="68" height="30" rx="8" fill="url(#{{ $id }}-cap)" stroke="#ffffff" stroke-width="2"/>
    <rect x="72" y="46" width="56" height="14" rx="3" fill="#dfe7ea" stroke="#c9d6db"/>

    {{-- Neck and body --}}
    <path d="M78 60 h44 v10 q0 8 10 14 q16 9 16 26 v96 q0 14 -14 14 h-68 q-14 0 -14 -14 v-96 q0 -17 16 -26 q10 -6 10 -14 z"
          fill="url(#{{ $id }}-glass)" stroke="#bfe0e8" stroke-width="2"/>

    {{-- Contents --}}
    <path d="M56 150 h88 v56 q0 10 -10 10 h-68 q-10 0 -10 -10 z" fill="url(#{{ $id }}-liquid)"/>

    {{-- Label --}}
    <rect x="52" y="112" width="96" height="74" rx="6" fill="#ffffff" stroke="#e6f1f4"/>
    <rect x="52" y="112" width="96" height="16" rx="6" fill="{{ $color }}"/>
    <rect x="52" y="122" width="96" height="6" fill="{{ $color }}"/>
    <text x="100" y="124" text-anchor="middle" font-family="Quicksand, Nunito, sans-serif" font-size="9" font-weight="700" fill="#ffffff" letter-spacing="2">JPEPS</text>
    <text x="100" y="155" text-anchor="middle" font-family="Quicksand, Nunito, sans-serif" font-size="{{ mb_strlen($label) > 10 ? 12 : 17 }}" font-weight="700" fill="#2c525e">{{ \Illuminate\Support\Str::limit($label, 16, '') }}</text>
    @if ($sublabel)
        <text x="100" y="173" text-anchor="middle" font-family="Nunito, sans-serif" font-size="9" fill="#4492a6">{{ \Illuminate\Support\Str::limit($sublabel, 22, '') }}</text>
    @endif

    {{-- Glass shine --}}
    <path d="M64 96 q-6 6 -6 18 v84" fill="none" stroke="#ffffff" stroke-width="5" stroke-linecap="round" opacity="0.8"/>
</svg>
