<?php

// Buyers page — seeded from the original hand-written template.
return [
    'key' => 'buyers',
    'title' => 'Buyers',
    'slug' => 'buyers',
    'template' => 'page',
    'is_system' => true,
    'sort' => 7,
    'meta_title' => 'Buyers — The Journey Home | HOME TECH Development Ltd',
    'meta_description' => 'From private consultation to ceremonial handover: how to buy a HOME TECH residence, flexible instalments, home financing and NRB support.',
    'og_image' => 'living-chandelier.jpg',
    'enquire_href' => '/contact#enquire',
    'sections' => [
        ['type' => 'page-hero', 'label' => 'Hero', 'data' => [
            'image' => 'living-chandelier.jpg',
            'alt' => 'Elegant living room beneath a crystal chandelier',
            'lines' => [['text' => 'The journey'], ['text' => 'to your <em>royal home.</em>']],
            'lede' => 'Buying a residence should feel as considered as the home itself. Here is how we guide you, from the first conversation to the day we hand you the keys.',
            'buttons' => [
                ['label' => 'Request a Consultation', 'url' => '/contact#enquire', 'style' => 'btn--light'],
                ['label' => 'Living Abroad?', 'url' => '#nrb', 'style' => 'btn--ghost-light'],
            ],
            'crumb' => 'Buyers', 'numeral' => 'V', 'chapter' => 'The Journey Home',
            'parent_label' => '', 'parent_url' => '',
            'scroll_label' => 'Scroll to discover', 'scroll_target' => '#intro', 'short' => false,
        ]],
        ['type' => 'journey', 'label' => 'The journey home', 'data' => [
            'eyebrow' => 'The Journey Home', 'anchor' => 'intro',
            'title' => 'Four steps to your <em>royal home</em>',
            'steps' => [
                ['numeral' => 'I', 'title' => 'Private Consultation', 'text' => 'Meet our advisors at our lounge or your home to explore residences, layouts and finishes.'],
                ['numeral' => 'II', 'title' => 'Reservation & Agreement', 'text' => 'Reserve your residence and sign a transparent, registered agreement with clear timelines.'],
                ['numeral' => 'III', 'title' => 'Flexible Instalments', 'text' => 'Construction-linked payment plans, with partner banks available for home financing.'],
                ['numeral' => 'IV', 'title' => 'The Handover', 'text' => 'A ceremonial handover of a finished home, followed by our dedicated after-care service.'],
            ],
            'pin' => true,
        ]],
        ['type' => 'split-checklist', 'label' => 'Financing & documents', 'data' => [
            'image' => 'kitchen-marble.jpg', 'alt' => 'Marble kitchen in a HOME TECH residence',
            'caption_left' => 'Home financing', 'caption_right' => 'Partner banks',
            'number' => '01', 'kicker' => 'Home financing',
            'title' => 'Financing,<br><em>arranged for you.</em>',
            'paragraphs' => [
                ['text' => 'Our partner banks offer home loans for HOME TECH residences. Our advisors help you compare offers, prepare your application and coordinate disbursements against construction milestones.'],
                ['text' => 'You choose the lender; we take care of the paperwork between you, the bank and the project.'],
            ],
            'pills' => [['text' => 'Loan comparison'], ['text' => 'Application support'], ['text' => 'Milestone disbursement']],
            'list_eyebrow' => 'What You’ll Need',
            'list_title' => 'Documents, <em>simplified.</em>',
            'list' => [
                ['title' => 'National ID or passport', 'note' => 'For every purchaser named on the agreement'],
                ['title' => 'Passport-size photographs', 'note' => 'Two recent photographs per purchaser'],
                ['title' => 'TIN certificate', 'note' => 'Required for registration'],
                ['title' => 'Proof of address', 'note' => 'Utility bill or equivalent'],
                ['title' => 'Nominee details', 'note' => 'Name and ID of your nominee'],
                ['title' => 'Power of attorney (if abroad)', 'note' => 'Our NRB desk can guide you through it'],
            ],
            'background' => 'bg-parchment', 'anchor' => '', 'no_top_padding' => false,
        ]],
        ['type' => 'intro-rows', 'label' => 'NRB desk', 'data' => [
            'eyebrow' => 'The NRB Desk',
            'title' => 'Living abroad?<br><em>Come home anyway.</em>',
            'lede' => 'Our NRB desk arranges virtual viewings, power-of-attorney support and remittance guidance, so you can own a home in Dhaka from anywhere in the world.',
            'buttons' => [
                ['label' => 'Speak to the NRB Desk', 'url' => '/contact#enquire', 'style' => 'btn--light'],
            ],
            'items' => [
                ['n' => '01', 'title' => 'Virtual viewings', 'text' => 'Live video walkthroughs of the site, show residence and material library, scheduled in your time zone.'],
                ['n' => '02', 'title' => 'Power of attorney', 'text' => 'Guidance on appointing a trusted representative to sign and register on your behalf.'],
                ['n' => '03', 'title' => 'Remittance guidance', 'text' => 'Help with sending payments through formal banking channels, with receipts for every instalment.'],
                ['n' => '04', 'title' => 'Progress updates', 'text' => 'Regular photo and video reports from site, so you can watch your home rise from afar.'],
            ],
            'background' => 'bg-obsidian', 'anchor' => 'nrb', 'no_top_padding' => false,
        ]],
        ['type' => 'faq', 'label' => 'Questions', 'data' => [
            'eyebrow' => 'Questions', 'head_layout' => 'plain',
            'title' => 'Asked by <em>buyers</em>', 'lede' => '',
            'items' => [
                ['q' => 'How much do I need to reserve a residence?', 'a' => 'A booking payment secures your chosen residence and floor. The exact amount depends on the residence and is confirmed during your consultation.'],
                ['q' => 'Can I customise the interiors?', 'a' => 'Yes, within the structure of the building. Depending on the construction stage, you can choose from finish options in our material library or request layout adjustments for an agreed fee.'],
                ['q' => 'What happens after handover?', 'a' => 'Every residence comes with a structural warranty and a dedicated after-care team. We also support the formation of the owners’ association and the transition of building management.'],
                ['q' => 'Are the building plans approved?', 'a' => 'Construction begins only once building plans are approved by the relevant authorities. Copies of approvals are shared with owners.'],
                ['q' => 'Can I buy from outside Bangladesh?', 'a' => 'Absolutely. Our NRB desk handles virtual viewings, power-of-attorney guidance and remittance support so you can buy with confidence from anywhere.'],
            ],
            'background' => '', 'anchor' => '', 'no_top_padding' => false,
        ]],
        ['type' => 'cta', 'label' => 'Closing CTA', 'data' => [
            'image' => 'grand-hall.jpg',
            'eyebrow' => 'Start Your Journey',
            'title' => 'Your keys begin<br><em>with a conversation.</em>',
            'lede' => 'Book a private consultation at our Gulshan sales lounge, or by video from anywhere in the world, and a residence advisor will walk you through layouts, pricing and payment plans.',
            'buttons' => [
                ['label' => 'Request a Consultation', 'url' => '/contact#enquire', 'style' => 'btn--light'],
                ['label' => 'Explore Residences', 'url' => '/residences', 'style' => 'btn--ghost-light'],
            ],
        ]],
    ],
];
