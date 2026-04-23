@extends('contensio::admin.layout')
@section('title', __('contensio-slider::contensio-slider.slide_form.edit_slide'))
@section('content')
<div class="p-6 max-w-4xl">
    <a href="{{ route('contensio-slider.edit', $slider->id) }}" class="text-sm text-gray-500 hover:text-gray-700">
        <i class="bi bi-arrow-left"></i> {{ $slider->name }}
    </a>
    <h1 class="mt-1 text-2xl font-bold text-gray-900 mb-6">{{ __('contensio-slider::contensio-slider.slide_form.edit_slide') }}</h1>

    @if(session('success'))<div class="mb-4 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-green-800 text-sm">{{ session('success') }}</div>@endif

    @include('contensio-slider::admin.slides._form', [
        'action' => route('contensio-slider.slides.update', [$slider->id, $slide->id]),
        'method' => 'PUT',
    ])
</div>
@endsection
