<?php

use Contensio\Slider\Http\Controllers\Admin\SlideController;
use Contensio\Slider\Http\Controllers\Admin\SliderController;
use Illuminate\Support\Facades\Route;

Route::prefix(config('contensio.route_prefix', 'account'))
    ->middleware(['web', 'contensio.auth', 'contensio.admin'])
    ->group(function () {

        // Sliders
        Route::get('/sliders',              [SliderController::class, 'index'])  ->name('contensio-slider.index');
        Route::get('/sliders/create',       [SliderController::class, 'create']) ->name('contensio-slider.create');
        Route::post('/sliders',             [SliderController::class, 'store'])  ->name('contensio-slider.store');
        Route::get('/sliders/{id}/edit',    [SliderController::class, 'edit'])   ->name('contensio-slider.edit');
        Route::put('/sliders/{id}',         [SliderController::class, 'update']) ->name('contensio-slider.update');
        Route::delete('/sliders/{id}',      [SliderController::class, 'destroy'])->name('contensio-slider.destroy');
        Route::get('/sliders/{id}/preview', [SliderController::class, 'preview'])->name('contensio-slider.preview');

        // Slides (nested under slider)
        Route::get('/sliders/{sliderId}/slides/create',               [SlideController::class, 'create'])  ->name('contensio-slider.slides.create');
        Route::post('/sliders/{sliderId}/slides',                     [SlideController::class, 'store'])   ->name('contensio-slider.slides.store');
        Route::get('/sliders/{sliderId}/slides/{slideId}/edit',       [SlideController::class, 'edit'])    ->name('contensio-slider.slides.edit');
        Route::put('/sliders/{sliderId}/slides/{slideId}',            [SlideController::class, 'update'])  ->name('contensio-slider.slides.update');
        Route::delete('/sliders/{sliderId}/slides/{slideId}',         [SlideController::class, 'destroy']) ->name('contensio-slider.slides.destroy');
        Route::post('/sliders/{sliderId}/slides/reorder',             [SlideController::class, 'reorder']) ->name('contensio-slider.slides.reorder');
    });
