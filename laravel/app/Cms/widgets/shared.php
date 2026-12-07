<?php

use App\Cms\Fields;
use App\Cms\Icons;

/*
| Widgets shared by many pages. Views: resources/views/widgets/{type}.blade.php
*/

return [

    'page-hero' => [
        'label' => 'Page hero',
        'group' => 'Heroes',
        'description' => 'Full-screen image with breadcrumb, large title, intro and buttons.',
        'templates' => ['page'],
        'fields' => [
            'image' => ['type' => 'image', 'label' => 'Background image (desktop)', 'width' => 'half'],
            'image_mobile' => ['type' => 'image', 'label' => 'Mobile image', 'width' => 'half', 'help' => 'Shown on phones and tablets (960px and below).'],
            'alt' => ['type' => 'text', 'label' => 'Image description (alt text)', 'width' => 'half'],
            'lines' => ['type' => 'repeater', 'label' => 'Title lines', 'item_label' => 'text', 'fields' => [
                'text' => ['type' => 'html', 'label' => 'Line', 'help' => 'Use <em>…</em> for the italic accent.'],
            ]],
            'lede' => ['type' => 'textarea', 'label' => 'Intro text'],
            'buttons' => Fields::buttons(),
            'crumb' => ['type' => 'text', 'label' => 'Breadcrumb label', 'width' => 'third'],
            'numeral' => ['type' => 'text', 'label' => 'Chapter numeral', 'placeholder' => 'I, II, III…', 'width' => 'third'],
            'chapter' => ['type' => 'text', 'label' => 'Chapter label', 'width' => 'third'],
            'parent_label' => ['type' => 'text', 'label' => 'Parent breadcrumb (optional)', 'width' => 'half'],
            'parent_url' => ['type' => 'url', 'label' => 'Parent breadcrumb link', 'width' => 'half'],
            'scroll_label' => ['type' => 'text', 'label' => 'Scroll cue text', 'default' => 'Scroll to discover', 'width' => 'half'],
            'scroll_target' => ['type' => 'url', 'label' => 'Scroll cue target', 'default' => '#intro', 'width' => 'half'],
            'short' => ['type' => 'toggle', 'label' => 'Shorter hero'],
        ],
    ],

    'statement' => [
        'label' => 'Statement',
        'group' => 'Content',
        'description' => 'Large statement with column ornament and two supporting paragraphs.',
        'fields' => [
            'anchor' => ['type' => 'text', 'label' => 'Anchor ID', 'default' => 'intro', 'width' => 'half'],
            'ornament' => ['type' => 'select', 'label' => 'Column ornament', 'options' => Fields::ORDERS + ['' => 'None'], 'default' => 'corinthian', 'width' => 'half'],
            'eyebrow' => ['type' => 'text', 'label' => 'Eyebrow'],
            'text' => ['type' => 'htmlarea', 'label' => 'Statement', 'help' => 'Use <em>…</em> for the italic accent word.'],
            'paragraphs' => ['type' => 'repeater', 'label' => 'Supporting paragraphs', 'item_label' => 'text', 'fields' => [
                'text' => ['type' => 'textarea', 'label' => 'Paragraph'],
            ]],
        ],
    ],

    'stats' => [
        'label' => 'Numbers band',
        'group' => 'Content',
        'description' => 'Dark band of animated figures with labels.',
        'fields' => [
            'aria' => ['type' => 'text', 'label' => 'Accessible name', 'default' => 'HOME TECH in numbers'],
            'items' => ['type' => 'repeater', 'label' => 'Figures', 'item_label' => 'label', 'max' => 6, 'fields' => [
                'number' => ['type' => 'text', 'label' => 'Number', 'help' => 'Counts up on scroll, e.g. 3, 3.3, 24.', 'width' => 'third'],
                'suffix' => ['type' => 'text', 'label' => 'Suffix', 'placeholder' => 'm, /7, +', 'width' => 'third'],
                'pad' => ['type' => 'toggle', 'label' => 'Show as two digits (03)', 'width' => 'third'],
                'label' => ['type' => 'text', 'label' => 'Label'],
            ]],
        ],
    ],

    'pillars' => [
        'label' => 'Column pillars',
        'group' => 'Lists',
        'description' => 'Heading plus three cards, each with an animated classical column.',
        'fields' => Fields::head() + [
            'items' => ['type' => 'repeater', 'label' => 'Pillars', 'item_label' => 'title', 'fields' => [
                'column' => ['type' => 'select', 'label' => 'Column', 'options' => Fields::ORDERS, 'width' => 'half'],
                'numeral' => ['type' => 'text', 'label' => 'Small label', 'placeholder' => 'I · Doric', 'width' => 'half'],
                'title' => ['type' => 'text', 'label' => 'Title'],
                'text' => ['type' => 'textarea', 'label' => 'Text'],
            ]],
        ] + Fields::wrapper(),
    ],

    'split' => [
        'label' => 'Image & text blocks',
        'group' => 'Content',
        'description' => 'Arched image beside a numbered story; add as many blocks as you like.',
        'fields' => Fields::wrapper('bg-parchment') + [
            'blocks' => ['type' => 'repeater', 'label' => 'Blocks', 'item_label' => 'kicker', 'fields' => [
                'image' => ['type' => 'image', 'label' => 'Desktop image', 'width' => 'half'],
                'image_mobile' => ['type' => 'image', 'label' => 'Mobile image', 'width' => 'half', 'help' => 'Shown on phones and tablets (960px and below).'],
                'alt' => ['type' => 'text', 'label' => 'Image description', 'width' => 'half'],
                'caption_left' => ['type' => 'text', 'label' => 'Caption (left)', 'width' => 'half'],
                'caption_right' => ['type' => 'text', 'label' => 'Caption (right)', 'width' => 'half'],
                'number' => ['type' => 'text', 'label' => 'Number', 'placeholder' => '01', 'width' => 'third'],
                'kicker' => ['type' => 'text', 'label' => 'Kicker', 'width' => 'third'],
                'reverse' => ['type' => 'toggle', 'label' => 'Image on the right', 'width' => 'third'],
                'title' => ['type' => 'html', 'label' => 'Title'],
                'paragraphs' => ['type' => 'repeater', 'label' => 'Paragraphs', 'item_label' => 'text', 'fields' => [
                    'text' => ['type' => 'textarea', 'label' => 'Paragraph'],
                ]],
                'pills' => ['type' => 'repeater', 'label' => 'Tags', 'item_label' => 'text', 'fields' => [
                    'text' => ['type' => 'text', 'label' => 'Tag'],
                ]],
                'link_label' => ['type' => 'text', 'label' => 'Link text', 'width' => 'half'],
                'link_url' => ['type' => 'url', 'label' => 'Link', 'width' => 'half'],
            ]],
        ],
    ],

    'rows' => [
        'label' => 'Numbered rows',
        'group' => 'Lists',
        'description' => 'Heading plus a numbered list of steps or promises.',
        'fields' => Fields::head() + [
            'items' => ['type' => 'repeater', 'label' => 'Rows', 'item_label' => 'title', 'fields' => [
                'n' => ['type' => 'text', 'label' => 'Number', 'placeholder' => 'I or 01', 'width' => 'third'],
                'title' => ['type' => 'text', 'label' => 'Title', 'width' => 'third'],
                'text' => ['type' => 'textarea', 'label' => 'Text'],
            ]],
        ] + Fields::wrapper(),
    ],

    'benefits' => [
        'label' => 'Icon features',
        'group' => 'Lists',
        'description' => 'Heading plus four icon features in a row.',
        'fields' => Fields::head() + [
            'items' => ['type' => 'repeater', 'label' => 'Features', 'item_label' => 'title', 'fields' => [
                'icon' => ['type' => 'select', 'label' => 'Icon', 'options' => Icons::options(), 'width' => 'half'],
                'title' => ['type' => 'text', 'label' => 'Title', 'width' => 'half'],
                'text' => ['type' => 'textarea', 'label' => 'Text'],
            ]],
            'hover' => ['type' => 'toggle', 'label' => 'Orange highlight on mouse hover', 'default' => true],
        ] + Fields::wrapper(),
    ],

    'faq' => [
        'label' => 'Questions (FAQ)',
        'group' => 'Lists',
        'description' => 'Heading on the left, expandable questions on the right.',
        'fields' => Fields::head('plain') + [
            'items' => ['type' => 'repeater', 'label' => 'Questions', 'item_label' => 'q', 'fields' => [
                'q' => ['type' => 'text', 'label' => 'Question'],
                'a' => ['type' => 'textarea', 'label' => 'Answer'],
            ]],
        ] + Fields::wrapper(),
    ],

    'journey' => [
        'label' => 'Four steps',
        'group' => 'Lists',
        'description' => 'Centred heading with numbered steps; optional pinned scroll animation.',
        'fields' => [
            'eyebrow' => ['type' => 'text', 'label' => 'Eyebrow', 'width' => 'half'],
            'anchor' => ['type' => 'text', 'label' => 'Anchor ID', 'width' => 'half'],
            'title' => ['type' => 'html', 'label' => 'Title'],
            'steps' => ['type' => 'repeater', 'label' => 'Steps', 'item_label' => 'title', 'fields' => [
                'numeral' => ['type' => 'text', 'label' => 'Numeral', 'width' => 'third'],
                'title' => ['type' => 'text', 'label' => 'Title', 'width' => 'third'],
                'text' => ['type' => 'textarea', 'label' => 'Text'],
            ]],
            'pin' => ['type' => 'toggle', 'label' => 'Pinned scroll animation (desktop)', 'default' => true, 'help' => 'Only one pinned steps section per page.'],
        ],
    ],

    'cta' => [
        'label' => 'Closing call to action',
        'group' => 'Calls to action',
        'description' => 'Full-width image band with title, text and buttons.',
        'fields' => [
            'image' => ['type' => 'image', 'label' => 'Background image (desktop)', 'width' => 'half'],
            'image_mobile' => ['type' => 'image', 'label' => 'Mobile image', 'width' => 'half', 'help' => 'Shown on phones and tablets (960px and below).'],
            'eyebrow' => ['type' => 'text', 'label' => 'Eyebrow'],
            'title' => ['type' => 'html', 'label' => 'Title', 'help' => 'On residence pages, {residence} becomes the residence name.'],
            'lede' => ['type' => 'textarea', 'label' => 'Text', 'help' => 'On residence pages, {residence} becomes the residence name.'],
            'buttons' => Fields::buttons(),
        ],
    ],

    'enquiry' => [
        'label' => 'Enquiry form',
        'group' => 'Forms',
        'description' => 'Contact details beside the enquiry form. Submissions arrive in Leads.',
        'fields' => [
            'anchor' => ['type' => 'text', 'label' => 'Section anchor ID', 'default' => 'enquire', 'width' => 'half'],
            'form_anchor' => ['type' => 'text', 'label' => 'Form anchor ID (optional)', 'width' => 'half'],
            'eyebrow' => ['type' => 'text', 'label' => 'Eyebrow'],
            'title' => ['type' => 'html', 'label' => 'Title', 'help' => 'On residence pages, {residence} becomes the residence name.'],
            'lede' => ['type' => 'textarea', 'label' => 'Intro text'],
            'contacts' => ['type' => 'repeater', 'label' => 'Contact details', 'item_label' => 'label', 'help' => 'Tokens: {phone} {phone_href} {whatsapp} {email} {address} {city} {status}.', 'fields' => [
                'label' => ['type' => 'text', 'label' => 'Label', 'width' => 'third'],
                'text' => ['type' => 'textarea', 'label' => 'Text', 'width' => 'third'],
                'url' => ['type' => 'url', 'label' => 'Link (optional)', 'width' => 'third'],
            ]],
            'form_type' => ['type' => 'select', 'label' => 'Form', 'options' => ['buyer' => 'Home buyers', 'landowner' => 'Landowners', 'all' => 'Everyone ("I am a" choice)'], 'default' => 'buyer', 'width' => 'half'],
            'button' => ['type' => 'text', 'label' => 'Submit button text', 'help' => 'Empty = default from Settings → Forms.', 'width' => 'half'],
            'preselect' => ['type' => 'toggle', 'label' => 'Preselect the current residence (residence pages)'],
        ],
    ],

    'rich-text' => [
        'label' => 'Text block',
        'group' => 'Content',
        'description' => 'Heading with free text paragraphs, for custom pages.',
        'fields' => Fields::head('plain') + [
            'body' => ['type' => 'htmlarea', 'label' => 'Text', 'help' => 'Blank line = new paragraph. Allowed: <em> <strong> <a href> <br>.'],
        ] + Fields::wrapper(),
    ],
];
