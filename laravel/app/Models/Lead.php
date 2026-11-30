<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $guarded = [];

    public const STATUSES = ['new' => 'New', 'in_progress' => 'In progress', 'replied' => 'Replied', 'archived' => 'Archived'];

    public const TYPES = ['buyer' => 'Home buyer', 'landowner' => 'Landowner', 'general' => 'General'];

    protected function casts(): array
    {
        return ['replies' => 'array'];
    }

    /** What the person is interested in: a residence, or their land. */
    public function interest(): string
    {
        if ($this->type === 'landowner') {
            $bits = array_filter([
                $this->land_location,
                $this->land_size ? $this->land_size . ' katha' : null,
                $this->road_width ? $this->road_width . ' ft road' : null,
            ]);

            return $bits ? implode(' · ', $bits) : '—';
        }

        return $this->residence ?: '—';
    }

    public function fullPhone(): string
    {
        return trim(($this->cc ? $this->cc . ' ' : '') . $this->phone);
    }
}
