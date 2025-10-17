@props([
    'title' => null,
    'subtitle' => null,
    'class' => '',
    'headerClass' => '',
    'bodyClass' => '',
    'footerClass' => '',
    'showHeader' => true,
    'showFooter' => false,
    'header' => null,
    'footer' => null
])

<div class="card {{ $class }}">
    @if($showHeader && ($title || $subtitle || $header))
        <div class="card-header {{ $headerClass }}">
            @if($title)
                <h6 class="card-title mb-0">{{ $title }}</h6>
            @endif
            @if($subtitle)
                <p class="card-subtitle mb-0 text-secondary">{{ $subtitle }}</p>
            @endif
            {{ $header ?? '' }}
        </div>
    @endif
    
    <div class="card-body {{ $bodyClass }}">
        {{ $slot }}
    </div>
    
    @if($showFooter && $footer)
        <div class="card-footer {{ $footerClass }}">
            {{ $footer }}
        </div>
    @endif
</div>
