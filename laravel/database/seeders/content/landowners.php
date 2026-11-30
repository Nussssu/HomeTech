<?php

// Landowners page — seeded from the original hand-written template.
return [
    'key' => 'landowners',
    'title' => 'Landowners',
    'slug' => 'landowners',
    'template' => 'page',
    'is_system' => true,
    'sort' => 6,
    'meta_title' => 'Landowners — Joint Ventures with HOME TECH Development Ltd',
    'meta_description' => 'Partner with HOME TECH through a transparent joint venture and see your land become a landmark of classical elegance with value that endures for generations.',
    'og_image' => 'landowners-salon.jpg',
    'enquire_href' => '/contact?type=landowner#enquire',
    'sections' => [
        ['type' => 'page-hero', 'label' => 'Hero', 'data' => [
            'image' => 'landowners-salon.jpg',
            'alt' => 'Classical living salon with crystal chandelier and ornate plaster mouldings',
            'lines' => [['text' => 'Your land.'], ['text' => '<em>Our legacy.</em>']],
            'lede' => 'Partner with HOME TECH through a transparent joint venture, and see your land become a landmark of classical elegance with value that endures for generations.',
            'buttons' => [
                ['label' => 'Propose Your Land', 'url' => '/contact?type=landowner#enquire', 'style' => 'btn--light'],
                ['label' => 'How It Works', 'url' => '#process', 'style' => 'btn--ghost-light'],
            ],
            'crumb' => 'Landowners', 'numeral' => 'IV', 'chapter' => 'Joint Ventures',
            'parent_label' => '', 'parent_url' => '',
            'scroll_label' => 'Scroll to discover', 'scroll_target' => '#intro', 'short' => false,
        ]],
        ['type' => 'statement', 'label' => 'Intro', 'data' => [
            'anchor' => 'intro', 'ornament' => 'doric', 'eyebrow' => 'For Landowners',
            'text' => 'Your land carries a family’s history. A joint venture with HOME TECH turns it into an <em>address</em> your family will be proud to return to, for generations.',
            'paragraphs' => [
                ['text' => 'We partner with landowners in Dhaka’s prime neighbourhoods to develop residences of classical distinction. You keep a generous share of the finished building; we take on design, approvals, construction and sales.'],
                ['text' => 'Every partnership is governed by a registered agreement with clear ratios, timelines and quality specifications, and you are kept informed at every milestone.'],
            ],
        ]],
        ['type' => 'benefits', 'label' => 'Why HOME TECH', 'data' => [
            'eyebrow' => 'Why HOME TECH', 'head_layout' => 'split',
            'title' => 'A partnership<br><em>built on trust.</em>',
            'lede' => 'Choosing a developer is the most important decision you will make for your land. Here is what we commit to before the first drawing.',
            'items' => [
                ['icon' => 'document', 'title' => 'Transparent terms', 'text' => 'Clear sharing ratios, signing money and timelines, registered and explained in plain language.'],
                ['icon' => 'columns', 'title' => 'Landmark design', 'text' => 'Classical architecture that lifts the value of your share and the street around it.'],
                ['icon' => 'clock', 'title' => 'On-time delivery', 'text' => 'Milestone-based scheduling with progress reports and site visits throughout.'],
                ['icon' => 'shield', 'title' => 'Full legal care', 'text' => 'Title verification, approvals and documentation handled by our legal team at our cost.'],
            ],
            'hover' => true,
            'background' => '', 'anchor' => '', 'no_top_padding' => true,
        ]],
        ['type' => 'journey', 'label' => 'Process', 'data' => [
            'eyebrow' => 'How Joint Ventures Work', 'anchor' => 'process',
            'title' => 'Four steps to your <em>landmark</em>',
            'steps' => [
                ['numeral' => 'I', 'title' => 'Land Assessment', 'text' => 'Share your plot details. Our team visits the site and reviews title, size, road access and zoning, free of charge.'],
                ['numeral' => 'II', 'title' => 'Proposal & Terms', 'text' => 'We present a design concept, sharing ratio, signing money and timeline, and walk through every clause with you.'],
                ['numeral' => 'III', 'title' => 'Registered Agreement', 'text' => 'A registered joint venture agreement and power of attorney, after which we secure all building approvals.'],
                ['numeral' => 'IV', 'title' => 'Build & Handover', 'text' => 'Construction with regular progress reports, followed by the ceremonial handover of your finished residences.'],
            ],
            'pin' => true,
        ]],
        ['type' => 'criteria', 'label' => 'What we look for', 'data' => [
            'eyebrow' => 'What We Look For', 'head_layout' => 'split',
            'title' => 'Land worthy of<br><em>a landmark.</em>',
            'lede' => 'These are guidelines rather than rules. If your land is close, talk to us: every plot is assessed on its own merits.',
            'items' => [
                ['value' => '5', 'unit' => 'katha +', 'label' => 'Plot size', 'text' => 'Ideally five katha or more, allowing generous layouts and full basement parking.'],
                ['value' => '20', 'unit' => 'ft +', 'label' => 'Front road', 'text' => 'A front road of twenty feet or wider for a grand entrance and easy access.'],
                ['value' => '05', 'unit' => 'areas', 'label' => 'Prime locations', 'text' => 'Gulshan, Banani, Baridhara, Bashundhara and Dhanmondi, and other select addresses.'],
            ],
            'background' => 'bg-obsidian', 'anchor' => '', 'no_top_padding' => false,
        ]],
        ['type' => 'faq', 'label' => 'Questions', 'data' => [
            'eyebrow' => 'Questions', 'head_layout' => 'plain',
            'title' => 'Asked by <em>landowners</em>',
            'lede' => 'Can’t find your answer? Our land team is happy to talk it through, without obligation.',
            'items' => [
                ['q' => 'How is the sharing ratio decided?', 'a' => 'The ratio depends on plot size, location, road width and the permissible floor area. We share our full calculation with you so you can see exactly how the proposal is built.'],
                ['q' => 'Will I receive signing money?', 'a' => 'Yes. Signing money is agreed as part of the proposal and paid on registration of the joint venture agreement, as set out in the contract.'],
                ['q' => 'Who handles approvals and legal work?', 'a' => 'We do. Our legal and approvals team manages title verification, building plan approvals and all associated documentation at our cost.'],
                ['q' => 'Where will my family live during construction?', 'a' => 'Where agreed, we provide a monthly rent allowance from handover of the land until handover of your finished residences.'],
                ['q' => 'Can I choose which residences I receive?', 'a' => 'Your share of residences, floors and parking is defined in the agreement before construction begins, so there are no surprises at handover.'],
            ],
            'background' => '', 'anchor' => '', 'no_top_padding' => false,
        ]],
        ['type' => 'cta', 'label' => 'Closing CTA', 'data' => [
            'image' => 'dhaka-aerial.jpg',
            'eyebrow' => 'Free Land Assessment',
            'title' => 'Let’s talk about<br><em>your land.</em>',
            'lede' => 'Share your plot’s location and size, and our land team will return a transparent joint venture proposal, free of charge and without obligation.',
            'buttons' => [
                ['label' => 'Propose Your Land', 'url' => '/contact?type=landowner#enquire', 'style' => 'btn--light'],
                ['label' => 'See What We Build', 'url' => '/residences', 'style' => 'btn--ghost-light'],
            ],
        ]],
    ],
];
