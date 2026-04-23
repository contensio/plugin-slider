<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contensio_sliders', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('slug', 180)->unique();
            $table->boolean('autoplay')->default(true);
            $table->unsignedSmallInteger('autoplay_delay')->default(5)->comment('Seconds between auto advances');
            $table->enum('transition', ['slide', 'fade'])->default('slide');
            $table->boolean('show_arrows')->default(true);
            $table->boolean('show_dots')->default(true);
            $table->boolean('loop')->default(true);
            $table->string('height', 20)->default('480px')
                  ->comment('Any CSS length, e.g. 480px, 60vh, auto');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('contensio_slider_slides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('slider_id')->constrained('contensio_sliders')->cascadeOnDelete();
            $table->string('title', 200)->nullable();
            $table->string('subtitle', 200)->nullable();
            $table->text('description')->nullable();
            $table->string('image_url', 500)->nullable();
            $table->string('image_alt', 255)->nullable();
            $table->string('cta_label', 80)->nullable();
            $table->string('cta_url', 500)->nullable();
            $table->boolean('cta_target_blank')->default(false);
            $table->string('overlay_color', 20)->default('#000000');
            $table->unsignedTinyInteger('overlay_opacity')->default(30)->comment('0-100 percent');
            $table->enum('text_position', ['left', 'center', 'right'])->default('center');
            $table->string('text_color', 20)->default('#ffffff');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['slider_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contensio_slider_slides');
        Schema::dropIfExists('contensio_sliders');
    }
};
