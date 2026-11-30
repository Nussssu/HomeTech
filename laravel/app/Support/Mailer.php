<?php

namespace App\Support;

use App\Cms\Widgets;
use App\Models\EmailLog;
use App\Models\Lead;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;

/**
 * Sends branded HTML email through the SMTP account saved in Admin → Email & SMTP.
 * Every word, the logo and the colours come from Admin → Email & SMTP → Email Templates.
 * Every send is recorded in Email Logs.
 */
class Mailer
{
    public const TEMPLATE_NAMES = [
        'lead_alert' => 'New enquiry alert',
        'auto_reply' => 'Auto-reply to visitor',
        'lead_reply' => 'Reply to lead',
        'test' => 'Test email',
    ];

    /* ------------------------------------------------------------------
     | Schemas (drive the admin form) and defaults
     * ------------------------------------------------------------------ */

    public static function designFields(): array
    {
        return [
            'logo' => ['type' => 'image', 'label' => 'Logo', 'help' => 'Use a PNG or JPG: most mail apps (Gmail, Outlook) do not show SVG images.'],
            'logo_width' => ['type' => 'number', 'label' => 'Logo width (px)', 'width' => 'third'],
            'accent_color' => ['type' => 'text', 'label' => 'Accent colour', 'placeholder' => '#F26E21', 'width' => 'third'],
            'background_color' => ['type' => 'text', 'label' => 'Background colour', 'placeholder' => '#F3E9DA', 'width' => 'third'],
            'footer' => ['type' => 'textarea', 'label' => 'Footer text (every email)', 'help' => 'Placeholders work here too, e.g. {company_address}.'],
        ];
    }

    public static function designDefaults(): array
    {
        return [
            'logo' => 'assets/logo/email-logo.png',
            'logo_width' => 190,
            'accent_color' => '#F26E21',
            'background_color' => '#F3E9DA',
            'footer' => "{site}\n{company_address}\n{company_phone} · {company_email}",
        ];
    }

    public static function templateFields(string $key): array
    {
        $fields = [
            'subject' => ['type' => 'text', 'label' => 'Subject'],
            'html' => ['type' => 'textarea', 'label' => 'Body', 'rows' => 16, 'code' => true, 'help' => 'HTML is allowed. Placeholder values are escaped before they are inserted. Use class="button" on a link for the coloured button.'],
        ];
        if ($key === 'auto_reply') {
            $fields = ['enabled' => ['type' => 'toggle', 'label' => 'Send this email to visitors who leave an email address']] + $fields;
        }
        if ($key === 'lead_reply') {
            $fields['html']['help'] = 'HTML is allowed. {{ reply }} is where the message you type on the lead goes.';
            $fields['reply_text'] = ['type' => 'textarea', 'label' => 'Starting text in the reply box', 'rows' => 7, 'help' => 'Pre-filled on each lead; you can change it before sending.'];
        }

        return $fields;
    }

    public static function templateDefaults(): array
    {
        return [
            'lead_alert' => [
                'subject' => 'New enquiry: {{ name }}',
                'html' => "<h1>New enquiry</h1>\n\n<p><strong>{{ name }}</strong> got in touch via {{ page }} on {{ date }}.</p>\n\n<table>\n  <tr><th>Name</th><td>{{ name }}</td></tr>\n  <tr><th>Email</th><td>{{ email }}</td></tr>\n  <tr><th>Phone</th><td>{{ phone }}</td></tr>\n  <tr><th>Enquiry</th><td>{{ type }}</td></tr>\n  <tr><th>Interested in</th><td>{{ interest }}</td></tr>\n  <tr><th>Preferred contact</th><td>{{ pref }}</td></tr>\n</table>\n\n<blockquote>{{ message }}</blockquote>\n\n<p><a href=\"{{ admin_link }}\" class=\"button\">Open in admin</a></p>",
            ],
            'auto_reply' => [
                'enabled' => false,
                'subject' => 'Thank you for contacting {{ site }}',
                'html' => "<h1>Thank you, {{ name }}.</h1>\n\n<p>We have received your enquiry. A residence advisor will be in touch within one business day, by {{ pref }}.</p>\n\n<table>\n  <tr><th>Your enquiry</th><td>{{ interest }}</td></tr>\n  <tr><th>Phone</th><td>{{ phone }}</td></tr>\n</table>\n\n<p>If you would like to speak to us sooner, call {{ company_phone }} or simply reply to this email.</p>\n\n<p><a href=\"{{ site_url }}/residences\" class=\"button\">Explore residences</a></p>",
            ],
            'lead_reply' => [
                'subject' => 'Your enquiry with {{ site }}',
                'html' => "<h1>Thank you for your enquiry</h1>\n\n<p>{{ reply }}</p>\n\n<p><a href=\"{{ site_url }}\" class=\"button\">Visit our website</a></p>",
                'reply_text' => "Dear {{ name }},\n\nThank you for your enquiry{{ about }}.\n\n\nWarm regards,\n{{ sender }}\n{{ site }}\n{{ company_phone }}",
            ],
            'test' => [
                'subject' => 'Test email from {{ site }}',
                'html' => "<h1>Your email is working</h1>\n\n<p>This test was sent from your website admin panel on {{ date }}.</p>\n\n<p>New enquiries can now be emailed to your team, and you can reply to leads straight from the admin.</p>\n\n<p><a href=\"{{ admin_url }}\" class=\"button\">Open the admin</a></p>",
            ],
        ];
    }

