<?php

use App\Cms\Fields;

/*
| Home page widgets. Views: resources/views/widgets/home-*.blade.php
| These rely on the home page script (assets/js/main.js), so they are limited to the home template.
*/

$tab = fn (string $name) => [
    "{$name}_title" => ['type' => 'text', 'label' => 'Tab title', 'width' => 'half'],
    "{$name}_label" => ['type' => 'text', 'label' => 'Panel heading', 'width' => 'half'],
    "{$name}_desc" => ['type' => 'textarea', 'label' => 'Tab description'],
];

return [

    'home-hero' => [
        'label' => 'Home hero',
        'group' => 'Heroes',
        'description' => 'Full-screen opening with the large title, building image, buttons and teaser.',
        'templates' => ['home'],
        'fields' => [
            'lines' => ['type' => 'repeater', 'label' => 'Title lines', 'item_label' => 'text', 'fields' => [
                'text' => ['type' => 'html', 'label' => 'Line', 'help' => 'Use <em>…</em> for the italic accent.'],
            ]],
            'image' => ['type' => 'image', 'label' => 'Building image (desktop)', 'width' => 'half'],
            'image_mobile' => ['type' => 'image', 'label' => 'Mobile image', 'width' => 'half', 'help' => 'Shown on phones and tablets (960px and below).'],
            'alt' => ['type' => 'text', 'label' => 'Image description (alt text)', 'width' => 'half'],
            'lede' => ['type' => 'textarea', 'label' => 'Intro text'],
            'buttons' => Fields::buttons(),
            'scroll_label' => ['type' => 'text', 'label' => 'Scroll cue text', 'width' => 'half'],
            'scroll_target' => ['type' => 'url', 'label' => 'Scroll cue target', 'width' => 'half'],
            'teaser_image' => ['type' => 'image', 'label' => 'Teaser thumbnail', 'width' => 'half'],
            'teaser_url' => ['type' => 'url', 'label' => 'Teaser link', 'width' => 'half'],
            'teaser_small' => ['type' => 'text', 'label' => 'Teaser small text', 'width' => 'half'],
            'teaser_text' => ['type' => 'html', 'label' => 'Teaser text', 'width' => 'half'],
        ],
    ],

    'home-manifesto' => [
        'label' => 'Philosophy statement',
        'group' => 'Content',
        'description' => 'Large statement with column ornament, a paragraph and a link.',
        'templates' => ['home'],
        'fields' => [
            'anchor' => ['type' => 'text', 'label' => 'Anchor ID', 'width' => 'half'],
            'ornament' => ['type' => 'select', 'label' => 'Column ornament', 'options' => Fields::ORDERS + ['' => 'None'], 'width' => 'half'],
            'eyebrow' => ['type' => 'text', 'label' => 'Eyebrow'],
            'text' => ['type' => 'htmlarea', 'label' => 'Statement'],
            'aside' => ['type' => 'textarea', 'label' => 'Supporting paragraph'],
            'link_label' => ['type' => 'text', 'label' => 'Link text', 'width' => 'half'],
            'link_url' => ['type' => 'url', 'label' => 'Link', 'width' => 'half'],
        ],
    ],

    'home-orders' => [
        'label' => 'The three orders',
        'group' => 'Content',
        'description' => 'Sticky animated column beside the Doric, Ionic and Corinthian stories.',
        'templates' => ['home'],
        'fields' => [
            'eyebrow' => ['type' => 'text', 'label' => 'Eyebrow'],
            'title' => ['type' => 'html', 'label' => 'Title'],
            'items' => ['type' => 'repeater', 'label' => 'Orders', 'item_label' => 'name', 'max' => 3, 'help' => 'Exactly three orders; the animation counts I – III.', 'fields' => [
                'column' => ['type' => 'select', 'label' => 'Column', 'options' => Fields::ORDERS, 'width' => 'third'],
                'name' => ['type' => 'text', 'label' => 'Name', 'width' => 'third'],
                'virtue' => ['type' => 'text', 'label' => 'Virtue', 'width' => 'third'],
                'body' => ['type' => 'textarea', 'label' => 'Text'],
                'facts' => ['type' => 'repeater', 'label' => 'Facts', 'item_label' => 'text', 'fields' => [
                    'text' => ['type' => 'text', 'label' => 'Fact'],
                ]],
            ]],
        ],
    ],

    'home-residences' => [
        'label' => 'Residences slider',
        'group' => 'Residences',
        'description' => 'Horizontal scrolling cards of every published residence (from Projects).',
        'templates' => ['home'],
        'source' => 'featured-residences',
        'fields' => [
            'anchor' => ['type' => 'text', 'label' => 'Anchor ID', 'width' => 'half'],
            'eyebrow' => ['type' => 'text', 'label' => 'Eyebrow', 'width' => 'half'],
            'title' => ['type' => 'html', 'label' => 'Title'],
            'link_label' => ['type' => 'text', 'label' => '"All residences" link text', 'width' => 'half'],
            'link_url' => ['type' => 'url', 'label' => '"All residences" link', 'width' => 'half'],
            'price_label' => ['type' => 'text', 'label' => 'Price line on each card', 'width' => 'half'],
            'more_text' => ['type' => 'html', 'label' => 'Last card text', 'width' => 'half'],
        ],
    ],

    'home-smart' => [
        'label' => 'Smart home demo',
        'group' => 'Content',
        'description' => 'Interactive smart-home panel with six feature tabs.',
        'templates' => ['home'],
        'fields' => Fields::head() + [
            'anchor' => ['type' => 'text', 'label' => 'Anchor ID', 'width' => 'half'],
            'status' => ['type' => 'text', 'label' => 'Status bar text', 'width' => 'half'],
            'image' => ['type' => 'image', 'label' => 'Room image (desktop)', 'width' => 'half'],
            'image_mobile' => ['type' => 'image', 'label' => 'Mobile image', 'width' => 'half', 'help' => 'Shown on phones and tablets (960px and below).'],
            'alt' => ['type' => 'text', 'label' => 'Image description', 'width' => 'half'],
        ]
            + $tab('lighting') + $tab('climate') + $tab('access') + $tab('security') + $tab('energy') + $tab('concierge') + [
            'climate_note' => ['type' => 'text', 'label' => 'Climate note (before the PM2.5 figure)'],
            'access_note' => ['type' => 'text', 'label' => 'Access note', 'width' => 'half'],
            'access_pass' => ['type' => 'text', 'label' => 'Visitor pass button', 'width' => 'half'],
            'cams' => ['type' => 'repeater', 'label' => 'Security cameras', 'item_label' => 'text', 'fields' => [
                'text' => ['type' => 'text', 'label' => 'Camera'],
            ]],
            'security_note' => ['type' => 'text', 'label' => 'Security note'],
            'energy_note' => ['type' => 'text', 'label' => 'Energy note', 'width' => 'half'],
            'energy_button' => ['type' => 'text', 'label' => 'Power cut button', 'width' => 'half'],
            'concierge_empty' => ['type' => 'text', 'label' => 'Concierge hint'],
        ],
    ],

    'home-signature' => [
        'label' => 'Signature story',
        'group' => 'Content',
        'description' => 'Pinned scroll story of images and four craft chapters.',
        'templates' => ['home'],
        'fields' => [
            'anchor' => ['type' => 'text', 'label' => 'Anchor ID', 'width' => 'half'],
            'eyebrow' => ['type' => 'text', 'label' => 'Eyebrow', 'width' => 'half'],
            'title_1' => ['type' => 'html', 'label' => 'Title line 1', 'width' => 'half'],
            'title_2' => ['type' => 'html', 'label' => 'Title line 2', 'width' => 'half'],
            'items' => ['type' => 'repeater', 'label' => 'Chapters', 'item_label' => 'kicker', 'help' => 'Each chapter shows its own image.', 'fields' => [
                'image' => ['type' => 'image', 'label' => 'Desktop image', 'width' => 'half'],
                'image_mobile' => ['type' => 'image', 'label' => 'Mobile image', 'width' => 'half', 'help' => 'Shown on phones and tablets (960px and below).'],
                'alt' => ['type' => 'text', 'label' => 'Image description', 'width' => 'half'],
                'kicker' => ['type' => 'text', 'label' => 'Kicker', 'width' => 'half'],
                'title' => ['type' => 'html', 'label' => 'Title', 'width' => 'half'],
                'text' => ['type' => 'textarea', 'label' => 'Text'],
                'meta' => ['type' => 'text', 'label' => 'Small caption'],
                'button_label' => ['type' => 'text', 'label' => 'Button text (optional)', 'width' => 'half'],
                'button_url' => ['type' => 'url', 'label' => 'Button link', 'width' => 'half'],
            ]],
            'foot_label' => ['type' => 'text', 'label' => 'Counter label'],
        ],
    ],

    'home-addresses' => [
        'label' => 'Neighbourhoods list',
        'group' => 'Residences',
        'description' => 'Numbered list of neighbourhoods with hover image. Add, edit and reorder the neighbourhoods below.',
        'templates' => ['home'],
        'fields' => Fields::head() + [
            'link' => ['type' => 'toggle', 'label' => 'Link each neighbourhood to its residence'],
        ],
    ],

    'home-journey' => [
        'label' => 'Four steps + NRB',
        'group' => 'Lists',
        'description' => 'Centred steps with the "Living abroad?" NRB note.',
        'templates' => ['home'],
        'fields' => [
            'anchor' => ['type' => 'text', 'label' => 'Anchor ID', 'width' => 'half'],
            'eyebrow' => ['type' => 'text', 'label' => 'Eyebrow', 'width' => 'half'],
            'title' => ['type' => 'html', 'label' => 'Title'],
            'steps' => ['type' => 'repeater', 'label' => 'Steps', 'item_label' => 'title', 'fields' => [
                'numeral' => ['type' => 'text', 'label' => 'Numeral', 'width' => 'third'],
                'title' => ['type' => 'text', 'label' => 'Title', 'width' => 'third'],
                'text' => ['type' => 'textarea', 'label' => 'Text'],
            ]],
            'nrb_text' => ['type' => 'htmlarea', 'label' => 'NRB note', 'help' => 'Use <strong>…</strong> for the bold opening.'],
            'nrb_link_label' => ['type' => 'text', 'label' => 'NRB link text', 'width' => 'half'],
            'nrb_link_url' => ['type' => 'url', 'label' => 'NRB link', 'width' => 'half'],
        ],
    ],

    'home-landowners' => [
        'label' => 'Landowners banner',
        'group' => 'Calls to action',
        'description' => 'Full-width image banner inviting landowners.',
        'templates' => ['home'],
        'fields' => [
            'anchor' => ['type' => 'text', 'label' => 'Anchor ID', 'width' => 'half'],
            'eyebrow' => ['type' => 'text', 'label' => 'Eyebrow', 'width' => 'half'],
            'image' => ['type' => 'image', 'label' => 'Background image (desktop)', 'width' => 'half'],
            'image_mobile' => ['type' => 'image', 'label' => 'Mobile image', 'width' => 'half', 'help' => 'Shown on phones and tablets (960px and below).'],
            'alt' => ['type' => 'text', 'label' => 'Image description', 'width' => 'half'],
            'title' => ['type' => 'html', 'label' => 'Title'],
            'lede' => ['type' => 'textarea', 'label' => 'Text'],
            'buttons' => Fields::buttons(),
        ],
    ],

    'home-enquiry' => [
        'label' => 'Home enquiry form',
        'group' => 'Forms',
        'description' => 'Contact details beside the consultation form. Submissions arrive in Leads.',
        'templates' => ['home'],
        'fields' => [
            'anchor' => ['type' => 'text', 'label' => 'Anchor ID', 'width' => 'half'],
            'eyebrow' => ['type' => 'text', 'label' => 'Eyebrow', 'width' => 'half'],
            'title' => ['type' => 'html', 'label' => 'Title'],
            'lede' => ['type' => 'textarea', 'label' => 'Intro text'],
            'contacts' => ['type' => 'repeater', 'label' => 'Contact details', 'item_label' => 'label', 'help' => 'Tokens: {phone} {phone_href} {whatsapp} {email} {address} {city}. A text on several lines shows as an address.', 'fields' => [
                'label' => ['type' => 'text', 'label' => 'Label', 'width' => 'third'],
                'text' => ['type' => 'textarea', 'label' => 'Text', 'width' => 'third'],
                'url' => ['type' => 'url', 'label' => 'Link (optional)', 'width' => 'third'],
            ]],
            'button' => ['type' => 'text', 'label' => 'Submit button text', 'help' => 'Empty = default from Settings → Forms.'],
        ],
    ],
];
