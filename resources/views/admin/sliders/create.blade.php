@extends('contensio::admin.layout')
@section('title', __('contensio-slider::contensio-slider.admin.new_slider'))
@section('content')
<div class="p-6 max-w-4xl">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">{{ __('contensio-slider::contensio-slider.admin.new_slider') }}</h1>
    @include('contensio-slider::admin.sliders._form', [
        'action' => route('contensio-slider.store'),
        'method' => 'POST',
    ])
</div>
@endsection