    public static function design(): array
    {
        return array_replace(self::designDefaults(), array_filter((array) Setting::get('mail_design', []), fn ($v) => $v !== '' && $v !== null));
    }

    public static function template(string $key): array
    {
        $saved = (array) Setting::get('mail_templates.' . $key, []);
        // Templates saved before the redesign only had subject + body.
        $saved = array_filter(array_intersect_key($saved, self::templateFields($key)), fn ($v) => $v !== '' && $v !== null);

        return array_replace(self::templateDefaults()[$key] ?? [], $saved);
    }

    /* ------------------------------------------------------------------
     | Placeholders
     * ------------------------------------------------------------------ */

    public static function placeholders(?Lead $lead = null): array
    {
        $map = [
            '{site}' => (string) cms('brand.site_name', ''),
            '{site_url}' => rtrim(url('/'), '/'),
            '{admin_url}' => route('admin.dashboard'),
            '{company_phone}' => (string) cms('contact.phone', ''),
            '{company_email}' => (string) cms('contact.email', ''),
            '{company_address}' => trim(cms('contact.address', '') . ', ' . cms('contact.city', ''), ', '),
            '{date}' => now()->format('j M Y, H:i'),
            '{sender}' => (string) (Auth::user()->name ?? ''),
        ];
        if ($lead) {
            $map += [
                '{name}' => $lead->name,
                '{type}' => Lead::TYPES[$lead->type] ?? (string) $lead->type,
                '{phone}' => $lead->fullPhone(),
                '{email}' => (string) $lead->email,
                '{interest}' => $lead->interest() === '—' ? '' : $lead->interest(),
                '{residence}' => (string) $lead->residence,
                '{about}' => $lead->residence ? ' about ' . $lead->residence : '',
                '{pref}' => $lead->pref ?: 'call',
                '{page}' => $lead->source ?: 'the website',
                '{message}' => (string) $lead->message,
                '{admin_link}' => $lead->exists ? route('admin.leads.show', $lead) : route('admin.leads.index'),
            ];
        }

        return $map;
    }

    /** Replace {{ name }} (and the older {name}) placeholders. $html escapes the values. */
    public static function fill(string $text, ?Lead $lead = null, bool $html = false, array $raw = []): string
    {
        $map = self::placeholders($lead);
        $aliases = ['source_page' => 'page', 'submitted_at' => 'date', 'admin_lead_url' => 'admin_link'];
        $val = function (string $k) use ($map, $aliases) {
            $k = $aliases[$k] ?? $k;

            return array_key_exists('{' . $k . '}', $map) ? (string) $map['{' . $k . '}'] : null;
        };
        $one = function (string $k, string $whole) use ($val, $raw, $html) {
            $k = strtolower($k);
            if (array_key_exists($k, $raw)) {
                return $raw[$k]; // already-safe HTML, e.g. {{ reply }}
            }
            $v = $val($k);

            return $v === null ? $whole : ($html ? e($v) : $v);
        };

        $text = preg_replace_callback('/\{\{\s*([a-z_]+)\s*\}\}/i', fn ($m) => $one($m[1], $m[0]), $text);

        return preg_replace_callback('/\{([a-z_]+)\}/i', fn ($m) => $one($m[1], $m[0]), $text);
    }

