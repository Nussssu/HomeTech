<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    public const UPDATED_AT = null;

    protected $guarded = [];

    public const CATEGORIES = ['leads' => 'Leads & inquiries', 'mail' => 'System & mail', 'users' => 'Users', 'content' => 'Content'];

    protected function casts(): array
    {
        return ['details' => 'array', 'created_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function initials(): string
    {
        $words = preg_split('/\s+/', trim((string) $this->user_name)) ?: [];

        return strtoupper(mb_substr($words[0] ?? '?', 0, 1) . mb_substr($words[1] ?? '', 0, 1)) ?: '?';
    }

    /** One-line summary of the details, e.g. "name: Ayesha · status: New → Replied". */
    public function detailLine(): string
    {
        $parts = [];
        foreach ((array) $this->details as $k => $v) {
            if (is_array($v) && array_key_exists('from', $v)) {
                $parts[] = $k . ': ' . self::short($v['from']) . ' → ' . self::short($v['to']);
            } else {
                $parts[] = $k . ': ' . self::short($v);
            }
        }

        return $parts ? implode(' · ', $parts) : 'No further details recorded.';
    }

    public static function short(mixed $v): string
    {
        if (is_bool($v)) {
            return $v ? 'on' : 'off';
        }
        if (is_array($v)) {
            return count($v) . ' items';
        }
        $s = trim(strip_tags((string) $v));

        return $s === '' ? '—' : mb_strimwidth($s, 0, 60, '…');
    }
}
