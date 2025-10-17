@props([
    'variant' => 'primary',
    'size' => 'md',
    'pill' => false,
    'dot' => false
])

@php
    $baseClass = 'badge';
    $variantClass = "bg-{$variant}";
    $sizeClass = $size !== 'md' ? "badge-{$size}" : '';
    $pillClass = $pill ? 'rounded-pill' : '';
    $dotClass = $dot ? 'badge-dot' : '';
    
    $classes = trim("{$baseClass} {$variantClass} {$sizeClass} {$pillClass} {$dotClass}");
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</span>