    /** A made-up lead used to preview templates. */
    public static function sampleLead(): Lead
    {
        return new Lead([
            'type' => 'buyer', 'name' => 'Ayesha Rahman', 'cc' => '+880', 'phone' => '1711 000000',
            'email' => 'ayesha@example.com', 'residence' => 'Aurelia · Banani', 'pref' => 'whatsapp',
            'source' => '/residences/aurelia', 'message' => 'I would like to visit the sales lounge this weekend to see the duplex layouts.',
        ]);
    }

    /* ------------------------------------------------------------------
     | Rendering
     * ------------------------------------------------------------------ */

    /**
     * Build an email from a template.
     * $reply: the message typed on a lead (replaces {{ reply }} in "Reply to lead").
     * @return array{subject:string, html:string, text:string}
     */
    public static function render(string $key, ?Lead $lead = null, ?array $tpl = null, ?array $design = null, ?string $reply = null, ?string $subject = null, bool $forPreview = false): array
    {
        $tpl ??= self::template($key);
        $design ??= self::design();
        if ($reply === null && $key === 'lead_reply') {
            $reply = self::fill((string) ($tpl['reply_text'] ?? ''), $lead);
        }
        $raw = $reply !== null ? ['reply' => nl2br(e($reply), false)] : [];

        $body = self::fill((string) ($tpl['html'] ?? ''), $lead, true, $raw);
        // Leave out table rows and quote boxes whose placeholder came out empty.
        $body = preg_replace('#<tr>\s*<th>[^<]*</th>\s*<td>\s*</td>\s*</tr>\s*#i', '', $body);
        $body = preg_replace('#<blockquote>\s*</blockquote>\s*#i', '', $body);

        $subject = $subject !== null ? $subject : self::fill((string) ($tpl['subject'] ?? ''), $lead);
        $footer = trim(self::fill((string) ($design['footer'] ?? ''), $lead));
        $accent = self::color($design['accent_color'] ?? '', '#F26E21');
        $logo = (string) ($design['logo'] ?? '');

        $html = view('emails.layout', [
            'content' => $body,
            'footer' => $footer,
            'subject' => $subject,
            'preheader' => \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($body))), 110),
            'accent' => $accent,
            'bg' => self::color($design['background_color'] ?? '', '#F3E9DA'),
            // Real emails embed the logo (works even before the site is online); previews link to it.
            'logoSrc' => $logo === '' ? '' : ($forPreview ? cms_img($logo) : '%%LOGO%%'),
            'logoWidth' => max(60, min(400, (int) ($design['logo_width'] ?? 190))),
            'site' => (string) cms('brand.site_name', ''),
        ])->render();

        try {
            $html = (new \TijsVerkoyen\CssToInlineStyles\CssToInlineStyles)->convert($html, view('emails.content-css', ['accent' => $accent])->render());
        } catch (\Throwable) {
            // Fall back to the <style> block if inlining fails.
        }

        return ['subject' => $subject, 'html' => $html, 'text' => self::plain($body, $footer)];
    }

    private static function plain(string $html, string $footer): string
    {
        $t = preg_replace('#<a [^>]*href="([^"]+)"[^>]*>(.*?)</a>#is', '$2: $1', $html);
        $t = preg_replace('#<tr>\s*<th>(.*?)</th>\s*<td>(.*?)</td>\s*</tr>#is', "$1: $2\n", $t);
        $t = preg_replace('#<br\s*/?>#i', "\n", $t);
        $t = preg_replace('#</(p|h[1-6]|blockquote|table|div|li)>#i', "\n\n", $t);
        $t = html_entity_decode(strip_tags($t), ENT_QUOTES, 'UTF-8');
        $t = trim(preg_replace("/\n{3,}/", "\n\n", preg_replace("/[ \t]+\n/", "\n", $t)));

        return $footer !== '' ? $t . "\n\n—\n" . $footer : $t;
    }

    private static function color(string $v, string $fallback): string
    {
        return preg_match('/^#[0-9a-f]{3}([0-9a-f]{3})?$/i', trim($v)) ? trim($v) : $fallback;
    }

    /** Local file for the logo (to embed it), or null when it is an external URL. */
    private static function logoPath(): ?string
    {
        $logo = trim((string) (self::design()['logo'] ?? ''));
        if ($logo === '' || preg_match('#^(https?:)?//#i', $logo)) {
            return null;
        }
        $rel = str_contains($logo, '/') ? ltrim($logo, '/') : 'assets/img/' . $logo;
        $abs = public_path($rel);

        return is_file($abs) ? $abs : null;
    }

    /* ------------------------------------------------------------------
     | Sending
     * ------------------------------------------------------------------ */

    public static function configured(): bool
    {
        $m = Setting::get('mail', []);

        return ! empty($m['enabled']) && ! empty($m['host']) && ! empty($m['from_address']);
    }

    /** Point Laravel's mailer at the saved SMTP account for this request. */
    public static function apply(): void
    {
        $m = Setting::get('mail', []);
        $password = '';
        if (! empty($m['password'])) {
            try {
                $password = Crypt::decryptString($m['password']);
            } catch (\Throwable) {
                $password = '';
            }
        }

        Config::set('mail.default', 'cms_smtp');
        Config::set('mail.mailers.cms_smtp', [
            'transport' => 'smtp',
            'scheme' => ($m['encryption'] ?? '') === 'ssl' ? 'smtps' : 'smtp',
            'host' => $m['host'] ?? '',
            'port' => (int) ($m['port'] ?? 587),
            'username' => $m['username'] ?? null,
            'password' => $password,
            'timeout' => 15,
        ]);
        Config::set('mail.from', ['address' => $m['from_address'] ?? '', 'name' => ($m['from_name'] ?? '') ?: cms('brand.site_name', '')]);
        Mail::purge('cms_smtp');
    }

    /** Send a template-rendered email ({subject, html, text}) and record it in Email Logs. Throws on failure (after logging). */
    public static function deliver(string|array $to, array $mail, ?string $replyTo = null, string $template = 'test', ?Lead $lead = null): void
    {
        $log = EmailLog::create([
            'template' => $template,
            'to' => implode(', ', (array) $to),
            'subject' => $mail['subject'],
            'body' => $mail['text'],
            'status' => 'sending',
            'lead_id' => $lead?->exists ? $lead->id : null,
            'user_id' => Auth::id(),
        ]);

        try {
            self::apply();
            $logoPath = self::logoPath();
            Mail::send([], [], function ($msg) use ($to, $mail, $replyTo, $logoPath) {
                $msg->to($to)->subject($mail['subject']);
                if ($replyTo) {
                    $msg->replyTo($replyTo);
                }
                $src = $logoPath ? $msg->embed($logoPath) : cms_img(self::design()['logo'] ?? '');
                $msg->html(str_replace('%%LOGO%%', $src, $mail['html']));
                $msg->text($mail['text']);
            });
            $log->update(['status' => 'sent']);
        } catch (\Throwable $e) {
            $log->update(['status' => 'failed', 'error' => mb_substr($e->getMessage(), 0, 2000)]);
            throw $e;
        }
    }

    public static function notifyNewLead(Lead $lead): void
    {
        if (! self::configured()) {
            return;
        }

        $m = Setting::get('mail', []);
        $to = array_filter(array_map('trim', explode(',', (string) ($m['notify_to'] ?? ''))));

        // Each email is tried on its own; failures are already recorded in Email Logs.
        if (! empty($m['notify_leads']) && $to) {
            try {
                self::deliver($to, self::render('lead_alert', $lead), $lead->email ?: null, 'lead_alert', $lead);
            } catch (\Throwable) {
            }
        }

        if (! empty(self::template('auto_reply')['enabled']) && $lead->email) {
            try {
                self::deliver($lead->email, self::render('auto_reply', $lead), $m['from_address'] ?? null, 'auto_reply', $lead);
            } catch (\Throwable) {
            }
        }
    }

    /** Clean template input from the admin form. */
    public static function sanitizeTemplate(string $key, array $input): array
    {
        return Widgets::sanitize(self::templateFields($key), $input);
    }

    public static function sanitizeDesign(array $input): array
    {
        return Widgets::sanitize(self::designFields(), $input);
    }
}
