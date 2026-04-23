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
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Slider extends Model
{
    protected $table = 'contensio_sliders';

    protected $fillable = [
        'name', 'slug',
        'autoplay', 'autoplay_delay',
        'transition', 'show_arrows', 'show_dots', 'loop',
        'height', 'is_active',
    ];

    protected $casts = [
        'autoplay'    => 'boolean',
        'show_arrows' => 'boolean',
        'show_dots'   => 'boolean',
        'loop'        => 'boolean',
        'is_active'   => 'boolean',
    ];

    public function slides(): HasMany
    {
        return $this->hasMany(Slide::class, 'slider_id')->orderBy('sort_order')->orderBy('id');
    }

    public function activeSlides(): HasMany
    {
        return $this->slides()->where('is_active', true);
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }

    public static function generateSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'slider';
        $slug = $base;
        $i    = 1;
        while (static::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()
        ) {
            $slug = $base . '-' . (++$i);
        }
        return $slug;
    }
}
