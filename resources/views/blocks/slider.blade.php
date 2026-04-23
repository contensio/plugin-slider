@php
    // Block config is typically passed as $config (array) with a 'slider_id' or 'slug' key.
    $resolvedSlug = $config['slug'] ?? null;
    $resolvedId   = $config['slider_id'] ?? ($config['id'] ?? null);
@endphp

@if($resolvedSlug)
    @include('contensio-slider::partials.slider', ['slug' => $resolvedSlug])
@elseif($resolvedId)
    @include('contensio-slider::partials.slider', ['id' => $resolvedId])
@endif
