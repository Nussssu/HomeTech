<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Residence extends Model
{
    protected $guarded = [];

    public const STATUSES = ['Upcoming' => 'Upcoming', 'Ongoing' => 'Ongoing', 'Completed' => 'Completed'];

    public const ORDERS = ['doric' => 'Doric · Strength', 'ionic' => 'Ionic · Grace', 'corinthian' => 'Corinthian · Grandeur'];

    protected function casts(): array
    {
        return [
            'facts' => 'array', 'units' => 'array', 'features' => 'array',
            'gallery' => 'array', 'nearby' => 'array', 'is_published' => 'boolean', 'is_featured' => 'boolean',
        ];
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('is_published', true);
    }

    /** Same array shape the views have always used (name, area, location, status, facts …). */
    public function toView(): array
    {
        $facts = [];
        foreach ($this->facts ?? [] as $f) {
            if (is_array($f) && ($f['label'] ?? '') !== '') {
                $facts[$f['label']] = $f['value'] ?? '';
            }
        }

        return [
            'name' => $this->name,
            'area' => $this->area,
            'location' => $this->location,
            'status' => $this->status,
            'order' => $this->order,
            'image' => $this->image,
            'hero_image' => $this->hero_image ?: $this->image, // detail page hero; the card image if none chosen
            'tagline' => $this->tagline,
            'summary' => $this->summary,
            'facts' => $facts,
            'units' => array_values($this->units ?? []),
            'features' => array_values(array_map(fn ($f) => is_array($f) ? ($f['text'] ?? '') : $f, $this->features ?? [])),
            'gallery' => array_values(array_map(fn ($g) => is_array($g) ? ($g['image'] ?? '') : $g, $this->gallery ?? [])),
            'nearby' => array_values(array_map(fn ($n) => is_array($n) && isset($n['place']) ? [$n['place'], $n['time'] ?? ''] : $n, $this->nearby ?? [])),
        ];
    }

    /** Published residences switched on for the home page slider, keyed by slug. */
    public static function featuredForViews(): array
    {
        return static::published()->where('is_featured', true)->orderBy('sort')->orderBy('id')->get()
            ->mapWithKeys(fn (self $r) => [$r->slug => $r->toView()])->all();
    }

    /** All published residences keyed by slug, in display order. */
    public static function forViews(): array
    {
        return static::published()->orderBy('sort')->orderBy('id')->get()
            ->mapWithKeys(fn (self $r) => [$r->slug => $r->toView()])->all();
    }
}
