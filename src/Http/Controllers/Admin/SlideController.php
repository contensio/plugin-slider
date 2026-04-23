<?php

/**
 * Slider - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Slider\Http\Controllers\Admin;

use Contensio\Slider\Models\Slide;
use Contensio\Slider\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SlideController extends Controller
{
    public function create(int $sliderId)
    {
        $slider = Slider::findOrFail($sliderId);

        $slide = new Slide([
            'slider_id'        => $slider->id,
            'overlay_color'    => '#000000',
            'overlay_opacity'  => 30,
            'text_position'    => 'center',
            'text_color'       => '#ffffff',
            'cta_target_blank' => false,
            'is_active'        => true,
            'sort_order'       => ($slider->slides()->max('sort_order') ?? -1) + 1,
        ]);

        return view('contensio-slider::admin.slides.create', compact('slider', 'slide'));
    }

    public function store(Request $request, int $sliderId)
    {
        $slider = Slider::findOrFail($sliderId);
        $data   = $this->validated($request);
        $data['slider_id'] = $slider->id;

        Slide::create($data);

        return redirect()
            ->route('contensio-slider.edit', $slider->id)
            ->with('success', __('contensio-slider::contensio-slider.flash.slide_created'));
    }

    public function edit(int $sliderId, int $slideId)
    {
        $slider = Slider::findOrFail($sliderId);
        $slide  = Slide::where('slider_id', $slider->id)->findOrFail($slideId);

        return view('contensio-slider::admin.slides.edit', compact('slider', 'slide'));
    }

    public function update(Request $request, int $sliderId, int $slideId)
    {
        $slider = Slider::findOrFail($sliderId);
        $slide  = Slide::where('slider_id', $slider->id)->findOrFail($slideId);

        $slide->update($this->validated($request));

        return redirect()
            ->route('contensio-slider.edit', $slider->id)
            ->with('success', __('contensio-slider::contensio-slider.flash.slide_updated'));
    }

    public function destroy(int $sliderId, int $slideId)
    {
        $slide = Slide::where('slider_id', $sliderId)->findOrFail($slideId);
        $slide->delete();

        return redirect()
            ->route('contensio-slider.edit', $sliderId)
            ->with('success', __('contensio-slider::contensio-slider.flash.slide_deleted'));
    }

    public function reorder(Request $request, int $sliderId)
    {
        $ids = (array) $request->input('ids', []);

        foreach ($ids as $position => $id) {
            Slide::where('slider_id', $sliderId)
                ->where('id', (int) $id)
                ->update(['sort_order' => $position]);
        }

        return response()->json(['ok' => true]);
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'title'            => 'nullable|string|max:200',
            'subtitle'         => 'nullable|string|max:200',
            'description'      => 'nullable|string|max:5000',
            'image_url'        => 'nullable|url|max:500',
            'image_alt'        => 'nullable|string|max:255',
            'cta_label'        => 'nullable|string|max:80',
            'cta_url'          => 'nullable|url|max:500',
            'cta_target_blank' => 'nullable|boolean',
            'overlay_color'    => 'required|string|max:20',
            'overlay_opacity'  => 'required|integer|min:0|max:100',
            'text_position'    => 'required|in:left,center,right',
            'text_color'       => 'required|string|max:20',
            'sort_order'       => 'nullable|integer|min:0',
            'is_active'        => 'nullable|boolean',
        ]);

        foreach (['title', 'subtitle', 'image_alt', 'cta_label'] as $k) {
            if (isset($data[$k]) && $data[$k] !== null) $data[$k] = strip_tags(trim($data[$k]));
        }
        if (isset($data['description'])) $data['description'] = trim($data['description']);

        $data['cta_target_blank'] = (bool) ($data['cta_target_blank'] ?? false);
        $data['is_active']        = (bool) ($data['is_active'] ?? false);
        $data['sort_order']       = (int)  ($data['sort_order'] ?? 0);

        return $data;
    }
}
