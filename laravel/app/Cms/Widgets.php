<?php

namespace App\Cms;

/**
 * Registry of page widgets.
 *
 * Each file in app/Cms/widgets/*.php returns [type => definition]. A definition:
 *   label        string   name shown in the admin
 *   group        string   library group (Heroes, Content, Lists, Media, Forms, Calls to action …)
 *   description  string   one line shown in the widget library
 *   templates    ?array   page templates that may use it (null = every template)
 *   fields       array    [key => field] — see FIELD TYPES below
 *
 * The front-end view is resources/views/widgets/{type}.blade.php and receives
 * $d (the saved data), $section, $page and the page context ($residence, $residences …).
 *
 * FIELD TYPES
 *   text, textarea           plain text
 *   html                     one line, allows <em> <br> <strong> (titles)
 *   htmlarea                 several lines, same tags
 *   image                    media library picker (stores a path)
 *   url                      a link: /contact#enquire, #intro, tel:…, https://…
 *   select                   'options' => [value => label]
 *   toggle                   on / off
 *   number
 *   buttons                  list of {label, url, style}
 *   repeater                 'fields' => [...], optional 'item_label' (sub-key used as the row title), 'min', 'max'
 * Every field may set: label, help, default, placeholder, width ('half' | 'third').
 */
class Widgets
{
    private static ?array $all = null;

    public const BUTTON_STYLES = [
        'btn--light' => 'Solid light',
        'btn--ghost-light' => 'Outline light',
        'btn--dark' => 'Solid dark',
        'btn--line' => 'Outline dark',
    ];

    public static function all(): array
    {
        if (self::$all === null) {
            self::$all = [];
            foreach (glob(__DIR__ . '/widgets/*.php') ?: [] as $file) {
                self::$all += (array) require $file;
            }
            uasort(self::$all, fn ($a, $b) => [$a['group'] ?? 'Z', $a['label']] <=> [$b['group'] ?? 'Z', $b['label']]);
        }

        return self::$all;
    }

    public static function get(string $type): ?array
    {
        return self::all()[$type] ?? null;
    }

    /** Widgets that may be added to a page of the given template. */
    public static function forTemplate(string $template): array
    {
        return array_filter(self::all(), fn ($w) => empty($w['templates']) || in_array($template, $w['templates'], true));
    }

    /** Default data for a new widget of this type. */
    public static function defaults(string $type): array
    {
        return self::defaultsFor((self::get($type) ?? [])['fields'] ?? []);
    }

    /** Default values for any field list (used by widget, residence and settings forms). */
    public static function defaultsFor(array $fields): array
    {
        $out = [];
        foreach ($fields as $key => $f) {
            if (array_key_exists('default', $f)) {
                $out[$key] = $f['default'];
            } elseif (in_array($f['type'], ['repeater', 'buttons'], true)) {
                $out[$key] = [];
            } elseif ($f['type'] === 'toggle') {
                $out[$key] = false;
            } else {
                $out[$key] = '';
            }
        }

        return $out;
    }

    /** Field definition for a "buttons" field, expanded into a repeater. */
    public static function buttonFields(): array
    {
        return [
            'label' => ['type' => 'text', 'label' => 'Button text', 'width' => 'third'],
            'url' => ['type' => 'url', 'label' => 'Link', 'width' => 'third'],
            'style' => ['type' => 'select', 'label' => 'Style', 'options' => self::BUTTON_STYLES, 'default' => 'btn--light', 'width' => 'third'],
            'new_tab' => ['type' => 'toggle', 'label' => 'Open in a new tab'],
        ];
    }

    /**
     * Clean submitted widget data against the schema: keep known keys, cast toggles
     * and numbers, re-index repeaters and drop empty repeater rows.
     */
    public static function sanitize(array $fields, array $input): array
    {
        $out = [];
        foreach ($fields as $key => $f) {
            $v = $input[$key] ?? null;
            switch ($f['type']) {
                case 'toggle':
                    $out[$key] = (bool) $v;
                    break;
                case 'number':
                    $out[$key] = $v === null || $v === '' ? '' : $v + 0;
                    break;
                case 'buttons':
                case 'repeater':
                    $sub = $f['type'] === 'buttons' ? self::buttonFields() : ($f['fields'] ?? []);
                    $rows = [];
                    foreach ((array) $v as $row) {
                        if (! is_array($row)) {
                            continue;
                        }
                        $clean = self::sanitize($sub, $row);
                        // A row counts as filled when any non-select, non-toggle value is set.
                        $content = array_filter($sub, fn ($sf) => ! in_array($sf['type'], ['select', 'toggle'], true));
                        $check = $content ? array_intersect_key($clean, $content) : $clean;
                        $filled = array_filter($check, fn ($x) => is_array($x) ? $x !== [] : ($x !== '' && $x !== null && $x !== false));
                        if ($filled !== []) {
                            $rows[] = $clean;
                        }
                    }
                    $out[$key] = $rows;
                    break;
                default:
                    $out[$key] = is_string($v) ? str_replace("\r\n", "\n", $v) : ($v ?? '');
            }
        }

        // Every image with a mobile slot always has a mobile image: an empty one takes the desktop image.
        if (isset($fields['image_mobile']) && ($out['image_mobile'] ?? '') === '') {
            $out['image_mobile'] = $out['image'] ?? '';
        }

        return $out;
    }
}
