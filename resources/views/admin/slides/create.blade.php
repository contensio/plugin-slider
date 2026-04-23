@extends('contensio::admin.layout')
@section('title', __('contensio-slider::contensio-slider.slide_form.new_slide'))
@section('content')
<div class="p-6 max-w-4xl">
    <a href="{{ route('contensio-slider.edit', $slider->id) }}" class="text-sm text-gray-500 hover:text-gray-700">
        <i class="bi bi-arrow-left"></i> {{ $slider->name }}
    </a>
    <h1 class="mt-1 text-2xl font-bold text-gray-900 mb-6">{{ __('contensio-slider::contensio-slider.slide_form.new_slide') }}</h1>

    @include('contensio-slider::admin.slides._form', [
        'action' => route('contensio-slider.slides.store', $slider->id),
        'method' => 'POST',
    ])
</div>
@endsection
