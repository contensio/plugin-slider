<?php

/**
 * Slider - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Slider;

use Contensio\Support\Hook;
use Illuminate\Support\ServiceProvider;

class SliderServiceProvider extends ServiceProvider
{
    protected string $ns = 'contensio-slider';

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', $this->ns);
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
        $this->loadTranslationsFrom(__DIR__ . '/../lang', $this->ns);

        $this->publishes([
            __DIR__ . '/../public' => public_path('vendor/' . $this->ns),
        ], $this->ns . '-assets');

        Hook::add('contensio/admin/settings-cards', function () {
            return view($this->ns . '::partials.settings-hub-card')->render();
        });
    }

    public function onInstall(): void
    {
        try {
            \Contensio\Models\BlockType::firstOrCreate(
                ['name' => 'slider'],
                [
                    'label'       => 'Slider',
                    'icon'        => 'bi-images',
                    'description' => 'Embed a slider created in Tools > Sliders.',
                    'category'    => 'media',
                    'is_core'     => false,
                    'plugin'      => 'contensio/plugin-slider',
                    'is_active'   => true,
                ]
            );
        } catch (\Throwable) {}
    }
}
