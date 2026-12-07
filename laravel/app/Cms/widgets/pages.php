<?php

use App\Cms\Fields;

/*
| Widgets used by the Signature, Landowners, Buyers and Contact pages.
| Views: resources/views/widgets/{type}.blade.php
*/

return [

    'chapters' => [
        'label' => 'Chapters with sticky image',
        'group' => 'Media',
        'description' => 'Heading, then chapters that scroll beside a pinned arched image which changes with each chapter.',
        'fields' => [
            'eyebrow' => ['type' => 'text', 'label' => 'Eyebrow (small heading)'],
            'title' => ['type' => 'html', 'label' => 'Title', 'help' => 'Wrap words in <em>…</em> for the italic accent, <br> for a new line.'],
            'chapters' => ['type' => 'repeater', 'label' => 'Chapters', 'item_label' => 'kicker', 'fields' => [
                'image' => ['type' => 'image', 'label' => 'Desktop image', 'width' => 'half'],
                'image_mobile' => ['type' => 'image', 'label' => 'Mobile image', 'width' => 'half', 'help' => 'Shown on phones and tablets (960px and below).'],
                'alt' => ['type' => 'text', 'label' => 'Image description (alt text)', 'width' => 'half'],
                'kicker' => ['type' => 'text', 'label' => 'Small heading', 'width' => 'half'],
                'meta' => ['type' => 'text', 'label' => 'Footer tags', 'placeholder' => 'Lobbies · Living · Baths', 'width' => 'half'],
                'title' => ['type' => 'html', 'label' => 'Title', 'help' => 'Use <em>…</em> for the italic accent, <br> for a new line.'],
                'paragraphs' => ['type' => 'repeater', 'label' => 'Paragraphs', 'item_label' => 'text', 'fields' => [
                    'text' => ['type' => 'textarea', 'label' => 'Paragraph'],
                ]],
            ]],
        ] + Fields::wrapper('bg-parchment'),
    ],

    'spec' => [
        'label' => 'Specification table',
        'group' => 'Lists',
        'description' => 'Heading plus a three-column schedule: area, finish and details.',
        'fields' => Fields::head() + [
            'rows' => ['type' => 'repeater', 'label' => 'Rows', 'item_label' => 'area', 'fields' => [
                'area' => ['type' => 'text', 'label' => 'Area / room', 'width' => 'half'],
                'finish' => ['type' => 'text', 'label' => 'Finish', 'width' => 'half'],
                'detail' => ['type' => 'textarea', 'label' => 'Details'],
            ]],
        ] + Fields::wrapper('bg-obsidian'),
    ],

    'criteria' => [
        'label' => 'Figure boxes',
        'group' => 'Lists',
        'description' => 'Heading plus outlined boxes, each with a big figure, a label and a short text.',
        'fields' => Fields::head() + [
            'items' => ['type' => 'repeater', 'label' => 'Boxes', 'item_label' => 'label', 'fields' => [
                'value' => ['type' => 'text', 'label' => 'Big figure', 'placeholder' => '5', 'width' => 'third'],
                'unit' => ['type' => 'text', 'label' => 'Unit after the figure', 'placeholder' => 'katha +', 'width' => 'third'],
                'label' => ['type' => 'text', 'label' => 'Label', 'width' => 'third'],
                'text' => ['type' => 'textarea', 'label' => 'Text'],
            ]],
        ] + Fields::wrapper('bg-obsidian'),
    ],

    'split-checklist' => [
        'label' => 'Image & text with checklist',
        'group' => 'Content',
        'description' => 'Arched image beside a numbered story, followed by a heading and a checklist.',
        'fields' => [
            'image' => ['type' => 'image', 'label' => 'Desktop image', 'width' => 'half'],
            'image_mobile' => ['type' => 'image', 'label' => 'Mobile image', 'width' => 'half', 'help' => 'Shown on phones and tablets (960px and below).'],
            'alt' => ['type' => 'text', 'label' => 'Image description (alt text)', 'width' => 'half'],
            'caption_left' => ['type' => 'text', 'label' => 'Caption (left)', 'width' => 'half'],
            'caption_right' => ['type' => 'text', 'label' => 'Caption (right)', 'width' => 'half'],
            'number' => ['type' => 'text', 'label' => 'Number', 'placeholder' => '01', 'width' => 'half'],
            'kicker' => ['type' => 'text', 'label' => 'Kicker', 'width' => 'half'],
            'title' => ['type' => 'html', 'label' => 'Title', 'help' => 'Use <em>…</em> for the italic accent, <br> for a new line.'],
            'paragraphs' => ['type' => 'repeater', 'label' => 'Paragraphs', 'item_label' => 'text', 'fields' => [
                'text' => ['type' => 'textarea', 'label' => 'Paragraph'],
            ]],
            'pills' => ['type' => 'repeater', 'label' => 'Tags', 'item_label' => 'text', 'fields' => [
                'text' => ['type' => 'text', 'label' => 'Tag'],
            ]],
            'list_eyebrow' => ['type' => 'text', 'label' => 'Checklist eyebrow'],
            'list_title' => ['type' => 'html', 'label' => 'Checklist title'],
            'list' => ['type' => 'repeater', 'label' => 'Checklist', 'item_label' => 'title', 'fields' => [
                'title' => ['type' => 'text', 'label' => 'Item', 'width' => 'half'],
                'note' => ['type' => 'text', 'label' => 'Small note', 'width' => 'half'],
            ]],
        ] + Fields::wrapper('bg-parchment'),
    ],

    'intro-rows' => [
        'label' => 'Text with numbered list',
        'group' => 'Lists',
        'description' => 'Heading, text and a button on the left; numbered rows on the right.',
        'fields' => [
            'eyebrow' => ['type' => 'text', 'label' => 'Eyebrow (small heading)'],
            'title' => ['type' => 'html', 'label' => 'Title', 'help' => 'Use <em>…</em> for the italic accent, <br> for a new line.'],
            'lede' => ['type' => 'textarea', 'label' => 'Text'],
            'buttons' => Fields::buttons(),
            'items' => ['type' => 'repeater', 'label' => 'Rows', 'item_label' => 'title', 'fields' => [
                'n' => ['type' => 'text', 'label' => 'Number', 'width' => 'third'],
                'title' => ['type' => 'text', 'label' => 'Title', 'width' => 'third'],
                'text' => ['type' => 'textarea', 'label' => 'Text'],
            ]],
        ] + Fields::wrapper('bg-obsidian'),
    ],

    'visit' => [
        'label' => 'Visit us (address & hours)',
        'group' => 'Content',
        'description' => 'Arched image beside the sales lounge address and opening hours (from Settings → Contact).',
        'fields' => [
            'image' => ['type' => 'image', 'label' => 'Desktop image', 'width' => 'half'],
            'image_mobile' => ['type' => 'image', 'label' => 'Mobile image', 'width' => 'half', 'help' => 'Shown on phones and tablets (960px and below).'],
            'alt' => ['type' => 'text', 'label' => 'Image description (alt text)', 'width' => 'half'],
            'eyebrow' => ['type' => 'text', 'label' => 'Eyebrow (small heading)'],
            'title' => ['type' => 'html', 'label' => 'Title', 'help' => 'Use <em>…</em> for the italic accent, <br> for a new line.'],
            'lede' => ['type' => 'textarea', 'label' => 'Text'],
            'address_label' => ['type' => 'text', 'label' => 'Address label', 'default' => 'Address', 'help' => 'The address and opening hours come from Settings → Contact.'],
            'buttons' => ['type' => 'buttons', 'label' => 'Buttons', 'help' => 'Links may use {map}, {whatsapp}, {phone_href}. Links starting with http open in a new tab.'],
        ] + Fields::wrapper('bg-obsidian'),
    ],

    'desks' => [
        'label' => 'Desks / contact cards',
        'group' => 'Lists',
        'description' => 'Heading plus numbered cards, each with a text and a link.',
        'fields' => Fields::head() + [
            'items' => ['type' => 'repeater', 'label' => 'Cards', 'item_label' => 'title', 'fields' => [
                'n' => ['type' => 'text', 'label' => 'Number', 'width' => 'third'],
                'title' => ['type' => 'text', 'label' => 'Title', 'width' => 'third'],
                'text' => ['type' => 'textarea', 'label' => 'Text'],
                'link_label' => ['type' => 'text', 'label' => 'Link text', 'width' => 'half'],
                'link_url' => ['type' => 'url', 'label' => 'Link', 'help' => 'Tokens like mailto:{email} work.', 'width' => 'half'],
            ]],
        ] + Fields::wrapper(),
    ],
];
