<?php

use App\Cms\Fields;

/*
| Widgets for the Residences list page (residences-*) and the residence detail
| template (residence-*). Residence data itself (name, facts, units, gallery …)
| is edited under Admin → Residences; these widgets hold the surrounding wording.
|
| Tokens on detail widgets: {residence} {area} {location} {status} {order} {virtue} {tagline}
*/

return [

    // ---------------------------------------------------------------- list page

    'residences-collection' => [
        'label' => 'Residences grid',
        'group' => 'Residences',
        'description' => 'Dark section listing every published residence as a card, plus a "coming soon" card.',
        'templates' => ['page'],
        'source' => 'residences',
        'fields' => [
            'anchor' => ['type' => 'text', 'label' => 'Section anchor ID', 'default' => 'intro', 'width' => 'half'],
            'head_anchor' => ['type' => 'text', 'label' => 'Heading anchor ID', 'default' => 'collection', 'width' => 'half'],
            'eyebrow' => ['type' => 'text', 'label' => 'Eyebrow (small heading)'],
            'title' => ['type' => 'html', 'label' => 'Title', 'help' => 'Wrap words in <em>…</em> for the italic accent.'],
            'card_alt' => ['type' => 'text', 'label' => 'Card image description', 'default' => '{residence} residential tower', 'help' => '{residence} becomes the residence name.', 'width' => 'half'],
            'price_label' => ['type' => 'text', 'label' => 'Price line on each card', 'default' => 'Price on request', 'width' => 'half'],
            'facts_count' => ['type' => 'number', 'label' => 'Facts shown per card', 'default' => 3, 'width' => 'half'],
            'show_more' => ['type' => 'toggle', 'label' => 'Show the "coming soon" card', 'default' => true, 'width' => 'half'],
            'more_small' => ['type' => 'text', 'label' => 'Coming soon card: small text', 'placeholder' => 'Coming 2027', 'width' => 'third'],
            'more_title' => ['type' => 'text', 'label' => 'Coming soon card: title', 'width' => 'third'],
            'more_em' => ['type' => 'text', 'label' => 'Coming soon card: italic line', 'width' => 'third'],
            'more_url' => ['type' => 'url', 'label' => 'Coming soon card: link', 'width' => 'half'],
            'more_column' => ['type' => 'select', 'label' => 'Coming soon card: column', 'options' => Fields::ORDERS, 'default' => 'ionic', 'width' => 'half'],
            'empty_text' => ['type' => 'text', 'label' => 'Message when no residences match'],
        ],
    ],

    'residences-addresses' => [
        'label' => 'Neighbourhoods list',
        'group' => 'Residences',
        'description' => 'Numbered list of neighbourhoods with a floating image on hover. Add, edit and reorder the neighbourhoods below.',
        'templates' => ['page', 'home'],
        'fields' => Fields::head() + [
            'arrow' => ['type' => 'text', 'label' => 'Arrow symbol', 'default' => '→', 'width' => 'half'],
        ],
    ],

    // ---------------------------------------------------------------- detail page

    'residence-hero' => [
        'label' => 'Residence hero',
        'group' => 'Residence page',
        'description' => 'Full-screen residence image, name as title, tagline and buttons. The hero image is set per residence: Admin → Residences → open a residence → Hero image.',
        'templates' => ['residence'],
        'source' => 'residences',
        'fields' => [
            'alt' => ['type' => 'text', 'label' => 'Image description', 'default' => '{residence} residential tower', 'help' => '{residence} becomes the residence name.'],
            'buttons' => Fields::buttons(),
            'parent_label' => ['type' => 'text', 'label' => 'Breadcrumb: parent label', 'default' => 'Residences', 'width' => 'half'],
            'parent_url' => ['type' => 'url', 'label' => 'Breadcrumb: parent link', 'default' => '/residences', 'width' => 'half'],
            'scroll_label' => ['type' => 'text', 'label' => 'Scroll cue text', 'default' => 'Scroll to discover', 'width' => 'half'],
            'scroll_target' => ['type' => 'url', 'label' => 'Scroll cue target', 'default' => '#intro', 'width' => 'half'],
            'italic_last_word' => ['type' => 'toggle', 'label' => 'Last word of the name in italics on its own line', 'default' => true],
        ],
    ],

    'residence-facts' => [
        'label' => 'Residence key facts',
        'group' => 'Residence page',
        'description' => 'Dark bar with the residence facts (edited per residence).',
        'templates' => ['residence'],
        'fields' => [
            'anchor' => ['type' => 'text', 'label' => 'Anchor ID', 'default' => 'intro'],
        ],
    ],

    'residence-overview' => [
        'label' => 'Residence overview',
        'group' => 'Residence page',
        'description' => 'Order ornament, residence summary and its feature tags.',
        'templates' => ['residence'],
        'fields' => [
            'anchor' => ['type' => 'text', 'label' => 'Anchor ID'],
            'eyebrow' => ['type' => 'text', 'label' => 'Eyebrow', 'default' => 'The {order} Order · {virtue}', 'help' => 'Tokens: {order} {virtue} {residence}.'],
            'note_title' => ['type' => 'text', 'label' => 'Note heading', 'default' => 'Availability & Pricing', 'help' => 'Small heading above the note. Tokens: {residence} {status}.'],
            'note' => ['type' => 'textarea', 'label' => 'Note under the tags'],
        ],
    ],

    'residence-gallery' => [
        'label' => 'Residence gallery',
        'group' => 'Residence page',
        'description' => 'Horizontal scrolling gallery of the residence images.',
        'templates' => ['residence'],
        'fields' => [
            'eyebrow' => ['type' => 'text', 'label' => 'Eyebrow', 'default' => 'Inside {residence}'],
            'title' => ['type' => 'html', 'label' => 'Title'],
            'lede' => ['type' => 'textarea', 'label' => 'Intro text'],
            'default_caption' => ['type' => 'text', 'label' => 'Caption for images without one', 'default' => 'Interior'],
            'captions' => ['type' => 'repeater', 'label' => 'Image captions', 'item_label' => 'caption', 'help' => 'Caption shown under an image wherever it appears in a residence gallery.', 'fields' => [
                'image' => ['type' => 'image', 'label' => 'Image', 'width' => 'half'],
                'caption' => ['type' => 'text', 'label' => 'Caption', 'width' => 'half'],
            ]],
        ],
    ],

    'residence-plans' => [
        'label' => 'Residence types',
        'group' => 'Residence page',
        'description' => 'Heading plus the residence unit types (edited per residence).',
        'templates' => ['residence'],
        'fields' => Fields::head() + [
            'anchor' => ['type' => 'text', 'label' => 'Anchor ID', 'default' => 'plans', 'width' => 'half'],
            'label_layout' => ['type' => 'text', 'label' => 'Column label: layout', 'default' => 'Layout', 'width' => 'third'],
            'label_size' => ['type' => 'text', 'label' => 'Column label: size', 'default' => 'Size', 'width' => 'third'],
            'label_floors' => ['type' => 'text', 'label' => 'Column label: floors', 'default' => 'Floors', 'width' => 'third'],
            'link_label' => ['type' => 'text', 'label' => 'Link text', 'default' => 'Request plan', 'width' => 'half'],
            'link_url' => ['type' => 'url', 'label' => 'Link', 'default' => '#enquire', 'width' => 'half'],
        ],
    ],

    'residence-location' => [
        'label' => 'Residence location',
        'group' => 'Residence page',
        'description' => 'Dark section about the address with nearby places (edited per residence).',
        'templates' => ['residence'],
        'fields' => [
            'eyebrow' => ['type' => 'text', 'label' => 'Eyebrow'],
            'title' => ['type' => 'html', 'label' => 'Title', 'help' => 'Tokens: {area} {location} {residence}.'],
            'lede' => ['type' => 'textarea', 'label' => 'Text', 'help' => 'Tokens: {area} {location} {residence}.'],
        ],
    ],

    'residence-next' => [
        'label' => 'Next residence',
        'group' => 'Residence page',
        'description' => 'Full-width link to the next residence.',
        'templates' => ['residence'],
        'fields' => [
            'eyebrow' => ['type' => 'text', 'label' => 'Eyebrow', 'default' => 'Next Address'],
        ],
    ],
];
