<?php

namespace App\Cms;

/** Line icons used by benefit / feature widgets (40×40 viewBox, stroked by CSS). */
class Icons
{
    public const ALL = [
        'columns' => ['Colonnade', '<path d="M6 34h28M9 34V14M31 34V14M15 34V14M25 34V14M5 14h30L20 5z"/>'],
        'rooms' => ['Rooms / volume', '<rect x="7" y="5" width="26" height="30" rx="1"/><path d="M7 20h26M20 5v30"/>'],
        'bulb' => ['Smart home', '<path d="M20 6a9 9 0 0 0-5.6 16c.8.7 1.1 1.6 1.1 2.5V27h9v-2.5c0-.9.4-1.8 1.1-2.5A9 9 0 0 0 20 6zM16 31h8M17 35h6"/>'],
        'shield' => ['Security', '<path d="M20 4l12 5v9c0 8.5-5.4 14-12 17-6.6-3-12-8.5-12-17V9z"/><path d="M14.5 20l4 4 7-7.5"/>'],
        'document' => ['Document', '<path d="M8 6h18l6 6v22H8z"/><path d="M26 6v6h6M13 18h14M13 23h14M13 28h9"/>'],
        'clock' => ['Clock', '<circle cx="20" cy="20" r="14"/><path d="M20 11v9l6 4"/>'],
        'key' => ['Key', '<circle cx="13" cy="20" r="7"/><path d="M20 20h15M30 20v5M35 20v4"/>'],
        'home' => ['Home', '<path d="M5 19L20 6l15 13"/><path d="M9 16v18h22V16M17 34v-9h6v9"/>'],
        'leaf' => ['Leaf', '<path d="M8 32C8 16 18 7 34 6c-1 16-10 26-26 26z"/><path d="M8 32l14-14"/>'],
        'star' => ['Star', '<path d="M20 5l4.5 9.5 10.5 1.3-7.7 7.2 2 10.4L20 28.2l-9.3 5.2 2-10.4L5 15.8l10.5-1.3z"/>'],
        'globe' => ['Globe', '<circle cx="20" cy="20" r="14"/><path d="M6 20h28M20 6c4 4 6 9 6 14s-2 10-6 14c-4-4-6-9-6-14s2-10 6-14z"/>'],
        'chat' => ['Conversation', '<path d="M6 8h28v18H18l-8 6v-6H6z"/><path d="M12 15h16M12 20h10"/>'],
    ];

    public static function options(): array
    {
        return array_map(fn ($i) => $i[0], self::ALL);
    }

    public static function svg(?string $key): string
    {
        $paths = self::ALL[$key][1] ?? self::ALL['columns'][1];

        return '<svg viewBox="0 0 40 40" aria-hidden="true">' . $paths . '</svg>';
    }
}
