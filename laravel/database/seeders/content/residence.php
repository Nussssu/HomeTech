<?php

// Residence detail template — one layout shared by every residence.
// Residence data (name, facts, units, gallery …) is edited under Admin → Residences.
return [
    'key' => 'residence',
    'title' => 'Residence detail',
    'slug' => 'residences/_detail',
    'template' => 'residence',
    'is_system' => true,
    'sort' => 4,
    'meta_title' => '{residence}, {area} — HOME TECH Development Ltd',
    'meta_description' => '{tagline} {summary}',
    'og_image' => null,
    'sections' => [
        ['type' => 'residence-hero', 'label' => 'Hero', 'data' => [
            'alt' => '{residence} residential tower',
            'buttons' => [
                ['label' => 'Book a Private Viewing', 'url' => '#enquire', 'style' => 'btn--light'],
                ['label' => 'Residence Types', 'url' => '#plans', 'style' => 'btn--ghost-light'],
            ],
            'parent_label' => 'Residences', 'parent_url' => '/residences',
            'scroll_label' => 'Scroll to discover', 'scroll_target' => '#intro',
            'italic_last_word' => true,
        ]],
        ['type' => 'residence-facts', 'label' => 'Key facts', 'data' => [
            'anchor' => 'intro',
        ]],
        ['type' => 'residence-overview', 'label' => 'Overview', 'data' => [
            'anchor' => '',
            'eyebrow' => 'The {order} Order · {virtue}',
            'note' => 'Price on request. Residences are released in limited numbers; speak to an advisor for current availability, floors and views.',
        ]],
        ['type' => 'residence-gallery', 'label' => 'Gallery', 'data' => [
            'eyebrow' => 'Inside {residence}',
            'title' => 'Crafted in stone.<br><em>Finished by hand.</em>',
            'lede' => 'Imported marble, solid brass and European sanitaryware, selected slab by slab and installed by specialist teams. Images are representative of the HOME TECH finish.',
            'default_caption' => 'Interior',
            'captions' => [
                ['image' => 'grand-hall.jpg', 'caption' => 'Grand lobby'],
                ['image' => 'living-chandelier.jpg', 'caption' => 'Living salon'],
                ['image' => 'bath-marble.jpg', 'caption' => 'Master bath'],
                ['image' => 'rooftop-pool.jpg', 'caption' => 'Rooftop pool'],
                ['image' => 'living-warm.jpg', 'caption' => 'Living room'],
                ['image' => 'kitchen-marble.jpg', 'caption' => 'Kitchen'],
                ['image' => 'staircase-marble.jpg', 'caption' => 'Marble staircase'],
                ['image' => 'living-soft.jpg', 'caption' => 'Family lounge'],
            ],
        ]],
        ['type' => 'residence-plans', 'label' => 'Residence types', 'data' => [
            'eyebrow' => 'Residence Types', 'head_layout' => 'split',
            'title' => 'Plans, <em>composed.</em>',
            'lede' => 'Every layout is designed around privacy, cross-ventilation and light. Detailed floor plans are shared during a private consultation.',
            'anchor' => 'plans',
            'label_layout' => 'Layout', 'label_size' => 'Size', 'label_floors' => 'Floors',
            'link_label' => 'Request plan', 'link_url' => '#enquire',
        ]],
        ['type' => 'residence-location', 'label' => 'Location', 'data' => [
            'eyebrow' => 'The Address',
            'title' => '{area},<br><em>at your doorstep.</em>',
            'lede' => '{location}. Among embassies, clubs, international schools and tree-lined avenues, with the city’s essentials minutes away.',
        ]],
        ['type' => 'cta', 'label' => 'Closing CTA', 'data' => [
            'image' => '',
            'eyebrow' => 'Visit the Sales Lounge',
            'title' => 'See {residence}<br><em>before it rises.</em>',
            'lede' => 'Explore the model, floor plans and Signature finishes for {residence} with a residence advisor at our Gulshan sales lounge.',
            'buttons' => [
                ['label' => 'Book a Private Viewing', 'url' => '#enquire', 'style' => 'btn--light'],
                ['label' => 'The Buying Journey', 'url' => '/buyers', 'style' => 'btn--ghost-light'],
            ],
        ]],
        ['type' => 'enquiry', 'label' => 'Enquiry', 'data' => [
            'anchor' => 'enquire', 'form_anchor' => '',
            'eyebrow' => 'Private Viewing',
            'title' => 'Visit <em>{residence}</em>',
            'lede' => 'Share a few details and a residence advisor will reach out within one business day with availability, floor plans and pricing.',
            'contacts' => [
                ['label' => 'Hotline', 'text' => '{phone}', 'url' => '{phone_href}'],
                ['label' => 'WhatsApp', 'text' => '{phone}', 'url' => '{whatsapp}'],
                ['label' => 'Status', 'text' => '{status}', 'url' => ''],
            ],
            'form_type' => 'buyer',
            'button' => '',
            'preselect' => true,
        ]],
        ['type' => 'residence-next', 'label' => 'Next residence', 'data' => [
            'eyebrow' => 'Next Address',
        ]],
    ],
];
