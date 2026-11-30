<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $table = 'media';

    protected $guarded = [];

    public const CATEGORIES = ['residences' => 'Residences', 'interiors' => 'Interiors', 'architecture' => 'Architecture', 'branding' => 'Branding', 'other' => 'Other'];

    public function url(): string
    {
        return asset($this->path);
    }

    public function isImage(): bool
    {
        return str_starts_with((string) $this->mime, 'image/');
    }

    public function kind(): string
    {
        $m = (string) $this->mime;

        return match (true) {
            $m === 'image/gif' => 'GIF',
            str_starts_with($m, 'image/') => 'Image',
            str_starts_with($m, 'video/') => 'Video',
            default => 'Document',
        };
    }

    public function humanSize(): string
    {
        return self::bytes((int) $this->size);
    }

    public static function bytes(int|float $b): string
    {
        foreach (['B', 'KB', 'MB', 'GB'] as $u) {
            if ($b < 1024 || $u === 'GB') {
                return ($u === 'B' ? (int) $b : number_format($b, 1)) . ' ' . $u;
            }
            $b /= 1024;
        }

        return $b . ' B';
    }

    public function toPicker(): array
    {
        return [
            'id' => $this->id,
            'path' => $this->path,
            'url' => $this->url(),
            'name' => $this->name,
            'alt' => $this->alt,
            'mime' => $this->mime,
            'kind' => $this->kind(),
            'size' => $this->humanSize(),
            'dims' => $this->width ? $this->width . ' × ' . $this->height : null,
            'category' => $this->category,
        ];
    }
}
