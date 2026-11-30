<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Neighbourhood extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function residence(): BelongsTo
    {
        return $this->belongsTo(Residence::class);
    }

    /** Same array shape as the old config('hometech.addresses'). */
    public static function forViews(): array
    {
        return static::with('residence')->where('is_published', true)->orderBy('sort')->orderBy('id')->get()
            ->map(fn (self $n) => [
                'name' => $n->name,
                'info' => $n->info,
                'img' => $n->image,
                'slug' => $n->residence && $n->residence->is_published ? $n->residence->slug : null,
            ])->all();
    }
}
