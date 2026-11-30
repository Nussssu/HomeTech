<?php

namespace App\Support;

use App\Models\AuditLog;
use App\Models\EmailLog;
use App\Models\Lead;
use App\Models\Media;
use App\Models\Neighbourhood;
use App\Models\Page;
use App\Models\Residence;
use App\Models\Section;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Request;

/**
 * Records the audit trail (Admin → Audit Logs): every change to leads, content,
 * users and settings, every email sent, and every sign-in.
 */
class Audit
{
    /** Model => [module name, category, attribute used as its title]. */
    private const MODELS = [
        Lead::class => ['Lead', 'leads', 'name'],
        Page::class => ['Page', 'content', 'title'],
        Section::class => ['Page Section', 'content', 'label'],
        Residence::class => ['Residence', 'content', 'name'],
        Neighbourhood::class => ['Neighbourhood', 'content', 'name'],
        Media::class => ['Media File', 'content', 'name'],
        Setting::class => ['Settings', 'content', 'key'],
        User::class => ['User Account', 'users', 'name'],
    ];

    /** Attributes never shown in the log. */
    private const HIDDEN = ['password', 'remember_token', 'updated_at', 'created_at', 'last_login_at', 'user_agent', 'updated_by', 'replies'];

    private static bool $paused = false;

    public static function boot(): void
    {
        foreach (self::MODELS as $class => [$module, $category, $titleKey]) {
            $class::created(fn (Model $m) => self::model('created', $m, $module, $category, $titleKey));
            $class::updated(fn (Model $m) => self::model('updated', $m, $module, $category, $titleKey));
            $class::deleted(fn (Model $m) => self::model('deleted', $m, $module, $category, $titleKey));
        }

        // Emails: one entry when the send finishes (sent or failed).
        EmailLog::updated(function (EmailLog $log) {
            if (! $log->wasChanged('status') || ! in_array($log->status, ['sent', 'failed'], true)) {
                return;
            }
            self::record($log->status, 'Email', 'mail', ($log->status === 'sent' ? 'Email sent: ' : 'Email failed: ') . $log->subject, [
                'to' => $log->to,
                'email' => EmailLog::TEMPLATES[$log->template] ?? $log->template,
            ] + ($log->error ? ['error' => $log->error] : []), $log);
        });

        Event::listen(Login::class, fn (Login $e) => self::record('signed_in', 'User Account', 'users', 'Signed in: ' . $e->user->name, [], $e->user, $e->user));
        Event::listen(Logout::class, fn (Logout $e) => $e->user ? self::record('signed_out', 'User Account', 'users', 'Signed out: ' . $e->user->name, [], $e->user, $e->user) : null);
        Event::listen(Failed::class, fn (Failed $e) => self::record('failed_sign_in', 'User Account', 'users', 'Failed sign-in: ' . ($e->credentials['email'] ?? 'unknown'), ['email' => $e->credentials['email'] ?? ''], null, null, 'Unknown visitor'));
    }

    /** Run something without logging it (e.g. reorder sorts, seeding). */
    public static function quietly(callable $fn): mixed
    {
        self::$paused = true;
        try {
            return $fn();
        } finally {
            self::$paused = false;
        }
    }

    private static function model(string $action, Model $m, string $module, string $category, string $titleKey): void
    {
        // Artisan commands (seeders, tinker) are not part of the audit trail.
        if (self::$paused || app()->runningInConsole()) {
            return;
        }

        $details = [];
        if ($action === 'updated') {
            foreach ($m->getChanges() as $k => $v) {
                if (in_array($k, self::HIDDEN, true)) {
                    continue;
                }
                $details[$k] = ['from' => self::plain($m->getOriginal($k)), 'to' => self::plain($v)];
            }
            if (! $details) {
                return; // only hidden fields changed (e.g. last sign-in time)
            }
            if (array_keys($details) === ['sort']) {
                $action = 'reordered';
                $details = [];
            }
        } else {
            foreach (array_slice(array_diff_key($m->getAttributes(), array_flip(array_merge(self::HIDDEN, ['id', 'data', 'value']))), 0, 6, true) as $k => $v) {
                if ($v !== null && $v !== '') {
                    $details[$k] = self::plain($v);
                }
            }
        }

        $title = (string) ($m->{$titleKey} ?? '') ?: ($m instanceof Section ? $m->type : '#' . $m->getKey());
        if ($m instanceof Section && $m->page) {
            $title .= ' (' . $m->page->title . ')';
        }
        if ($m instanceof Setting) {
            $module = in_array($m->key, ['mail', 'mail_templates', 'mail_design'], true) ? 'Email Settings' : 'Site Settings';
            $category = str_starts_with($m->key, 'mail') ? 'mail' : 'content';
            $details = $action === 'updated' ? ['changed' => self::settingChanges($m)] : [];
        }

        // A lead created from the public form has no signed-in user.
        $who = Auth::user();
        $name = $who?->name ?? ($m instanceof Lead ? 'Website visitor' : 'System');

        $label = ['created' => 'Created', 'updated' => 'Updated', 'deleted' => 'Deleted', 'reordered' => 'Reordered'][$action];
        if ($m instanceof Lead && $action === 'created' && ! $who) {
            $label = 'New enquiry';
            $action = 'received';
        }

        self::record($action, $module, $category, $label . ': ' . $title, $details, $m, $who, $name);
    }

    public static function record(string $action, string $module, string $category, string $description, array $details = [], ?Model $subject = null, ?User $user = null, ?string $userName = null): void
    {
        if (self::$paused) {
            return;
        }
        try {
            $user ??= Auth::user();
            AuditLog::create([
                'user_id' => $user?->id,
                'user_name' => $userName ?? $user?->name ?? 'System',
                'action' => $action,
                'module' => $module,
                'category' => $category,
                'subject_type' => $subject ? class_basename($subject) : null,
                'subject_id' => $subject?->getKey(),
                'description' => mb_strimwidth($description, 0, 250, '…'),
                'details' => $details ?: null,
                'ip' => app()->runningInConsole() ? null : Request::ip(),
                'user_agent' => app()->runningInConsole() ? null : mb_substr((string) Request::userAgent(), 0, 250),
                'created_at' => now(),
            ]);
        } catch (\Throwable) {
            // Logging must never break the action itself.
        }
    }

    private static function plain(mixed $v): mixed
    {
        if ($v instanceof \DateTimeInterface) {
            return $v->format('Y-m-d H:i');
        }
        if (is_string($v) && strlen($v) > 2 && ($v[0] === '{' || $v[0] === '[')) {
            return '(structured content)';
        }

        return is_array($v) ? '(structured content)' : $v;
    }

    private static function settingChanges(Setting $s): string
    {
        $old = $s->getOriginal('value');
        $old = is_string($old) ? (json_decode($old, true) ?: []) : (array) $old;
        $new = (array) $s->value;
        $keys = [];
        foreach ($new as $k => $v) {
            if (($old[$k] ?? null) != $v) {
                $keys[] = $k;
            }
        }

        return $keys ? implode(', ', array_slice($keys, 0, 8)) . (count($keys) > 8 ? '…' : '') : '—';
    }
}
