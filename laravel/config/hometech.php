<?php

/*
|--------------------------------------------------------------------------
| HOME TECH Development Ltd — site content
|--------------------------------------------------------------------------
| NOTE: Residence names, figures and specifications are concept placeholders
| (carried over from the homepage) until the client's portfolio is confirmed.
*/

return [

    'contact' => [
        'phone' => '+880 1700-000000',
        'phone_href' => 'tel:+8801700000000',
        'whatsapp' => 'https://wa.me/8801700000000',
        'email' => 'hello@hometechbd.com',
        'address' => 'Gulshan Avenue, Gulshan 1',
        'city' => 'Dhaka 1212, Bangladesh',
        'map' => 'https://www.google.com/maps/search/?api=1&query=Gulshan+Avenue+Gulshan+1+Dhaka',
        'hours' => [
            ['Saturday – Thursday', '10:00 am – 7:00 pm'],
            ['Friday', 'By appointment'],
        ],
    ],

    // Primary navigation (route name => label). Order matches the homepage menu.
    'nav' => [
        ['route' => 'about', 'label' => 'About', 'numeral' => 'I'],
        ['route' => 'residences', 'label' => 'Residences', 'numeral' => 'II'],
        ['route' => 'signature', 'label' => 'The Signature', 'numeral' => 'III'],
        ['route' => 'landowners', 'label' => 'Landowners', 'numeral' => 'IV'],
        ['route' => 'buyers', 'label' => 'Buyers', 'numeral' => 'V'],
        ['route' => 'contact', 'label' => 'Contact', 'numeral' => 'VI'],
    ],

    'residences' => [
        'the-corinthian' => [
            'name' => 'The Corinthian',
            'area' => 'Gulshan',
            'location' => 'Gulshan 2, Dhaka',
            'status' => 'Upcoming',
            'order' => 'corinthian',
            'image' => 'tower-sunset.jpg',
            'tagline' => 'Acanthus-crowned grandeur on Gulshan’s quietest avenue.',
            'summary' => 'Twelve storeys of limestone colonnades and bronze-framed glazing, with a single residence on most floors. The Corinthian is our most ornate address: double-height lobby, rooftop pool and private lift lobbies to every home.',
            'facts' => [
                'Residences' => '4 Bed',
                'Size' => '4,850 – 6,200 sft',
                'Storeys' => 'G + 12',
                'Handover' => 'Q4 2029 (est.)',
            ],
            'units' => [
                ['type' => 'Type A · Full floor', 'beds' => '4 Bed · 5 Bath', 'size' => '6,200 sft', 'floors' => 'Levels 2 – 11'],
                ['type' => 'Type B · East wing', 'beds' => '4 Bed · 4 Bath', 'size' => '4,850 sft', 'floors' => 'Levels 2 – 6'],
                ['type' => 'Penthouse', 'beds' => '4 Bed · 5 Bath + Terrace', 'size' => 'On request', 'floors' => 'Level 12'],
            ],
            'features' => ['Double-height grand lobby', 'Rooftop pool & terrace', 'Private lift lobbies', '24/7 concierge', 'Full generator back-up', 'Two basement parking levels'],
            'gallery' => ['grand-hall.jpg', 'living-chandelier.jpg', 'bath-marble.jpg', 'rooftop-pool.jpg'],
            'nearby' => [['Gulshan Club', '4 min'], ['International schools', '6 min'], ['Gulshan 2 Circle', '3 min'], ['Hazrat Shahjalal Airport', '25 min']],
        ],
        'aurelia' => [
            'name' => 'Aurelia',
            'area' => 'Banani',
            'location' => 'Banani, Dhaka',
            'status' => 'Ongoing',
            'order' => 'ionic',
            'image' => 'tower-night-curve.jpg',
            'tagline' => 'Duplex living, composed in the Ionic order.',
            'summary' => 'Aurelia’s curved stone facade rises fourteen storeys over Banani. Every residence is a duplex, with a double-height living room, a private study and terraces that open onto the lake-side greenery.',
            'facts' => [
                'Residences' => '4 Bed Duplex',
                'Size' => '5,400 sft',
                'Storeys' => 'G + 14',
                'Handover' => 'Q2 2028 (est.)',
            ],
            'units' => [
                ['type' => 'Duplex · Lake view', 'beds' => '4 Bed · 5 Bath', 'size' => '5,400 sft', 'floors' => 'Levels 2 – 13'],
                ['type' => 'Sky Duplex', 'beds' => '4 Bed · 5 Bath + Terrace', 'size' => 'On request', 'floors' => 'Levels 13 – 14'],
            ],
            'features' => ['Double-height living rooms', 'Private study in every home', 'Rooftop terrace & gym', 'Smart access & video intercom', 'Solar-assisted common areas', 'Dedicated driver lounge'],
            'gallery' => ['living-warm.jpg', 'kitchen-marble.jpg', 'staircase-marble.jpg', 'living-soft.jpg'],
            'nearby' => [['Banani Lake', '2 min'], ['Banani Club', '5 min'], ['Kemal Ataturk Avenue', '4 min'], ['Hazrat Shahjalal Airport', '22 min']],
        ],
        'ionia-house' => [
            'name' => 'Ionia House',
            'area' => 'Baridhara',
            'location' => 'Baridhara Diplomatic Zone',
            'status' => 'Upcoming',
            'order' => 'doric',
            'image' => 'tower-night-blue.jpg',
            'tagline' => 'Disciplined, private and quiet among the embassies.',
            'summary' => 'Ten storeys set back behind a landscaped forecourt in the Diplomatic Zone. Ionia House pairs Doric restraint with generous family layouts, cross-ventilated rooms and some of the quietest streets in the city.',
            'facts' => [
                'Residences' => '3 – 4 Bed',
                'Size' => '3,950 – 4,600 sft',
                'Storeys' => 'G + 10',
                'Handover' => 'Q1 2030 (est.)',
            ],
            'units' => [
                ['type' => 'Type A', 'beds' => '4 Bed · 4 Bath', 'size' => '4,600 sft', 'floors' => 'Levels 2 – 10'],
                ['type' => 'Type B', 'beds' => '3 Bed · 4 Bath', 'size' => '3,950 sft', 'floors' => 'Levels 2 – 10'],
            ],
            'features' => ['Landscaped forecourt', 'Cross-ventilated layouts', 'Imported stone & fittings', 'Children’s play terrace', 'Integrated security', 'Concierge app'],
            'gallery' => ['living-soft.jpg', 'bath-marble.jpg', 'kitchen-marble.jpg', 'grand-hall.jpg'],
            'nearby' => [['Baridhara Park', '3 min'], ['Embassy row', '2 min'], ['International schools', '7 min'], ['Hazrat Shahjalal Airport', '20 min']],
        ],
    ],

    // Neighbourhoods we build in (homepage "Addresses" list)
    'addresses' => [
        ['name' => 'Gulshan', 'info' => 'The Corinthian · Upcoming', 'img' => 'tower-sunset.jpg', 'slug' => 'the-corinthian'],
        ['name' => 'Banani', 'info' => 'Aurelia · Ongoing', 'img' => 'tower-night-curve.jpg', 'slug' => 'aurelia'],
        ['name' => 'Baridhara', 'info' => 'Ionia House · Upcoming', 'img' => 'tower-night-blue.jpg', 'slug' => 'ionia-house'],
        ['name' => 'Bashundhara', 'info' => 'Coming 2027', 'img' => 'rooftop-pool.jpg', 'slug' => null],
        ['name' => 'Dhanmondi', 'info' => 'Coming 2027', 'img' => 'living-soft.jpg', 'slug' => null],
    ],
];
