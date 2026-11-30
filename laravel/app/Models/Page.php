<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Page extends Model
{
    protected $guarded = [];

    public const TEMPLATES = ['page' => 'Inner page', 'home' => 'Home page', 'residence' => 'Residence detail'];

    protected function casts(): array
    {
        return ['is_system' => 'boolean', 'is_published' => 'boolean'];
    }

    public function sections(): HasMany
    {
        return $this->hasMany(Section::class)->orderBy('sort')->orderBy('id');
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /** Public URL of the page (the residence template previews its first residence). */
    public function url(): string
    {
        if ($this->template === 'residence') {
            $first = Residence::published()->orderBy('sort')->value('slug');

            return $first ? route('residences.show', $first) : route('residences');
        }

        return url('/' . ltrim((string) $this->slug, '/'));
    }

    public function path(): string
    {
        return $this->template === 'residence' ? '/residences/{residence}' : '/' . ltrim((string) $this->slug, '/');
    }
}
