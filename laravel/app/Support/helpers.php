<?php

use App\Models\Setting;

if (! function_exists('cms')) {
    /** Read a site setting, e.g. cms('contact.phone'). */
    function cms(string $key, mixed $default = null): mixed
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('cms_img')) {
    /**
     * Public URL for a stored image value. Accepts a bare filename from the original
     * site (served from assets/img/), a public-relative path (uploads/…), or a full URL.
     */
    function cms_img(?string $path): string
    {
        $path = trim((string) $path);
        if ($path === '') {
            return '';
        }
        if (preg_match('#^(https?:)?//#i', $path) || str_starts_with($path, 'data:')) {
            return $path;
        }
        $path = ltrim($path, '/');

        return asset(str_contains($path, '/') ? $path : 'assets/img/' . $path);
    }
}

if (! function_exists('cms_t')) {
    /**
     * Replace contact tokens typed in the admin with the live values from Settings,
     * so a phone number changed once updates everywhere: {phone} {phone_href} {whatsapp}
     * {email} {address} {city} {map} {year}.
     */
    function cms_t(?string $text): string
    {
        $text = (string) $text;
        if (! str_contains($text, '{')) {
            return $text;
        }
        $c = Setting::get('contact', []);

        return strtr($text, [
            '{phone}' => $c['phone'] ?? '', '{phone_href}' => $c['phone_href'] ?? '',
            '{whatsapp}' => $c['whatsapp'] ?? '', '{email}' => $c['email'] ?? '',
            '{address}' => $c['address'] ?? '', '{city}' => $c['city'] ?? '',
            '{map}' => $c['map'] ?? '', '{year}' => date('Y'),
        ]);
    }
}

if (! function_exists('cms_url')) {
    /** Resolve a link typed in the admin: '/contact#enquire', '#intro', 'tel:…', {whatsapp} or a full URL. */
    function cms_url(?string $href): string
    {
        $href = trim(cms_t($href));
        if ($href === '' || $href === '#') {
            return '#';
        }
        if (str_starts_with($href, '#') || str_starts_with($href, '?') || preg_match('#^([a-z][a-z0-9+.-]*:|//)#i', $href)) {
            return $href;
        }

        return url('/' . ltrim($href, '/'));
    }
}

if (! function_exists('cms_html')) {
    /** Inline rich text (titles with <em>, <br> …): keep a small set of safe tags. */
    function cms_html(?string $html): string
    {
        $clean = strip_tags((string) $html, '<em><i><strong><b><br><span><small><sup><a><u>');
        $clean = preg_replace('/\s+on[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean);

        return preg_replace('/(href\s*=\s*["\']?)\s*javascript:/i', '$1#', $clean);
    }
}

if (! function_exists('cms_lines')) {
    /** Split multi-line text (one item per line) into an array. */
    function cms_lines(?string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $text)), fn ($l) => $l !== ''));
    }
}

if (! function_exists('cms_buttons')) {
    /**
     * Render a list of buttons from a repeater: [['label','url','style'], …].
     * Styles map to the site's existing button classes.
     */
    function cms_buttons(?array $buttons, string $default = 'btn--light'): string
    {
        $out = '';
        foreach ($buttons ?? [] as $b) {
            if (! is_array($b) || trim($b['label'] ?? '') === '') {
                continue;
            }
            $style = $b['style'] ?? $default;
            $target = ! empty($b['new_tab']) ? ' target="_blank" rel="noopener"' : '';
            $out .= '<a href="' . e(cms_url($b['url'] ?? '#')) . '" class="btn ' . e($style) . '"' . $target . '><span>' . e($b['label']) . '</span></a>';
        }

        return $out;
    }
}
