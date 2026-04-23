@extends('contensio::admin.layout')

@section('title', $slider->name)

@section('content')
@php $t = 'contensio-slider::contensio-slider'; @endphp
<div class="p-6 max-w-5xl">

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $slider->name }}</h1>
            <code class="mt-1 inline-block text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded">{{ $slider->slug }}</code>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('contensio-slider.preview', $slider->id) }}" target="_blank"
               class="inline-flex items-center gap-2 border border-gray-300 bg-white hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg">
                <i class="bi bi-eye"></i> {{ __($t . '.slider_form.preview') }}
            </a>
        </div>
    </div>

    @if(session('success'))<div class="mb-4 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-green-800 text-sm">{{ session('success') }}</div>@endif

    @include('contensio-slider::admin.sliders._form', [
        'action' => route('contensio-slider.update', $slider->id),
        'method' => 'PUT',
    ])

    {{-- Embed info --}}
    <div class="bg-white border border-gray-200 rounded-xl p-6 mt-6">
        <h3 class="text-sm font-semibold text-gray-900 mb-2">{{ __($t . '.slider_form.embed_label') }}</h3>
        <p class="text-sm text-gray-500 mb-3">{{ __($t . '.slider_form.embed_hint') }}</p>
        <code class="block bg-gray-50 border border-gray-200 rounded-lg px-3 py-2 text-sm text-gray-700 font-mono">
            @include('contensio-slider::partials.slider', ['slug' => '{{ $slider->slug }}'])
        </code>
    </div>

    {{-- Slides list --}}
    <div class="mt-8">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold text-gray-900">{{ __($t . '.slider_form.slides_title') }} ({{ $slider->slides->count() }})</h2>
            <a href="{{ route('contensio-slider.slides.create', $slider->id) }}"
               class="inline-flex items-center gap-2 bg-ember-500 hover:bg-ember-600 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                <i class="bi bi-plus-lg"></i> {{ __($t . '.slider_form.add_slide') }}
            </a>
        </div>

        @if($slider->slides->isEmpty())
        <div class="bg-white border border-gray-200 rounded-xl py-12 text-center text-gray-400">
            <i class="bi bi-card-image text-3xl mb-2 block"></i>
            <p>{{ __($t . '.slider_form.no_slides') }}</p>
        </div>
        @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($slider->slides as $slide)
            <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
                <div class="aspect-[16/9] bg-gray-100 bg-cover bg-center"
                     @if($slide->image_url) style="background-image:url('{{ $slide->image_url }}')" @endif></div>
                <div class="p-4">
                    <div class="flex items-start justify-between gap-3 mb-2">
                        <div class="min-w-0">
                            @if($slide->title)<p class="font-medium text-gray-900 truncate">{{ $slide->title }}</p>@endif
                            @if($slide->subtitle)<p class="text-xs text-gray-500 truncate">{{ $slide->subtitle }}</p>@endif
                        </div>
                        @if(! $slide->is_active)
                        <span class="inline-block text-xs font-semibold px-2 py-0.5 rounded-full bg-gray-100 text-gray-600 shrink-0">Inactive</span>
                        @endif
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-400">#{{ $slide->sort_order }}</span>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('contensio-slider.slides.edit', [$slider->id, $slide->id]) }}"
                               class="text-gray-500 hover:text-ember-600"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('contensio-slider.slides.destroy', [$slider->id, $slide->id]) }}"
                                  onsubmit="return confirm('{{ __($t . '.confirm.delete_slide') }}')" class="inline">
                                @csrf @method('DELETE')
                                <button class="text-gray-400 hover:text-red-600"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>
@endsection
