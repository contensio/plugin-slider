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
        <h2 class="text-lg font-semibold text-gray-900 mb-4">{{ __($t . '.slide_form.content_section') }}</h2>
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.slide_form.subtitle') }}</label>
                <input type="text" name="subtitle" value="{{ old('subtitle', $slide->subtitle) }}" maxlength="200"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.slide_form.title') }}</label>
                <input type="text" name="title" value="{{ old('title', $slide->title) }}" maxlength="200"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.slide_form.description') }}</label>
                <textarea name="description" rows="3" maxlength="5000"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">{{ old('description', $slide->description) }}</textarea>
            </div>
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">{{ __($t . '.slide_form.media_section') }}</h2>
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.slide_form.image_url') }}</label>
                <input type="url" name="image_url" value="{{ old('image_url', $slide->image_url) }}" maxlength="500"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.slide_form.image_alt') }}</label>
                <input type="text" name="image_alt" value="{{ old('image_alt', $slide->image_alt) }}" maxlength="255"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            </div>
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">{{ __($t . '.slide_form.cta_section') }}</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.slide_form.cta_label') }}</label>
                <input type="text" name="cta_label" value="{{ old('cta_label', $slide->cta_label) }}" maxlength="80"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.slide_form.cta_url') }}</label>
                <input type="url" name="cta_url" value="{{ old('cta_url', $slide->cta_url) }}" maxlength="500"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <label class="md:col-span-2 flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="cta_target_blank" value="1" {{ old('cta_target_blank', $slide->cta_target_blank) ? 'checked' : '' }}
                       class="rounded border-gray-300 text-ember-500 focus:ring-ember-400">
                {{ __($t . '.slide_form.cta_target_blank') }}
            </label>
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">{{ __($t . '.slide_form.overlay_section') }}</h2>
        <p class="text-xs text-gray-500 mb-4">{{ __($t . '.slide_form.overlay_hint') }}</p>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.slide_form.overlay_color') }}</label>
                <input type="color" name="overlay_color" value="{{ old('overlay_color', $slide->overlay_color) }}" required
                       class="w-full h-10 border border-gray-300 rounded-lg">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.slide_form.overlay_opacity') }}</label>
                <input type="number" name="overlay_opacity" value="{{ old('overlay_opacity', $slide->overlay_opacity) }}" required min="0" max="100"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.slide_form.text_color') }}</label>
                <input type="color" name="text_color" value="{{ old('text_color', $slide->text_color) }}" required
                       class="w-full h-10 border border-gray-300 rounded-lg">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.slide_form.text_position') }}</label>
                <select name="text_position" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    <option value="left"   {{ old('text_position', $slide->text_position) === 'left'   ? 'selected' : '' }}>{{ __($t . '.slide_form.left') }}</option>
                    <option value="center" {{ old('text_position', $slide->text_position) === 'center' ? 'selected' : '' }}>{{ __($t . '.slide_form.center') }}</option>
                    <option value="right"  {{ old('text_position', $slide->text_position) === 'right'  ? 'selected' : '' }}>{{ __($t . '.slide_form.right') }}</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.slide_form.sort_order') }}</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $slide->sort_order) }}" min="0"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <label class="flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $slide->is_active) ? 'checked' : '' }}
                       class="rounded border-gray-300 text-ember-500 focus:ring-ember-400">
                {{ __($t . '.slide_form.is_active') }}
            </label>
        </div>
    </div>

    <div class="flex items-center justify-between pt-2">
        <a href="{{ route('contensio-slider.edit', $slider->id) }}" class="text-sm text-gray-500 hover:text-gray-700">
            <i class="bi bi-arrow-left"></i> {{ __($t . '.slide_form.back') }}
        </a>
        <button type="submit" class="bg-ember-500 hover:bg-ember-600 text-white text-sm font-semibold px-4 py-2 rounded-lg">
            {{ $slide->exists ? __($t . '.slide_form.save_changes') : __($t . '.slide_form.save') }}
        </button>
    </div>
</form>
