<?php

namespace App\Services;

use Illuminate\Support\Str;

/**
 * Read-only access to the demo catalog JSON used by the converted frontend.
 * Replaced by Eloquent models in Phase 4, when the database becomes the source of truth.
 */
class DemoCatalog
{
    private ?array $data = null;

    private function data(): array
    {
        return $this->data ??= json_decode(
            file_get_contents(public_path('assets/frontend/data/catalog.json')),
            true,
            flags: JSON_THROW_ON_ERROR,
        );
    }

    public function product(string $key): ?array
    {
        return collect($this->data()['products'])
            ->first(fn (array $p) => $p['slug'] === $key || (string) $p['id'] === $key);
    }

    public function category(string $slug): ?array
    {
        return collect($this->data()['categories'])->firstWhere('slug', $slug);
    }

    public function brand(string $slug): ?array
    {
        return collect($this->data()['brands'])
            ->first(fn (array $b) => Str::slug($b['name']) === $slug || $b['slug'] === $slug);
    }
}
