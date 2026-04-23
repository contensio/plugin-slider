@php
    use Contensio\Slider\Models\Slider;
    try { $slCount = Slider::active()->count(); } catch (\Throwable) { $slCount = null; }
@endphp
<a href="{{ route('contensio-slider.index') }}"
   class="block bg-white border border-gray-200 rounded-xl p-5 hover:border-ember-400 hover:shadow-sm transition-all group">
    <div class="flex items-start justify-between gap-3">
        <div class="w-10 h-10 rounded-lg bg-ember-500/10 text-ember-600 flex items-center justify-center text-xl shrink-0">
            <i class="bi bi-images"></i>
        </div>
        @if($slCount !== null && $slCount > 0)
        <span class="text-sm font-semibold text-gray-400">{{ number_format($slCount) }} active</span>
        @endif
    </div>
    <p class="mt-3 font-semibold text-gray-900 group-hover:text-ember-600 transition-colors">
        {{ __('contensio-slider::contensio-slider.plugin_name') }}
    </p>
    <p class="mt-0.5 text-sm text-gray-500">
        {{ __('contensio-slider::contensio-slider.card.tagline') }}
    </p>
</a>
