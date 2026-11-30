<?php

namespace App\Cms;

/** Field sets shared by many widgets, so every widget edits the same way. */
class Fields
{
    public const BACKGROUNDS = ['' => 'Marble (default)', 'bg-parchment' => 'Parchment', 'bg-obsidian' => 'Obsidian (dark)'];

    public const ORDERS = ['doric' => 'Doric', 'ionic' => 'Ionic', 'corinthian' => 'Corinthian'];

    public const HEAD_LAYOUTS = ['split' => 'Title left, intro right', 'center' => 'Centred', 'plain' => 'Stacked'];

    /** Eyebrow + title + intro paragraph above a section. */
    public static function head(string $layout = 'split'): array
    {
        return [
            'eyebrow' => ['type' => 'text', 'label' => 'Eyebrow (small heading)', 'width' => 'half'],
            'head_layout' => ['type' => 'select', 'label' => 'Heading layout', 'options' => self::HEAD_LAYOUTS, 'default' => $layout, 'width' => 'half'],
            'title' => ['type' => 'html', 'label' => 'Title', 'help' => 'Wrap words in <em>…</em> for the italic accent, <br> for a new line.'],
            'lede' => ['type' => 'textarea', 'label' => 'Intro text', 'help' => 'Leave empty to hide.'],
        ];
    }

    /** Background, anchor and spacing options for a section. */
    public static function wrapper(string $bg = ''): array
    {
        return [
            'background' => ['type' => 'select', 'label' => 'Background', 'options' => self::BACKGROUNDS, 'default' => $bg, 'width' => 'third'],
            'anchor' => ['type' => 'text', 'label' => 'Anchor ID', 'help' => 'Lets buttons link here with #id.', 'width' => 'third'],
            'no_top_padding' => ['type' => 'toggle', 'label' => 'Remove top spacing', 'width' => 'third'],
        ];
    }

    public static function buttons(string $label = 'Buttons'): array
    {
        return ['type' => 'buttons', 'label' => $label];
    }
}
