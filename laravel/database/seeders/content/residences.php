<?php

// Residences list page — seeded from the original hand-written template.
return [
    'key' => 'residences',
    'title' => 'Residences',
    'slug' => 'residences',
    'template' => 'page',
    'is_system' => true,
    'sort' => 3,
    'meta_title' => 'Residences — HOME TECH Development Ltd',
    'meta_description' => 'Signature residences by HOME TECH in Gulshan, Banani and Baridhara: classical architecture, modern intelligence and quiet luxury.',
    'og_image' => 'tower-sunset.jpg',
    'sections' => [
        ['type' => 'page-hero', 'label' => 'Hero', 'data' => [
            'image' => 'dhaka-aerial.jpg',
            'alt' => 'Aerial view of Dhaka at dusk',
            'lines' => [['text' => 'Addresses of'], ['text' => '<em>distinction.</em>']],
            'lede' => 'A small, deliberate collection of residences in the city’s most coveted neighbourhoods, each composed in one of the three classical orders.',
            'buttons' => [['label' => 'View the Collection', 'url' => '#collection', 'style' => 'btn--light']],
            'crumb' => 'Residences', 'numeral' => 'II', 'chapter' => 'The Collection',
            'parent_label' => '', 'parent_url' => '',
            'scroll_label' => 'Scroll to discover', 'scroll_target' => '#intro', 'short' => false,
        ]],
        ['type' => 'residences-collection', 'label' => 'Collection', 'data' => [
            'anchor' => 'intro', 'head_anchor' => 'collection',
            'eyebrow' => 'Signature Residences',
            'title' => 'The <em>collection</em>',
            'card_alt' => '{residence} residential tower',
            'price_label' => 'Price on request',
            'facts_count' => 3,
            'show_more' => true,
            'more_small' => 'Coming 2027', 'more_title' => 'Bashundhara', 'more_em' => '& Dhanmondi',
            'more_url' => '/contact', 'more_column' => 'ionic',
            'empty_text' => 'No residences match this filter yet.',
        ]],
        ['type' => 'benefits', 'label' => 'Every residence includes', 'data' => [
            'eyebrow' => 'The HOME TECH Standard', 'head_layout' => 'split',
            'title' => 'In every residence,<br><em>without exception.</em>', 'lede' => '',
            'items' => [
                ['icon' => 'columns', 'title' => 'Seismic structure', 'text' => 'Designed to BNBC 2020, deep-pile foundations and a third-party structural audit.'],
                ['icon' => 'rooms', 'title' => 'Generous volumes', 'text' => '3.3 m floor-to-floor heights, cross-ventilation and natural light in every room.'],
                ['icon' => 'bulb', 'title' => 'Smart home', 'text' => 'Lighting scenes, zoned climate, smart access and a concierge app as standard.'],
                ['icon' => 'shield', 'title' => 'Total security', 'text' => '24/7 CCTV, video intercom, trained guards and full generator back-up.'],
            ],
            'hover' => true,
            'background' => 'bg-parchment', 'anchor' => '', 'no_top_padding' => false,
        ]],
        ['type' => 'residences-addresses', 'label' => 'Neighbourhoods', 'data' => [
            'eyebrow' => 'Neighbourhoods', 'head_layout' => 'split',
            'title' => 'Dhaka’s most <em>coveted</em> neighbourhoods', 'lede' => '',
            'arrow' => '→',
        ]],
        ['type' => 'cta', 'label' => 'Closing CTA', 'data' => [
            'image' => 'rooftop-pool.jpg',
            'eyebrow' => 'Private Viewing',
            'title' => 'Find the residence<br><em>made for you.</em>',
            'lede' => 'Tell us how your family lives and a residence advisor will shortlist layouts, views and floors that suit you.',
            'buttons' => [
                ['label' => 'Book a Private Viewing', 'url' => '/contact', 'style' => 'btn--light'],
                ['label' => 'The Buying Journey', 'url' => '/buyers', 'style' => 'btn--ghost-light'],
            ],
        ]],
    ],
];
