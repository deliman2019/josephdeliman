@props(['product'])
{{-- The product's photo, or the placeholder vial in its category colour. --}}
@if ($product->imageUrl())
    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" {{ $attributes->merge(['class' => 'h-full w-full object-contain']) }} loading="lazy">
@else
    <x-vial :color="$product->category?->accent_color ?? '#9fd3e0'" :label="$product->name" :sublabel="$product->inclusion ? 'with '.$product->inclusion : null" {{ $attributes }} />
@endif
