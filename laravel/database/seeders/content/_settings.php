<?php

// Site-wide settings, seeded with the original values. Edited in Admin → Settings / Menus.
return [
    'brand' => [
        'site_name' => 'HOME TECH Development Ltd',
        'logo_light' => 'assets/logo/horizontal-white.svg',
        'logo_dark' => 'assets/logo/horizontal-black.svg',
        'favicon' => 'assets/logo/favicon.svg',
        'preloader_word' => 'Home Tech',
    ],

    'seo' => [
        'site_name' => 'HOME TECH Development Ltd',
        'default_title' => 'HOME TECH Development Ltd — Your Luxurious Royal Home',
        'default_description' => 'Luxury residences in Dhaka shaped by the timeless orders of classical architecture and built with modern intelligence. HOME TECH Development Ltd — Your Luxurious Royal Home.',
        'og_description' => 'Classical in form. Intelligent by design. Luxury residences in Gulshan, Banani and Baridhara.',
        'og_image' => 'hero-facade.jpg',
        'theme_color' => '#221F1F',
    ],

    'contact' => [
        'phone' => '+880 1700-000000',
        'phone_href' => 'tel:+8801700000000',
        'whatsapp' => 'https://wa.me/8801700000000',
        'email' => 'hello@hometechbd.com',
        'address' => 'Gulshan Avenue, Gulshan 1',
        'city' => 'Dhaka 1212, Bangladesh',
        'map' => 'https://www.google.com/maps/search/?api=1&query=Gulshan+Avenue+Gulshan+1+Dhaka',
        'hours' => [
            ['day' => 'Saturday – Thursday', 'time' => '10:00 am – 7:00 pm'],
            ['day' => 'Friday', 'time' => 'By appointment'],
        ],
    ],

    'menu' => [
        'items' => [
            ['label' => 'About', 'url' => '/about', 'numeral' => 'I'],
            ['label' => 'Residences', 'url' => '/residences', 'numeral' => 'II'],
            ['label' => 'The Signature', 'url' => '/the-signature', 'numeral' => 'III'],
            ['label' => 'Landowners', 'url' => '/landowners', 'numeral' => 'IV'],
            ['label' => 'Buyers', 'url' => '/buyers', 'numeral' => 'V'],
            ['label' => 'Contact', 'url' => '/contact', 'numeral' => 'VI'],
        ],
    ],

    'header' => [
        'enquire_label' => 'Enquire',
        'enquire_href' => '/contact',
        'show_phone' => true,
        'menu_image' => 'grand-hall.jpg',
        'home_crumb' => 'Home',
    ],

    'footer' => [
        'show_top' => true,
        'top_logo' => 'assets/logo/vertical-white.svg',
        'tagline' => 'Your Luxurious<br><em>Royal Home</em>',
        'top_hide_on' => '/the-signature',
        'explore_title' => 'Explore',
        'explore_links' => [
            ['label' => 'About', 'url' => '/about'],
            ['label' => 'Residences', 'url' => '/residences'],
            ['label' => 'The Signature', 'url' => '/the-signature'],
            ['label' => 'Buyers', 'url' => '/buyers'],
            ['label' => 'Journal', 'url' => '#'],
            ['label' => 'Careers', 'url' => '#'],
        ],
        'residences_title' => 'Residences',
        'residences_links' => [
            ['label' => 'Landowners', 'url' => '/landowners'],
        ],
        'contact_title' => 'Contact',
        'address' => "Gulshan Avenue, Gulshan 1\nDhaka 1212",
        'follow_title' => 'Follow',
        'social' => [
            ['label' => 'Facebook', 'url' => '#'],
            ['label' => 'Instagram', 'url' => '#'],
            ['label' => 'LinkedIn', 'url' => '#'],
            ['label' => 'YouTube', 'url' => '#'],
        ],
        'copyright' => '© {year} HOME TECH Development Ltd. All rights reserved.',
        'legal_links' => [
            ['label' => 'Privacy Policy', 'url' => '#'],
            ['label' => 'Terms of Use', 'url' => '#'],
        ],
        'back_to_top' => 'Back to top ↑',
    ],

    'floating' => [
        'whatsapp' => true,
        'call_label' => 'Call',
        'whatsapp_label' => 'WhatsApp',
        'enquire_label' => 'Enquire',
    ],

    'forms' => [
        'button' => 'Request a Consultation',
        'note' => 'By submitting, you agree to be contacted about HOME TECH residences. We never share your details.',
        'error' => 'Something went wrong. Please try again, or call us on {phone}.',
        'thanks_title' => 'Thank you.',
        'thanks_buyer' => 'A residence advisor will be in touch shortly.',
        'thanks_landowner' => 'Our land acquisition team will be in touch within two business days.',
        'thanks_general' => 'Our team will be in touch within one business day.',
        'label_iam' => 'I am a', 'label_buyer' => 'Home buyer', 'label_landowner' => 'Landowner', 'label_other' => 'Other',
        'label_name' => 'Full name', 'label_phone' => 'Phone number', 'label_email' => 'Email (optional)',
        'label_land_location' => 'Land location (area, road)', 'label_land_size' => 'Plot size (katha)', 'label_road_width' => 'Front road width (ft)',
        'label_residence' => 'Residence of interest', 'label_not_sure' => 'Not sure yet: advise me',
        'label_pref' => 'Preferred contact', 'label_call' => 'Call', 'label_whatsapp' => 'WhatsApp', 'label_email_pref' => 'Email',
        'label_message' => 'Message (optional)',
        'country_codes' => [
            ['value' => '+880', 'label' => 'BD +880'],
            ['value' => '+971', 'label' => 'AE +971'],
            ['value' => '+966', 'label' => 'SA +966'],
            ['value' => '+44', 'label' => 'UK +44'],
            ['value' => '+1', 'label' => 'US +1'],
            ['value' => '+61', 'label' => 'AU +61'],
        ],
    ],

    'mail' => [
        'enabled' => false,
        'host' => '', 'port' => 587, 'encryption' => 'tls',
        'username' => '', 'password' => '',
        'from_address' => '', 'from_name' => 'HOME TECH Development Ltd',
        'notify_leads' => true, 'notify_to' => '',
    ],

];
