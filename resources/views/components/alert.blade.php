@props([
    'type' => 'info',
    'dismissible' => false,
    'icon' => null
])

@php
    $typeClasses = [
        'success' => 'alert-success',
        'danger' => 'alert-danger',
        'warning' => 'alert-warning',
        'info' => 'alert-info',
        'primary' => 'alert-primary',
        'secondary' => 'alert-secondary',
        'light' => 'alert-light',
        'dark' => 'alert-dark'
    ];
    
    $class = 'alert ' . ($typeClasses[$type] ?? $typeClasses['info']);
    if ($dismissible) {
        $class .= ' alert-dismissible fade show';
    }
    
    $defaultIcons = [
        'success' => 'ri-check-line',
        'danger' => 'ri-error-warning-line',
        'warning' => 'ri-alert-line',
        'info' => 'ri-information-line'
    ];
    
    $iconClass = $icon ?? ($defaultIcons[$type] ?? 'ri-information-line');
@endphp

<div {{ $attributes->merge(['class' => $class]) }} role="alert">
    @if($icon)
        <i class="{{ $iconClass }} me-2"></i>
    @endif
    
    {{ $slot }}
    
    @if($dismissible)
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    @endif
</div>
