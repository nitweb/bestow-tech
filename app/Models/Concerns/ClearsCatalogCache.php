<?php

namespace App\Models\Concerns;

use App\Services\CatalogFeed;

/** The public catalog feed is cached; any catalog change throws the cache away. */
trait ClearsCatalogCache
{
    protected static function bootClearsCatalogCache(): void
    {
        static::saved(fn () => CatalogFeed::forget());
        static::deleted(fn () => CatalogFeed::forget());
    }
}
