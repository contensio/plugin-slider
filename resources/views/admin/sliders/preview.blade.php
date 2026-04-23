<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ __('contensio-slider::contensio-slider.preview.title') }} - {{ $slider->name }}</title>
<style>
    body { margin:0; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background:#f3f4f6; }
    .cs-preview-bar { padding:12px 20px; background:#ffffff; border-bottom:1px solid #e5e7eb; display:flex; justify-content:space-between; align-items:center; }
    .cs-preview-bar a { color:#6b7280; text-decoration:none; font-size:14px; }
    .cs-preview-bar a:hover { color:#f97316; }
</style>
</head>
<body>
<div class="cs-preview-bar">
    <a href="{{ route('contensio-slider.edit', $slider->id) }}">
        &larr; {{ __('contensio-slider::contensio-slider.preview.back') }}
    </a>
    <strong>{{ $slider->name }}</strong>
</div>

@include('contensio-slider::partials.slider', ['id' => $slider->id])

</body>
</html>
