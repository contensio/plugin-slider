@php $t = 'contensio-slider::contensio-slider'; @endphp

@if($errors->any())
<div class="mb-6 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-red-800 text-sm">
    <ul class="list-disc list-inside">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
</div>
@endif

<form method="POST" action="{{ $action }}" class="space-y-6">
    @csrf
    @if($method === 'PUT') @method('PUT') @endif

    <div class="bg-white border border-gray-200 rounded-xl p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">{{ __($t . '.slider_form.details_section') }}</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.slider_form.name') }}</label>
                <input type="text" name="name" value="{{ old('name', $slider->name) }}" required maxlength="150"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.slider_form.height') }}</label>
                <input type="text" name="height" value="{{ old('height', $slider->height) }}" required maxlength="20"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                <p class="text-xs text-gray-500 mt-1">{{ __($t . '.slider_form.height_hint') }}</p>
            </div>
            <div class="flex items-end">
                <label class="flex items-center gap-2 text-sm text-gray-700">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $slider->is_active) ? 'checked' : '' }}
                           class="rounded border-gray-300 text-ember-500 focus:ring-ember-400">
                    {{ __($t . '.slider_form.is_active') }}
                </label>
            </div>
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">{{ __($t . '.slider_form.behavior_section') }}</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <label class="flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="autoplay" value="1" {{ old('autoplay', $slider->autoplay) ? 'checked' : '' }}
                       class="rounded border-gray-300 text-ember-500 focus:ring-ember-400">
                {{ __($t . '.slider_form.autoplay') }}
            </label>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.slider_form.autoplay_delay') }}</label>
                <input type="number" name="autoplay_delay" value="{{ old('autoplay_delay', $slider->autoplay_delay) }}" required min="1" max="60"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.slider_form.transition') }}</label>
                <select name="transition" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    <option value="slide" {{ old('transition', $slider->transition) === 'slide' ? 'selected' : '' }}>{{ __($t . '.slider_form.transition_slide') }}</option>
                    <option value="fade"  {{ old('transition', $slider->transition) === 'fade'  ? 'selected' : '' }}>{{ __($t . '.slider_form.transition_fade') }}</option>
                </select>
            </div>
            <label class="flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="loop" value="1" {{ old('loop', $slider->loop) ? 'checked' : '' }}
                       class="rounded border-gray-300 text-ember-500 focus:ring-ember-400">
                {{ __($t . '.slider_form.loop') }}
            </label>
            <label class="flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="show_arrows" value="1" {{ old('show_arrows', $slider->show_arrows) ? 'checked' : '' }}
                       class="rounded border-gray-300 text-ember-500 focus:ring-ember-400">
                {{ __($t . '.slider_form.show_arrows') }}
            </label>
            <label class="flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="show_dots" value="1" {{ old('show_dots', $slider->show_dots) ? 'checked' : '' }}
                       class="rounded border-gray-300 text-ember-500 focus:ring-ember-400">
                {{ __($t . '.slider_form.show_dots') }}
            </label>
        </div>
    </div>

    <div class="flex items-center justify-between pt-2">
        <a href="{{ route('contensio-slider.index') }}" class="text-sm text-gray-500 hover:text-gray-700">
            <i class="bi bi-arrow-left"></i> {{ __($t . '.slider_form.back') }}
        </a>
        <button type="submit" class="bg-ember-500 hover:bg-ember-600 text-white text-sm font-semibold px-4 py-2 rounded-lg">
            {{ $slider->exists ? __($t . '.slider_form.save_changes') : __($t . '.slider_form.save') }}
        </button>
    </div>
</form>
