<?php

// 404 page — shown whenever an address does not exist. Edit it in Admin → Pages.
return [
    'key' => 'not-found',
    'title' => 'Page not found (404)',
    'slug' => '404',
    'template' => 'page',
    'is_system' => true,
    'sort' => 99,
    'meta_title' => 'Page not found — HOME TECH Development Ltd',
    'meta_description' => 'The page you are looking for has moved or no longer exists. Explore HOME TECH residences or speak to a residence advisor.',
    'og_image' => 'pediment-sky.jpg',
    'enquire_href' => '/contact#enquire',
    'sections' => [
        ['type' => 'not-found', 'label' => '404 screen', 'data' => [
            'number' => '404',
            'title' => 'Page Not Found',
            'emblem' => 'assets/logo/logo-mark.png',
            'text' => '',
            'buttons' => [],
            'image' => 'hero-facade-v2.webp',
            'alt' => 'Stone colonnade with lattice screens, lit warmly at night',
            'sky_color' => '#141110',
            'image_top' => 58,
        ]],
    ],
];
