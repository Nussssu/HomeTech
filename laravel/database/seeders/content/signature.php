<?php

// The Signature page — seeded from the original hand-written template.
return [
    'key' => 'signature',
    'title' => 'The Signature',
    'slug' => 'the-signature',
    'template' => 'page',
    'is_system' => true,
    'sort' => 5,
    'meta_title' => 'The Signature — HOME TECH Development Ltd',
    'meta_description' => 'Natural stone, solid brass, acoustic calm and a structural warranty: the HOME TECH Signature finish, crafted in stone and finished by hand.',
    'og_image' => 'staircase-marble.jpg',
    'sections' => [
        ['type' => 'page-hero', 'label' => 'Hero', 'data' => [
            'image' => 'staircase-marble.jpg',
            'alt' => 'Curved marble staircase',
            'lines' => [['text' => 'Crafted in stone.'], ['text' => '<em>Finished by hand.</em>']],
            'lede' => 'The Signature is the HOME TECH finish: materials chosen to grow richer with use, and craft that you notice every time you open a door or climb a stair.',
            'buttons' => [],
            'crumb' => 'The Signature', 'numeral' => 'III', 'chapter' => 'Materials & Craft',
            'parent_label' => '', 'parent_url' => '',
            'scroll_label' => 'Scroll to discover', 'scroll_target' => '#intro', 'short' => false,
        ]],
        ['type' => 'statement', 'label' => 'Intro', 'data' => [
            'anchor' => 'intro', 'ornament' => 'ionic', 'eyebrow' => 'The Signature',
            'text' => 'Luxury is not what you see on the first day. It is what still feels <em>right</em> after twenty years: the weight of a handle, the cool of the stone, the quiet of the room.',
            'paragraphs' => [
                ['text' => 'Every material in a HOME TECH residence is specified by our design team and inspected on arrival. Marble is selected slab by slab and book-matched where it matters most. Hardware is solid, never plated.'],
                ['text' => 'The result is a home that ages the way classical buildings do: gracefully, with a patina that belongs to the family who lives there.'],
            ],
        ]],
        ['type' => 'chapters', 'label' => 'Four chapters', 'data' => [
            'eyebrow' => 'Four Chapters',
            'title' => 'What you <em>touch,</em><br>every day.',
            'chapters' => [
                ['image' => 'marble-black.jpg', 'alt' => 'Veined black marble surface', 'kicker' => 'Natural stone', 'meta' => 'Lobbies · Living · Baths',
                 'title' => 'Stone that<br><em>remembers.</em>',
                 'paragraphs' => [
                     ['text' => 'Imported Italian and Turkish marble in lobbies, living areas and baths, selected slab by slab at the quarry and book-matched across feature walls.'],
                     ['text' => 'Every surface is sealed and polished on site, so it keeps its depth and lustre for generations.'],
                 ]],
                ['image' => 'bath-marble.jpg', 'alt' => 'Marble bathroom with double vanity and brass fittings', 'kicker' => 'Solid fittings', 'meta' => 'Sanitaryware · Hardware',
                 'title' => 'Brass, weighted<br><em>by hand.</em>',
                 'paragraphs' => [
                     ['text' => 'European sanitaryware and solid brass hardware throughout, chosen to grow richer with use rather than wear away.'],
                     ['text' => 'Door handles, taps and switch plates are specified as a single family, so every touchpoint in the home feels considered.'],
                 ]],
                ['image' => 'living-soft.jpg', 'alt' => 'Quiet, softly lit living room', 'kicker' => 'Acoustic calm', 'meta' => 'Insulated slabs · Double glazing',
                 'title' => 'Quiet,<br><em>by design.</em>',
                 'paragraphs' => [
                     ['text' => 'Insulated slabs and double-glazed facades for quiet, private living above the city. Mechanical rooms and lift cores are isolated from bedrooms.'],
                     ['text' => 'The city stays outside. Inside, you hear only the life of your own home.'],
                 ]],
                ['image' => 'grand-hall.jpg', 'alt' => 'Grand hall with classical detailing', 'kicker' => 'Built to last', 'meta' => 'Warranty · After-care',
                 'title' => 'Made for<br><em>generations.</em>',
                 'paragraphs' => [
                     ['text' => 'A structural warranty and a dedicated after-handover care team for every residence, with scheduled inspections of shared systems.'],
                     ['text' => 'We stay with the building long after the keys change hands, because our name is on it.'],
                 ]],
            ],
            'background' => 'bg-parchment', 'anchor' => '', 'no_top_padding' => false,
        ]],
        ['type' => 'spec', 'label' => 'Specification schedule', 'data' => [
            'eyebrow' => 'Specification Schedule', 'head_layout' => 'split',
            'title' => 'Room by room,<br><em>stone by stone.</em>',
            'lede' => 'An outline of the Signature specification. Exact selections vary by residence and are confirmed in each sale agreement.',
            'rows' => [
                ['area' => 'Grand lobby', 'finish' => 'Book-matched marble, double height', 'detail' => 'Feature lighting, concierge desk, seating lounge and private lift lobbies.'],
                ['area' => 'Living & dining', 'finish' => 'Imported marble flooring', 'detail' => '3.3 m floor-to-floor heights, cornice detailing and scene-controlled lighting.'],
                ['area' => 'Bedrooms', 'finish' => 'Engineered timber', 'detail' => 'Zoned climate, air-quality monitoring and acoustic-rated doors.'],
                ['area' => 'Kitchen', 'finish' => 'Stone counters & fitted cabinetry', 'detail' => 'Provision for premium appliances, separate service kitchen in larger residences.'],
                ['area' => 'Bathrooms', 'finish' => 'Marble with European sanitaryware', 'detail' => 'Solid brass fittings, rain showers and double vanities in master suites.'],
                ['area' => 'Facade', 'finish' => 'Stone cladding & double glazing', 'detail' => 'Classical order detailing, lattice screens and warm architectural lighting.'],
                ['area' => 'Building systems', 'finish' => 'Full back-up & smart controls', 'detail' => 'Generator back-up, solar-assisted common areas, CCTV, intercom and concierge app.'],
            ],
            'background' => 'bg-obsidian', 'anchor' => '', 'no_top_padding' => false,
        ]],
        ['type' => 'pillars', 'label' => 'The palette', 'data' => [
            'eyebrow' => 'The Palette', 'head_layout' => 'center',
            'title' => 'Honest materials,<br><em>quietly assembled.</em>', 'lede' => '',
            'items' => [
                ['column' => 'doric', 'numeral' => 'Stone', 'title' => 'Marble', 'text' => 'Italian and Turkish marble for floors, walls and vanities. Sealed, polished and selected at the source.'],
                ['column' => 'ionic', 'numeral' => 'Metal', 'title' => 'Brass', 'text' => 'Solid brass hardware with a hand-finished patina that deepens with every touch.'],
                ['column' => 'corinthian', 'numeral' => 'Wood', 'title' => 'Timber', 'text' => 'Engineered timber floors and joinery for warmth underfoot in private rooms.'],
            ],
            'background' => '', 'anchor' => '', 'no_top_padding' => false,
        ]],
        ['type' => 'cta', 'label' => 'Closing CTA', 'data' => [
            'image' => 'kitchen-marble.jpg',
            'eyebrow' => 'Material Library',
            'title' => 'Touch the<br><em>Signature.</em>',
            'lede' => 'Our Gulshan sales lounge holds the full material library: marble, brass, timber and fittings, ready to be seen and held.',
            'buttons' => [
                ['label' => 'Visit the Sales Lounge', 'url' => '/contact', 'style' => 'btn--light'],
                ['label' => 'Explore Residences', 'url' => '/residences', 'style' => 'btn--ghost-light'],
            ],
        ]],
    ],
];
