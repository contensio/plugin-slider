@extends('contensio::admin.layout')

@section('title', __('contensio-slider::contensio-slider.admin.title'))

@section('content')
@php $t = 'contensio-slider::contensio-slider'; @endphp
<div class="p-6">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ __($t . '.admin.title') }}</h1>
            <p class="mt-1 text-gray-500">{{ __($t . '.admin.subtitle') }}</p>
        </div>
        <a href="{{ route('contensio-slider.create') }}"
           class="inline-flex items-center gap-2 bg-ember-500 hover:bg-ember-600 text-white text-sm font-semibold px-4 py-2 rounded-lg">
            <i class="bi bi-plus-lg"></i> {{ __($t . '.admin.new_slider') }}
        </a>
    </div>

    @if(session('success'))<div class="mb-4 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-green-800 text-sm">{{ session('success') }}</div>@endif

    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        @if($sliders->isEmpty())
        <div class="py-16 text-center text-gray-400">
            <i class="bi bi-images text-4xl mb-3 block"></i>
            <p class="text-lg font-medium">{{ __($t . '.admin.empty') }}</p>
            <p class="text-sm mt-1">{{ __($t . '.admin.empty_hint') }}</p>
        </div>
        @else
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100 bg-gray-50">
                    <th class="text-left px-5 py-3 text-xs font-bold uppercase tracking-wider text-gray-500">{{ __($t . '.admin.col_name') }}</th>
                    <th class="text-left px-5 py-3 text-xs font-bold uppercase tracking-wider text-gray-500">{{ __($t . '.admin.col_slug') }}</th>
                    <th class="text-right px-5 py-3 text-xs font-bold uppercase tracking-wider text-gray-500">{{ __($t . '.admin.col_slides') }}</th>
                    <th class="text-left px-5 py-3 text-xs font-bold uppercase tracking-wider text-gray-500">{{ __($t . '.admin.col_status') }}</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($sliders as $slider)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3.5">
                        <a href="{{ route('contensio-slider.edit', $slider->id) }}" class="font-medium text-gray-900 hover:text-ember-600">
                            {{ $slider->name }}
                        </a>
                    </td>
                    <td class="px-5 py-3.5">
                        <code class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded">{{ $slider->slug }}</code>
                    </td>
                    <td class="px-5 py-3.5 text-right text-gray-700">{{ $slider->slides_count }}</td>
                    <td class="px-5 py-3.5">
                        @if($slider->is_active)
                        <span class="inline-block text-xs font-semibold px-2.5 py-1 rounded-full bg-green-50 text-green-700 border border-green-200">Active</span>
                        @else
                        <span class="inline-block text-xs font-semibold px-2.5 py-1 rounded-full bg-gray-100 text-gray-600">Inactive</span>
                        @endif
                    </td>
                    <td class="px-5 py-3.5 text-right whitespace-nowrap">
                        <a href="{{ route('contensio-slider.preview', $slider->id) }}" target="_blank" class="text-gray-500 hover:text-ember-600 mr-3"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('contensio-slider.edit', $slider->id) }}" class="text-gray-500 hover:text-ember-600 mr-3"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('contensio-slider.destroy', $slider->id) }}"
                              onsubmit="return confirm('{{ __($t . '.confirm.delete_slider') }}')" class="inline">
                            @csrf @method('DELETE')
                            <button class="text-gray-400 hover:text-red-600"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>
@endsection
