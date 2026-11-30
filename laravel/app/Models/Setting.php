<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

class Setting extends Model
{
    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = [];

    protected function casts(): array
    {
        return ['value' => 'array'];
    }

    private static ?array $memo = null;

    /** All settings as one nested array: ['contact' => [...], 'header' => [...], …]. */
    public static function allValues(): array
    {
        if (self::$memo !== null) {
            return self::$memo;
        }

        try {
            return self::$memo = static::query()->get()->mapWithKeys(fn ($s) => [$s->key => $s->value])->all();
        } catch (\Throwable) {
            return self::$memo = [];
        }
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $v = Arr::get(self::allValues(), $key);

        return $v === null || $v === '' ? $default : $v;
    }

    public static function put(string $group, array $value): void
    {
        static::updateOrCreate(['key' => $group], ['value' => $value]);
        self::$memo = null;
    }
}
