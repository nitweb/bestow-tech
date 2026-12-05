<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Editable site settings. A value saved in the admin panel wins over the default in config/site.php;
 * a saved empty value means "show nothing".
 */
class Site
{
    private const CACHE = 'site.settings';

    public static function defaults(): array
    {
        $defaults = ['logo' => config('site.logo')];

        foreach (config('site.groups') as $fields) {
            foreach ($fields as $key => [, , $default]) {
                $defaults[$key] = $default;
            }
        }

        return $defaults;
    }

    public static function all(): array
    {
        $saved = Cache::rememberForever(self::CACHE, fn () => DB::table('settings')->pluck('value', 'key')->all());

        return array_map(fn ($value) => (string) $value, array_merge(self::defaults(), $saved));
    }

    public static function get(string $key): string
    {
        return self::all()[$key] ?? '';
    }

    public static function save(array $values): void
    {
        foreach ($values as $key => $value) {
            DB::table('settings')->updateOrInsert(['key' => $key], ['value' => (string) $value, 'updated_at' => now()]);
        }

        Cache::forget(self::CACHE);
    }
}
