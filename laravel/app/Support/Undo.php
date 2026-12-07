<?php

namespace App\Support;

use App\Cms\Widgets;
use App\Models\Neighbourhood;
use App\Models\Page;
use App\Models\Residence;
use App\Models\Section;
use App\Models\Setting;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Undo for the admin panel (Ctrl+Z): every saved change to site content keeps
 * the previous version, and undo() puts the latest one back. One save = one
 * step ("Save all changes" sends one batch id for all its forms).
 */
class Undo
{
    /** Model => label for its kind of content. */
    private const MODELS = [
        Page::class => 'Page',
        Section::class => 'Section',
        Residence::class => 'Residence',
        Neighbourhood::class => 'Neighbourhood',
        Setting::class => 'Settings',
    ];

    /** Steps kept per person. */
    private const KEEP = 300;

    private static bool $paused = false;

    private static ?string $batch = null;

    public static function boot(): void
    {
        foreach (array_keys(self::MODELS) as $class) {
            $class::created(fn (Model $m) => self::record('created', $m));
            $class::updating(function (Model $m) {
                $keys = array_diff(array_keys($m->getDirty()), [$m->getUpdatedAtColumn()]);
                if ($keys) {
                    self::record('updated', $m, array_intersect_key($m->getRawOriginal(), array_flip($keys)));
                }
            });
            $class::deleting(fn (Model $m) => self::deleting($m));
        }
    }

    /** Label of the change Ctrl+Z would take back now, or null. */
    public static function latestLabel(): ?string
    {
        $id = Auth::id();
        if (! $id) {
            return null;
        }
        try {
            $last = DB::table('undo_steps')->where('user_id', $id)->orderByDesc('id')->first();
            if (! $last) {
                return null;
            }
            // The main item is recorded last (e.g. a deleted residence after the links it clears).
            $n = DB::table('undo_steps')->where('user_id', $id)->where('batch', $last->batch)->count();

            return $last->label . ($n > 1 ? ' (+' . ($n - 1) . ' more)' : '');
        } catch (\Throwable) {
            return null;
        }
    }

    /** Take back the latest saved change of the signed-in person. Returns what was undone, or null. */
    public static function undo(): ?string
    {
        $id = Auth::id();
        $last = DB::table('undo_steps')->where('user_id', $id)->orderByDesc('id')->first();
        if (! $last) {
            return null;
        }
        $label = self::latestLabel();
        $steps = DB::table('undo_steps')->where('user_id', $id)->where('batch', $last->batch)->orderByDesc('id')->get();

        self::$paused = true;
        try {
            DB::transaction(function () use ($steps) {
                foreach ($steps as $s) {
                    self::revert($s);
                }
                DB::table('undo_steps')->whereIn('id', $steps->pluck('id'))->delete();
            });
        } finally {
            self::$paused = false;
        }

        return $label;
    }

    private static function revert(object $s): void
    {
        /** @var class-string<Model> $class */
        $class = $s->model;
        if (! isset(self::MODELS[$class])) {
            return;
        }
        $before = $s->before !== null ? json_decode($s->before, true) : [];

        if ($s->action === 'created') {
            $class::find($s->model_key)?->delete();
        } elseif ($s->action === 'updated') {
            $m = $class::find($s->model_key);
            if ($m) {
                $m->setRawAttributes(array_replace($m->getAttributes(), $before));
                $m->save();
            }
        } elseif ($s->action === 'deleted' && ! $class::find($s->model_key)) {
            $m = new $class;
            $m->setRawAttributes($before);
            $m->save();
        }
    }

    private static function deleting(Model $m): void
    {
        // Children the database removes or unlinks on its own come back too.
        if ($m instanceof Page) {
            foreach ($m->sections()->get() as $sec) {
                self::record('deleted', $sec, $sec->getRawOriginal());
            }
        }
        if ($m instanceof Residence) {
            foreach (Neighbourhood::where('residence_id', $m->getKey())->get() as $n) {
                self::record('updated', $n, ['residence_id' => $n->residence_id]);
            }
        }
        self::record('deleted', $m, $m->getRawOriginal());
    }

    private static function record(string $action, Model $m, ?array $before = null): void
    {
        if (self::$paused || app()->runningInConsole() || ! Auth::check() || ! request()->is('admin/*')) {
            return;
        }
        try {
            DB::table('undo_steps')->insert([
                'user_id' => Auth::id(),
                'batch' => self::batch(),
                'model' => $m::class,
                'model_key' => (string) $m->getKey(),
                'action' => $action,
                'before' => $before === null ? null : json_encode($before, JSON_UNESCAPED_UNICODE),
                'label' => Str::limit(ucfirst($action) . ' ' . strtolower(self::MODELS[$m::class]) . ': ' . self::title($m), 180),
                'created_at' => now(),
            ]);
            $cut = DB::table('undo_steps')->where('user_id', Auth::id())->orderByDesc('id')->skip(self::KEEP)->value('id');
            if ($cut) {
                DB::table('undo_steps')->where('user_id', Auth::id())->where('id', '<=', $cut)->delete();
            }
        } catch (\Throwable) {
            // Never block a save because undo history could not be written.
        }
    }

    /** One id per save: the "Save all changes" button sends its own so all its forms undo together. */
    private static function batch(): string
    {
        $h = (string) request()->header('X-Undo-Batch', '');

        return preg_match('/^[A-Za-z0-9-]{8,40}$/', $h) ? $h : (self::$batch ??= (string) Str::uuid());
    }

    private static function title(Model $m): string
    {
        return match (true) {
            $m instanceof Section => ($m->label ?: (Widgets::get($m->type)['label'] ?? $m->type)) . ' (' . (Page::find($m->page_id)?->title ?? 'page') . ')',
            $m instanceof Page => (string) $m->title,
            $m instanceof Setting => ucfirst(str_replace(['_', '-'], ' ', (string) $m->key)),
            default => (string) ($m->name ?? $m->getKey()),
        };
    }
}
