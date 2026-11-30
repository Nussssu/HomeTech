<?php

namespace App\Cms;

/**
 * Field lists for Admin → Settings. Each group is saved as one row in `settings`
 * and read on the site with cms('group.key').
 */
class SettingsSchema
{
    public static function groups(): array
    {
        return [
            'contact' => [
                'label' => 'Contact details',
                'description' => 'Used in the header, footer, menu, forms, WhatsApp button and every {phone}/{email} token.',
                'fields' => [
                    'phone' => ['type' => 'text', 'label' => 'Phone (as shown)', 'placeholder' => '+880 1700-000000', 'width' => 'half'],
                    'phone_href' => ['type' => 'text', 'label' => 'Phone link', 'placeholder' => 'tel:+8801700000000', 'width' => 'half'],
                    'whatsapp' => ['type' => 'text', 'label' => 'WhatsApp link', 'placeholder' => 'https://wa.me/8801700000000', 'width' => 'half'],
                    'email' => ['type' => 'text', 'label' => 'Email', 'width' => 'half'],
                    'address' => ['type' => 'text', 'label' => 'Address line', 'width' => 'half'],
                    'city' => ['type' => 'text', 'label' => 'City & postcode', 'width' => 'half'],
                    'map' => ['type' => 'url', 'label' => 'Google Maps link (Get Directions)'],
                    'hours' => ['type' => 'repeater', 'label' => 'Opening hours', 'item_label' => 'day', 'fields' => [
                        'day' => ['type' => 'text', 'label' => 'Days', 'width' => 'half'],
                        'time' => ['type' => 'text', 'label' => 'Hours', 'width' => 'half'],
                    ]],
                ],
            ],
            'header' => [
                'area' => 'pages',
                'label' => 'Header & menu',
                'description' => 'Top bar of every page and the full-screen menu. Menu links are edited under Menus.',
                'fields' => [
                    'enquire_label' => ['type' => 'text', 'label' => 'Header button text', 'width' => 'half'],
                    'enquire_href' => ['type' => 'url', 'label' => 'Header button link (default)', 'help' => 'Each page can override this in its page settings.', 'width' => 'half'],
                    'show_phone' => ['type' => 'toggle', 'label' => 'Show the phone number in the header', 'width' => 'half'],
                    'home_crumb' => ['type' => 'text', 'label' => 'Breadcrumb "Home" text', 'width' => 'half'],
                    'menu_image' => ['type' => 'image', 'label' => 'Full-screen menu image'],
                ],
            ],
            'footer' => [
                'area' => 'pages',
                'label' => 'Footer',
                'description' => 'Column titles and texts. Footer links are edited under Menus.',
                'fields' => [
                    'show_top' => ['type' => 'toggle', 'label' => 'Show the logo & tagline block at the top of the footer', 'default' => true],
                    'top_logo' => ['type' => 'image', 'label' => 'Footer logo', 'default' => 'assets/logo/vertical-white.svg', 'width' => 'half'],
                    'tagline' => ['type' => 'htmlarea', 'label' => 'Footer tagline', 'default' => 'Your Luxurious<br><em>Royal Home</em>', 'help' => 'Use <br> for a new line and <em>…</em> for the gold italic words.', 'width' => 'half'],
                    'top_hide_on' => ['type' => 'textarea', 'label' => 'Hide the logo & tagline block on these pages', 'default' => '/the-signature', 'help' => 'One page address per line, e.g. /the-signature. Leave empty to show it on every page.'],
                    'explore_title' => ['type' => 'text', 'label' => 'Column 1 title', 'width' => 'half'],
                    'residences_title' => ['type' => 'text', 'label' => 'Column 2 title (lists residences)', 'width' => 'half'],
                    'contact_title' => ['type' => 'text', 'label' => 'Column 3 title', 'width' => 'half'],
                    'follow_title' => ['type' => 'text', 'label' => 'Column 4 title', 'width' => 'half'],
                    'address' => ['type' => 'textarea', 'label' => 'Footer address'],
                    'copyright' => ['type' => 'text', 'label' => 'Copyright line', 'help' => '{year} becomes the current year.'],
                    'back_to_top' => ['type' => 'text', 'label' => '"Back to top" text'],
                ],
            ],
            'forms' => [
                'area' => 'pages',
                'label' => 'Enquiry forms',
                'description' => 'Labels, messages and country codes used by every enquiry form.',
                'fields' => [
                    'button' => ['type' => 'text', 'label' => 'Default submit button', 'width' => 'half'],
                    'thanks_title' => ['type' => 'text', 'label' => 'Thank-you title', 'width' => 'half'],
                    'thanks_buyer' => ['type' => 'text', 'label' => 'Thank-you message: buyers'],
                    'thanks_landowner' => ['type' => 'text', 'label' => 'Thank-you message: landowners'],
                    'thanks_general' => ['type' => 'text', 'label' => 'Thank-you message: others'],
                    'note' => ['type' => 'textarea', 'label' => 'Privacy note under the button'],
                    'error' => ['type' => 'text', 'label' => 'Error message', 'help' => '{phone} becomes your phone number.'],
                    'label_name' => ['type' => 'text', 'label' => 'Name field', 'width' => 'third'],
                    'label_phone' => ['type' => 'text', 'label' => 'Phone field', 'width' => 'third'],
                    'label_email' => ['type' => 'text', 'label' => 'Email field', 'width' => 'third'],
                    'label_residence' => ['type' => 'text', 'label' => 'Residence field', 'width' => 'third'],
                    'label_not_sure' => ['type' => 'text', 'label' => '"Not sure" option', 'width' => 'third'],
                    'label_message' => ['type' => 'text', 'label' => 'Message field', 'width' => 'third'],
                    'label_land_location' => ['type' => 'text', 'label' => 'Land location field', 'width' => 'third'],
                    'label_land_size' => ['type' => 'text', 'label' => 'Plot size field', 'width' => 'third'],
                    'label_road_width' => ['type' => 'text', 'label' => 'Road width field', 'width' => 'third'],
                    'label_iam' => ['type' => 'text', 'label' => '"I am a" title', 'width' => 'third'],
                    'label_buyer' => ['type' => 'text', 'label' => 'Buyer option', 'width' => 'third'],
                    'label_landowner' => ['type' => 'text', 'label' => 'Landowner option', 'width' => 'third'],
                    'label_other' => ['type' => 'text', 'label' => 'Other option', 'width' => 'third'],
                    'label_pref' => ['type' => 'text', 'label' => 'Preferred contact title', 'width' => 'third'],
                    'label_call' => ['type' => 'text', 'label' => 'Call option', 'width' => 'third'],
                    'label_whatsapp' => ['type' => 'text', 'label' => 'WhatsApp option', 'width' => 'third'],
                    'label_email_pref' => ['type' => 'text', 'label' => 'Email option', 'width' => 'third'],
                    'country_codes' => ['type' => 'repeater', 'label' => 'Country codes', 'item_label' => 'label', 'help' => 'The first one is selected by default.', 'fields' => [
                        'value' => ['type' => 'text', 'label' => 'Code', 'placeholder' => '+880', 'width' => 'half'],
                        'label' => ['type' => 'text', 'label' => 'Shown as', 'placeholder' => 'BD +880', 'width' => 'half'],
                    ]],
                ],
            ],
            'floating' => [
                'area' => 'pages',
                'label' => 'Floating buttons',
                'description' => 'WhatsApp bubble on desktop and the action bar on phones.',
                'fields' => [
                    'whatsapp' => ['type' => 'toggle', 'label' => 'Show the floating WhatsApp button'],
                    'call_label' => ['type' => 'text', 'label' => 'Mobile bar: call', 'width' => 'third'],
                    'whatsapp_label' => ['type' => 'text', 'label' => 'Mobile bar: WhatsApp', 'width' => 'third'],
                    'enquire_label' => ['type' => 'text', 'label' => 'Mobile bar: enquire', 'width' => 'third'],
                ],
            ],
            'brand' => [
                'label' => 'Brand & logos',
                'description' => 'Logos, favicon and the word shown while pages load.',
                'fields' => [
                    'site_name' => ['type' => 'text', 'label' => 'Company name', 'width' => 'half'],
                    'preloader_word' => ['type' => 'text', 'label' => 'Loading screen word', 'width' => 'half'],
                    'logo_light' => ['type' => 'image', 'label' => 'Logo for dark backgrounds', 'width' => 'third'],
                    'logo_dark' => ['type' => 'image', 'label' => 'Logo for light backgrounds', 'width' => 'third'],
                    'favicon' => ['type' => 'image', 'label' => 'Browser tab icon', 'width' => 'third'],
                ],
            ],
            'seo' => [
                'label' => 'SEO & sharing',
                'description' => 'Defaults used when a page has no title, description or share image of its own.',
                'fields' => [
                    'site_name' => ['type' => 'text', 'label' => 'Site name (added after page titles)'],
                    'default_title' => ['type' => 'text', 'label' => 'Default page title'],
                    'default_description' => ['type' => 'textarea', 'label' => 'Default description'],
                    'og_description' => ['type' => 'textarea', 'label' => 'Default share text (Facebook, WhatsApp…)'],
                    'og_image' => ['type' => 'image', 'label' => 'Default share image', 'width' => 'half'],
                    'theme_color' => ['type' => 'text', 'label' => 'Mobile browser colour', 'placeholder' => '#221F1F', 'width' => 'half'],
                ],
            ],
        ];
    }

