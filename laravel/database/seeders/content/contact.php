<?php

// Contact page — seeded from the original hand-written template.
return [
    'key' => 'contact',
    'title' => 'Contact',
    'slug' => 'contact',
    'template' => 'page',
    'is_system' => true,
    'sort' => 8,
    'meta_title' => 'Contact — HOME TECH Development Ltd',
    'meta_description' => 'Book a private viewing or speak to a HOME TECH residence advisor. Sales lounge on Gulshan Avenue, Dhaka. Hotline, WhatsApp and email.',
    'og_image' => 'hero-stone-colonnade.jpg',
    'enquire_href' => '#enquire',
    'sections' => [
        ['type' => 'page-hero', 'label' => 'Hero', 'data' => [
            'image' => 'hero-stone-colonnade.jpg',
            'alt' => 'Stone colonnade lit warmly at dusk',
            'lines' => [['text' => 'Begin your'], ['text' => '<em>private consultation.</em>']],
            'lede' => 'Share a few details and a residence advisor will reach out within one business day, by call or WhatsApp, as you prefer.',
            'buttons' => [],
            'crumb' => 'Contact', 'numeral' => 'VI', 'chapter' => 'Private Enquiry',
            'parent_label' => '', 'parent_url' => '',
            'scroll_label' => 'Scroll to discover', 'scroll_target' => '#intro', 'short' => true,
        ]],
        ['type' => 'enquiry', 'label' => 'Enquiry form', 'data' => [
            'anchor' => 'intro', 'form_anchor' => 'enquire',
            'eyebrow' => 'Private Enquiry',
            'title' => 'We would love to <em>hear from you</em>',
            'lede' => 'Whether you are looking for a home, exploring a joint venture or simply curious about our residences, our team is here to help.',
            'contacts' => [
                ['label' => 'Hotline', 'text' => '{phone}', 'url' => '{phone_href}'],
                ['label' => 'WhatsApp', 'text' => '{phone}', 'url' => '{whatsapp}'],
                ['label' => 'Email', 'text' => '{email}', 'url' => 'mailto:{email}'],
                ['label' => 'Sales Lounge', 'text' => "{address}\n{city}", 'url' => ''],
            ],
            'form_type' => 'all', 'button' => 'Send Enquiry', 'preselect' => false,
        ]],
        ['type' => 'visit', 'label' => 'Visit us', 'data' => [
            'image' => 'grand-hall.jpg', 'alt' => 'The HOME TECH sales lounge',
            'eyebrow' => 'Visit Us',
            'title' => 'The Gulshan<br><em>sales lounge.</em>',
            'lede' => 'Explore models, layouts and the full Signature material library over tea with a residence advisor. Visits are by appointment, so we can give you our full attention.',
            'address_label' => 'Address',
            'buttons' => [
                ['label' => 'Get Directions', 'url' => '{map}', 'style' => 'btn--light'],
                ['label' => 'WhatsApp Us', 'url' => '{whatsapp}', 'style' => 'btn--ghost-light'],
            ],
            'background' => 'bg-obsidian', 'anchor' => '', 'no_top_padding' => false,
        ]],
        ['type' => 'desks', 'label' => 'Dedicated desks', 'data' => [
            'eyebrow' => 'Dedicated Desks', 'head_layout' => 'split',
            'title' => 'The right person,<br><em>first time.</em>',
            'lede' => 'Choose the desk that fits your enquiry and we’ll make sure it reaches the right team.',
            'items' => [
                ['n' => '01', 'title' => 'Residence Sales', 'text' => 'Availability, pricing, floor plans and private viewings.', 'link_label' => 'View residences', 'link_url' => '/residences'],
                ['n' => '02', 'title' => 'Landowners', 'text' => 'Joint venture proposals and confidential land assessments.', 'link_label' => 'Propose your land', 'link_url' => '/contact?type=landowner#enquire'],
                ['n' => '03', 'title' => 'NRB Desk', 'text' => 'Virtual viewings, power of attorney and remittance guidance.', 'link_label' => 'Buying from abroad', 'link_url' => '/buyers#nrb'],
                ['n' => '04', 'title' => 'Owner Care', 'text' => 'After-handover care, maintenance and warranty requests.', 'link_label' => 'Email owner care', 'link_url' => 'mailto:{email}?subject=Owner%20care'],
            ],
            'background' => '', 'anchor' => '', 'no_top_padding' => false,
        ]],
        ['type' => 'faq', 'label' => 'Questions', 'data' => [
            'eyebrow' => 'Questions', 'head_layout' => 'plain',
            'title' => 'Before you <em>reach out</em>', 'lede' => '',
            'items' => [
                ['q' => 'How soon will someone get back to me?', 'a' => 'Residence enquiries are answered within one business day. Landowner proposals are reviewed by our land acquisition team, who will be in touch within two business days.'],
                ['q' => 'Do I need an appointment to visit the sales lounge?', 'a' => 'Visits are by appointment so a residence advisor can give you their full attention. Send an enquiry or call us, and we’ll arrange a time that suits you.'],
                ['q' => 'Can I arrange a site visit or a virtual viewing?', 'a' => 'Yes. We arrange accompanied site visits for residences under construction, and live video walkthroughs for buyers who cannot visit in person, including NRB clients.'],
                ['q' => 'Is there any cost or obligation to enquire?', 'a' => 'None at all. Consultations, viewings and land assessments are free of charge and without obligation.'],
                ['q' => 'How do you use my details?', 'a' => 'Only to respond to your enquiry by your preferred method. We never share your details with third parties.'],
            ],
            'background' => '', 'anchor' => '', 'no_top_padding' => true,
        ]],
        ['type' => 'cta', 'label' => 'Closing CTA', 'data' => [
            'image' => 'tower-sunset.jpg',
            'eyebrow' => 'Before You Visit',
            'title' => 'Choose the residence<br><em>you’d like to see.</em>',
            'lede' => 'Browse our addresses in Gulshan, Banani and Baridhara, then tell us which one to prepare for your private viewing.',
            'buttons' => [
                ['label' => 'Explore Residences', 'url' => '/residences', 'style' => 'btn--light'],
                ['label' => 'The Buying Journey', 'url' => '/buyers', 'style' => 'btn--ghost-light'],
            ],
        ]],
    ],
];
