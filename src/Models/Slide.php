<?php

/**
 * Slider - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Slider\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Slide extends Model
{
    protected $table = 'contensio_slider_slides';

    protected $fillable = [
        'slider_id',
        'title', 'subtitle', 'description',
        'image_url', 'image_alt',
        'cta_label', 'cta_url', 'cta_target_blank',
        'overlay_color', 'overlay_opacity',
        'text_position', 'text_color',
        'sort_order', 'is_active',
    ];

    protected $casts = [
        'cta_target_blank' => 'boolean',
        'is_active'        => 'boolean',
        'overlay_opacity'  => 'integer',
    ];

    public function slider(): BelongsTo
    {
        return $this->belongsTo(Slider::class, 'slider_id');
    }
}