    /** Settings groups that hold page content: edited under Pages → Shared on every page. */
    public static function pageParts(): array
    {
        return array_filter(self::groups(), fn ($g) => ($g['area'] ?? '') === 'pages');
    }

    /** Site-wide setup shown under Settings (logos, contact, SEO). */
    public static function siteGroups(): array
    {
        return array_filter(self::groups(), fn ($g) => ($g['area'] ?? '') !== 'pages');
    }

    /** Menus page: navigation and footer link lists (stored inside the menu / footer groups). */
    public static function menus(): array
    {
        $link = fn (string $label) => ['type' => 'repeater', 'label' => $label, 'item_label' => 'label', 'fields' => [
            'label' => ['type' => 'text', 'label' => 'Text', 'width' => 'half'],
            'url' => ['type' => 'url', 'label' => 'Link', 'width' => 'half'],
        ]];

        return [
            'menu' => [
                'items' => ['type' => 'repeater', 'label' => 'Main menu', 'item_label' => 'label', 'help' => 'Shown in the header and the full-screen menu. Drag to reorder.', 'fields' => [
                    'label' => ['type' => 'text', 'label' => 'Text', 'width' => 'third'],
                    'url' => ['type' => 'url', 'label' => 'Link', 'width' => 'third'],
                    'numeral' => ['type' => 'text', 'label' => 'Menu numeral', 'placeholder' => 'I, II…', 'width' => 'third'],
                ]],
            ],
            'footer' => [
                'explore_links' => $link('Footer column 1 links'),
                'residences_links' => $link('Footer column 2: extra links under the residences'),
                'social' => $link('Footer column 4: social links'),
                'legal_links' => $link('Footer bottom links'),
            ],
        ];
    }
}
