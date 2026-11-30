<?php

// About page — seeded from the original hand-written template.
return [
    'key' => 'about',
    'title' => 'About',
    'slug' => 'about',
    'template' => 'page',
    'is_system' => true,
    'sort' => 2,
    'meta_title' => 'About — HOME TECH Development Ltd',
    'meta_description' => 'HOME TECH Development Ltd brings the grandeur of Greek and Roman architecture to Dhaka’s most distinguished addresses, paired with the intelligence of a modern home.',
    'og_image' => 'pediment-sky.jpg',
    'sections' => [
        ['type' => 'page-hero', 'label' => 'Hero', 'data' => [
            'image' => 'pediment-sky.jpg',
            'alt' => 'Classical stone pediment against an open sky',
            'lines' => [['text' => 'A legacy'], ['text' => 'set in <em>stone.</em>']],
            'lede' => 'We are a Dhaka developer with a single conviction: a home should be built with the permanence, proportion and pride of the great classical buildings.',
            'buttons' => [],
            'crumb' => 'About', 'numeral' => 'I', 'chapter' => 'Our Story',
            'parent_label' => '', 'parent_url' => '',
            'scroll_label' => 'Scroll to discover', 'scroll_target' => '#intro', 'short' => false,
        ]],
        ['type' => 'statement', 'label' => 'Story', 'data' => [
            'anchor' => 'intro', 'ornament' => 'corinthian', 'eyebrow' => 'Who We Are',
            'text' => 'Classical architecture was never about ornament alone. It was a promise that a building would <em>outlast</em> the people who made it. Every HOME TECH residence is made to keep that promise.',
            'paragraphs' => [
                ['text' => 'HOME TECH Development Ltd was founded to bring the grandeur of Greek and Roman architecture to Dhaka’s most distinguished addresses. Our residences are composed with classical discipline: ordered facades, generous proportions and natural stone, crafted for the families who have earned them.'],
                ['text' => 'Behind every colonnade sits a thoroughly modern home: seismic-resistant engineering, intelligent climate and lighting, integrated security and a concierge that answers at any hour. Classical in form. Intelligent by design.'],
            ],
        ]],
        ['type' => 'stats', 'label' => 'Stats', 'data' => [
            'aria' => 'HOME TECH in numbers',
            'items' => [
                ['number' => '3', 'suffix' => '', 'pad' => true, 'label' => 'Signature residences in Gulshan, Banani & Baridhara'],
                ['number' => '5', 'suffix' => '', 'pad' => true, 'label' => 'Prime neighbourhoods on our map'],
                ['number' => '3.3', 'suffix' => 'm', 'pad' => false, 'label' => 'Floor-to-floor heights as standard'],
                ['number' => '24', 'suffix' => '/7', 'pad' => false, 'label' => 'Concierge & on-site security'],
            ],
        ]],
        ['type' => 'pillars', 'label' => 'Principles', 'data' => [
            'eyebrow' => 'Our Principles', 'head_layout' => 'split',
            'title' => 'Permanence. Proportion.<br><em>Pride.</em>',
            'lede' => 'For over two thousand years the column has stood for three things. They remain the measure we hold every home against, from the first sketch to the day we hand you the keys.',
            'items' => [
                ['column' => 'doric', 'numeral' => 'I · Doric', 'title' => 'Permanence', 'text' => 'Structure you never see but always feel. Designed to BNBC 2020 seismic standards, built on deep-pile foundations and independently audited before a single finish is applied.'],
                ['column' => 'ionic', 'numeral' => 'II · Ionic', 'title' => 'Proportion', 'text' => 'Considered plans with generous ceiling heights, cross-ventilated rooms and natural light in every space. Beauty that comes from balance, not excess.'],
                ['column' => 'corinthian', 'numeral' => 'III · Corinthian', 'title' => 'Pride', 'text' => 'Double-height lobbies, imported marble, solid brass and a concierge at your call. Homes that feel like an arrival, every single day.'],
            ],
            'background' => '', 'anchor' => '', 'no_top_padding' => false,
        ]],
        ['type' => 'split', 'label' => 'Approach', 'data' => [
            'background' => 'bg-parchment', 'anchor' => '', 'no_top_padding' => false,
            'blocks' => [
                [
                    'image' => 'corinthian-sky.jpg', 'alt' => 'Corinthian capital crowned with acanthus leaves',
                    'caption_left' => 'The Corinthian order', 'caption_right' => 'Acanthus · Grandeur',
                    'number' => '01', 'kicker' => 'Our approach', 'reverse' => false,
                    'title' => 'Composed like architecture.<br><em>Lived in like a home.</em>',
                    'paragraphs' => [
                        ['text' => 'We build only a handful of residences at a time, and only where prestige, privacy and convenience meet: among embassies, clubs, international schools and tree-lined avenues.'],
                        ['text' => 'That focus lets us choose every stone slab, review every drawing and stay with every family long after handover. It is slower than the market. It is meant to be.'],
                    ],
                    'pills' => [['text' => 'Limited editions'], ['text' => 'Prime addresses only'], ['text' => 'Third-party audited']],
                    'link_label' => '', 'link_url' => '',
                ],
                [
                    'image' => 'living-chandelier.jpg', 'alt' => 'Living room under a crystal chandelier',
                    'caption_left' => 'Interiors', 'caption_right' => 'Marble · Timber · Brass',
                    'number' => '02', 'kicker' => 'Modern intelligence', 'reverse' => true,
                    'title' => 'Every colonnade hides<br><em>a home that thinks.</em>',
                    'paragraphs' => [
                        ['text' => 'Lighting scenes, zoned climate, biometric access, integrated CCTV and full generator back-up come as standard, all managed from a wall panel or the HOME TECH concierge app.'],
                        ['text' => 'Technology should disappear into the architecture. You feel it in the comfort, not in the clutter.'],
                    ],
                    'pills' => [],
                    'link_label' => 'Try the smart home demo', 'link_url' => '/#intelligence',
                ],
            ],
        ]],
        ['type' => 'rows', 'label' => 'How we build', 'data' => [
            'eyebrow' => 'How We Build', 'head_layout' => 'split',
            'title' => 'From a single plot to<br><em>a lasting landmark.</em>', 'lede' => '',
            'items' => [
                ['n' => 'I', 'title' => 'Site & selection', 'text' => 'We acquire or partner only on prime plots, with full legal due diligence, soil testing and title verification before design begins.'],
                ['n' => 'II', 'title' => 'Classical design', 'text' => 'Architects compose the facade, plan and proportions around a chosen order, then refine light, ventilation and privacy room by room.'],
                ['n' => 'III', 'title' => 'Engineering', 'text' => 'Seismic-resistant structure to BNBC 2020, Grade-500 reinforcement and deep-pile foundations, reviewed by an independent structural auditor.'],
                ['n' => 'IV', 'title' => 'Craft & finishes', 'text' => 'Marble selected slab by slab, solid brass hardware and European sanitaryware, installed by specialist teams under our own supervision.'],
                ['n' => 'V', 'title' => 'The handover', 'text' => 'A ceremonial handover of a finished, snag-free home, with every system demonstrated and documented for your family.'],
                ['n' => 'VI', 'title' => 'After-care', 'text' => 'A structural warranty and a dedicated after-handover care team, so the building is looked after as carefully as it was made.'],
            ],
            'background' => '', 'anchor' => '', 'no_top_padding' => false,
        ]],
        ['type' => 'rows', 'label' => 'Commitments', 'data' => [
            'eyebrow' => 'Our Commitments', 'head_layout' => 'split',
            'title' => 'Promises, <em>in writing.</em>', 'lede' => '',
            'items' => [
                ['n' => '01', 'title' => 'Transparent agreements', 'text' => 'Registered agreements with clear specifications, payment schedules and handover timelines. No hidden charges.'],
                ['n' => '02', 'title' => 'Approved plans', 'text' => 'Construction begins only once building plans are fully approved by the relevant authorities, and copies are shared with every owner.'],
                ['n' => '03', 'title' => 'Independent audit', 'text' => 'A third-party structural audit at key milestones, with reports available to owners on request.'],
                ['n' => '04', 'title' => 'Structural warranty', 'text' => 'Every residence is backed by a structural warranty and a named after-care contact.'],
            ],
            'background' => 'bg-obsidian', 'anchor' => '', 'no_top_padding' => false,
        ]],
        ['type' => 'cta', 'label' => 'Closing CTA', 'data' => [
            'image' => 'hero-stone-colonnade.jpg',
            'eyebrow' => 'Visit the Sales Lounge',
            'title' => 'See it in<br><em>stone and light.</em>',
            'lede' => 'Meet our advisors at the Gulshan sales lounge to explore materials, models and layouts in person.',
            'buttons' => [
                ['label' => 'Book a Private Viewing', 'url' => '/contact', 'style' => 'btn--light'],
                ['label' => 'Explore Residences', 'url' => '/residences', 'style' => 'btn--ghost-light'],
            ],
        ]],
    ],
];
