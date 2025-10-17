@props([
    'type' => 'button',
    'variant' => 'primary',
    'size' => 'md',
    'outline' => false,
    'disabled' => false,
    'href' => null,
    'target' => null,
    'icon' => null,
    'iconPosition' => 'left'
])

@php
    $baseClass = 'btn';
    $variantClass = $outline ? "btn-outline-{$variant}" : "btn-{$variant}";
    $sizeClass = $size !== 'md' ? "btn-{$size}" : '';
    $disabledClass = $disabled ? 'disabled' : '';
    $classes = trim("{$baseClass} {$variantClass} {$sizeClass} {$disabledClass}");
    
    $tag = $href ? 'a' : 'button';
    $attributes = $attributes->merge([
        'class' => $classes,
        'type' => $href ? null : $type,
        'href' => $href,
        'target' => $target,
        'disabled' => $disabled && !$href
    ]);
@endphp

<{{ $tag }} {{ $attributes }}>
    @if($icon && $iconPosition === 'left')
        <i class="{{ $icon }} me-1"></i>
    @endif
    
    {{ $slot }}
    
    @if($icon && $iconPosition === 'right')
        <i class="{{ $icon }} ms-1"></i>
    @endif
</{{ $tag }}>
