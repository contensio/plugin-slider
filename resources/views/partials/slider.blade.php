@php
    // Usage: @include('contensio-slider::partials.slider', ['slug' => 'hero'])
    //    or: @include('contensio-slider::partials.slider', ['id' => 1])

    use Contensio\Slider\Models\Slider;

    $slider = null;
    try {
        if (isset($slug)) {
            $slider = Slider::active()->with('activeSlides')->where('slug', $slug)->first();
        } elseif (isset($id)) {
            $slider = Slider::active()->with('activeSlides')->find((int) $id);
        }
    } catch (\Throwable) {
        $slider = null;
    }

    if (!$slider || $slider->activeSlides->isEmpty()) {
        return;
    }

    $ns     = 'contensio-slider';
    $cssUrl = asset('vendor/' . $ns . '/css/' . $ns . '.css');
    $jsUrl  = asset('vendor/' . $ns . '/js/'  . $ns . '.js');
@endphp

@once
<link rel="stylesheet" href="{{ $cssUrl }}">
<script src="{{ $jsUrl }}" defer></script>
@endonce

<div class="cs-slider"
     style="height: {{ e($slider->height) }};"
     data-autoplay="{{ $slider->autoplay ? '1' : '0' }}"
     data-delay="{{ $slider->autoplay_delay }}"
     data-loop="{{ $slider->loop ? '1' : '0' }}"
     data-transition="{{ $slider->transition }}"
     aria-roledescription="carousel">
    <div class="cs-track">
        @foreach($slider->activeSlides as $slide)
        @php
            $bg = $slide->image_url ? "background-image: url('" . addslashes($slide->image_url) . "');" : '';
            $rgba = 'rgba(0,0,0,' . ((int) $slide->overlay_opacity / 100) . ')';
            if (preg_match('/^#([0-9a-f]{6})$/i', (string) $slide->overlay_color, $m)) {
                $r = hexdec(substr($m[1], 0, 2));
                $g = hexdec(substr($m[1], 2, 2));
                $b = hexdec(substr($m[1], 4, 2));
                $rgba = "rgba($r,$g,$b," . ((int) $slide->overlay_opacity / 100) . ')';
            }
        @endphp
        <div class="cs-slide" data-align="{{ $slide->text_position }}" style="{{ $bg }} color: {{ e($slide->text_color) }};">
            <div class="cs-overlay" style="background: {{ $rgba }};"></div>
            <div class="cs-slide-content">
                @if($slide->subtitle)
                <p class="cs-slide-subtitle">{{ $slide->subtitle }}</p>
                @endif
                @if($slide->title)
                <h2 class="cs-slide-title">{{ $slide->title }}</h2>
                @endif
                @if($slide->description)
                <div class="cs-slide-description">{!! nl2br(e($slide->description)) !!}</div>
                @endif
                @if($slide->cta_label && $slide->cta_url)
                <a class="cs-slide-cta" href="{{ $slide->cta_url }}"
                   @if($slide->cta_target_blank) target="_blank" rel="noopener" @endif>
                    {{ $slide->cta_label }}
                </a>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    @if($slider->show_arrows && $slider->activeSlides->count() > 1)
    <button type="button" class="cs-arrow cs-prev" aria-label="{{ __('contensio-slider::contensio-slider.public.previous') }}">
        <i class="bi bi-chevron-left">&#8249;</i>
    </button>
    <button type="button" class="cs-arrow cs-next" aria-label="{{ __('contensio-slider::contensio-slider.public.next') }}">
        <i class="bi bi-chevron-right">&#8250;</i>
    </button>
    @endif

    @if($slider->show_dots && $slider->activeSlides->count() > 1)
    <div class="cs-dots">
        @foreach($slider->activeSlides as $i => $slide)
        <button type="button" class="cs-dot {{ $i === 0 ? 'is-active' : '' }}"
                aria-label="{{ __('contensio-slider::contensio-slider.public.go_to', ['n' => $i + 1]) }}"></button>
        @endforeach
    </div>
    @endif
</div>
