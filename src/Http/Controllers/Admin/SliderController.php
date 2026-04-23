<?php

/**
 * Slider - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Slider\Http\Controllers\Admin;

use Contensio\Slider\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SliderController extends Controller
{
    public function index()
    {
        $sliders = Slider::withCount('slides')->latest()->get();

        return view('contensio-slider::admin.sliders.index', compact('sliders'));
    }

    public function create()
    {
        $slider = new Slider([
            'autoplay'       => true,
            'autoplay_delay' => 5,
            'transition'     => 'slide',
            'show_arrows'    => true,
            'show_dots'      => true,
            'loop'           => true,
            'height'         => '480px',
            'is_active'      => true,
        ]);

        return view('contensio-slider::admin.sliders.create', compact('slider'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = Slider::generateSlug($data['name']);

        $slider = Slider::create($data);

        return redirect()
            ->route('contensio-slider.edit', $slider->id)
            ->with('success', __('contensio-slider::contensio-slider.flash.slider_created'));
    }

    public function edit(int $id)
    {
        $slider = Slider::with('slides')->findOrFail($id);

        return view('contensio-slider::admin.sliders.edit', compact('slider'));
    }

    public function update(Request $request, int $id)
    {
        $slider = Slider::findOrFail($id);
        $data   = $this->validated($request);

        if ($data['name'] !== $slider->name) {
            $data['slug'] = Slider::generateSlug($data['name'], $slider->id);
        }

        $slider->update($data);

        return redirect()
            ->route('contensio-slider.edit', $slider->id)
            ->with('success', __('contensio-slider::contensio-slider.flash.slider_updated'));
    }

    public function destroy(int $id)
    {
        Slider::findOrFail($id)->delete();

        return redirect()
            ->route('contensio-slider.index')
            ->with('success', __('contensio-slider::contensio-slider.flash.slider_deleted'));
    }

    public function preview(int $id)
    {
        $slider = Slider::with('activeSlides')->findOrFail($id);

        return view('contensio-slider::admin.sliders.preview', compact('slider'));
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'name'           => 'required|string|max:150',
            'autoplay'       => 'nullable|boolean',
            'autoplay_delay' => 'required|integer|min:1|max:60',
            'transition'     => 'required|in:slide,fade',
            'show_arrows'    => 'nullable|boolean',
            'show_dots'      => 'nullable|boolean',
            'loop'           => 'nullable|boolean',
            'height'         => 'required|string|max:20',
            'is_active'      => 'nullable|boolean',
        ]);

        $data['name']        = strip_tags(trim($data['name']));
        $data['autoplay']    = (bool) ($data['autoplay']    ?? false);
        $data['show_arrows'] = (bool) ($data['show_arrows'] ?? false);
        $data['show_dots']   = (bool) ($data['show_dots']   ?? false);
        $data['loop']        = (bool) ($data['loop']        ?? false);
        $data['is_active']   = (bool) ($data['is_active']   ?? false);
        $data['height']      = preg_replace('/\s+/', '', $data['height']);

        return $data;
    }
}
