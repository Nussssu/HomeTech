<?php

use App\Cms\Fields;

/*
| The 404 page. Rendered full-screen on its own (no header or footer) whenever an
| address does not exist. Edited in Admin → Pages → "Page not found (404)".
*/

return [

    'not-found' => [
        'label' => '404 screen',
        'group' => 'Heroes',
        'description' => 'Full-screen “page not found” design: large number, emblem divider and title over the night facade.',
        'templates' => ['page'],
        'fields' => [
            'number' => ['type' => 'text', 'label' => 'Large number', 'default' => '404', 'width' => 'third'],
            'title' => ['type' => 'html', 'label' => 'Title', 'default' => 'Page Not Found', 'width' => 'third', 'help' => 'Use <em>…</em> for the gold italic accent.'],
            'emblem' => ['type' => 'image', 'label' => 'Divider emblem', 'default' => 'assets/logo/logo-mark.png', 'width' => 'third'],
            'text' => ['type' => 'textarea', 'label' => 'Short message under the title (optional)', 'default' => ''],
            'buttons' => Fields::buttons('Buttons (optional)'),
            'image' => ['type' => 'image', 'label' => 'Facade image', 'default' => 'hero-facade-v2.webp', 'width' => 'half', 'help' => 'Shown along the bottom of the screen. A cut-out PNG or WebP works best.'],
            'alt' => ['type' => 'text', 'label' => 'Image description (alt text)', 'default' => 'Stone colonnade with lattice screens, lit warmly at night', 'width' => 'half'],
            'sky_color' => ['type' => 'text', 'label' => 'Sky colour', 'default' => '#141110', 'placeholder' => '#141110', 'width' => 'half'],
            'image_top' => ['type' => 'number', 'label' => 'Facade starts at (% of screen height)', 'default' => 58, 'width' => 'half', 'help' => 'Lower number = more of the building shows.'],
        ],
    ],
];
