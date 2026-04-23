<?php

return [

    'plugin_name'        => 'Sliders',
    'plugin_description' => 'Image and content sliders with titles, CTAs, autoplay.',

    'admin' => [
        'title'        => 'Sliders',
        'subtitle'     => 'Create and manage your sliders.',
        'new_slider'   => 'New slider',
        'empty'        => 'No sliders yet',
        'empty_hint'   => 'Create your first slider, then add slides to it.',
        'col_name'     => 'Name',
        'col_slug'     => 'Shortcode',
        'col_slides'   => 'Slides',
        'col_status'   => 'Status',
        'col_actions'  => 'Actions',
    ],

    'slider_form' => [
        'details_section'   => 'Slider details',
        'behavior_section'  => 'Behaviour',
        'appearance_section'=> 'Appearance',

        'name'          => 'Name',
        'autoplay'      => 'Autoplay',
        'autoplay_delay'=> 'Autoplay delay (seconds)',
        'transition'    => 'Transition',
        'transition_slide' => 'Slide',
        'transition_fade'  => 'Fade',
        'show_arrows'   => 'Show arrows',
        'show_dots'     => 'Show dots',
        'loop'          => 'Loop infinitely',
        'height'        => 'Height',
        'height_hint'   => 'Any CSS length, e.g. 480px, 60vh, 100%.',
        'is_active'     => 'Active',

        'save'          => 'Save slider',
        'save_changes'  => 'Save changes',
        'back'          => 'Back to sliders',
        'preview'       => 'Preview',
        'add_slide'     => 'Add slide',
        'slides_title'  => 'Slides',
        'no_slides'     => 'No slides yet. Add the first one!',
        'embed_label'   => 'Embed this slider',
        'embed_hint'    => 'Use this shortcode in a block or directly in a theme:',
    ],

    'slide_form' => [
        'content_section'    => 'Content',
        'media_section'      => 'Media',
        'cta_section'        => 'Call to action',
        'overlay_section'    => 'Overlay & text style',

        'title'           => 'Title',
        'subtitle'        => 'Subtitle',
        'description'     => 'Description',
        'image_url'       => 'Image URL',
        'image_alt'       => 'Image alt text',
        'cta_label'       => 'Button label',
        'cta_url'         => 'Button URL',
        'cta_target_blank'=> 'Open in new tab',
        'overlay_color'   => 'Overlay color',
        'overlay_opacity' => 'Overlay opacity (%)',
        'overlay_hint'    => 'A dark overlay makes white text easier to read over photos.',
        'text_position'   => 'Text alignment',
        'text_color'      => 'Text color',
        'left'            => 'Left',
        'center'          => 'Center',
        'right'           => 'Right',
        'sort_order'      => 'Sort order',
        'is_active'       => 'Active',

        'save'            => 'Save slide',
        'save_changes'    => 'Save changes',
        'back'            => 'Back to slider',

        'new_slide'       => 'New slide',
        'edit_slide'      => 'Edit slide',
    ],

    'flash' => [
        'slider_created' => 'Slider created.',
        'slider_updated' => 'Slider updated.',
        'slider_deleted' => 'Slider deleted.',
        'slide_created'  => 'Slide created.',
        'slide_updated'  => 'Slide updated.',
        'slide_deleted'  => 'Slide deleted.',
    ],

    'card' => [
        'tagline' => 'Image sliders with autoplay, arrows, dots, CTAs.',
    ],

    'confirm' => [
        'delete_slider' => 'Delete this slider and all its slides? This cannot be undone.',
        'delete_slide'  => 'Delete this slide?',
    ],

    'preview' => [
        'title' => 'Slider preview',
        'back'  => 'Back to editor',
    ],

    'public' => [
        'previous' => 'Previous slide',
        'next'     => 'Next slide',
        'go_to'    => 'Go to slide :n',
    ],
];
