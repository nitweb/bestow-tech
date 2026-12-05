<?php

namespace App\Services;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

/**
 * Imports a catalog in the normalised JSON shape (see database/data/catalog.json).
 * A supplier export is converted to this shape first. Records are matched by source and id,
 * then by SKU, so running an import twice never creates duplicates.
 */
class CatalogImporter
{
    private array $categories = [];

    private array $brands = [];

    /** @return array{created:int, updated:int, skipped:int, errors:array<int,string>} */
    public function import(array $catalog, string $source, bool $update = false, bool $demo = false, ?string $imageDir = null): array
    {
        $report = ['created' => 0, 'updated' => 0, 'skipped' => 0, 'errors' => []];

        $this->categories = $this->importCategories($catalog['categories'] ?? [], $source);
        $this->brands = [];

        foreach ($catalog['brands'] ?? [] as $brand) {
            $this->brand($brand['name'], $source, $brand['logo'] ?? null, $imageDir);
        }

        foreach (array_chunk($catalog['products'] ?? [], 100) as $batch) {
            foreach ($batch as $index => $row) {
                try {
                    $report[DB::transaction(fn () => $this->product($row, $source, $update, $demo, $imageDir))]++;
                } catch (Throwable $e) {
                    $label = $row['sku'] ?? $row['name'] ?? "row {$index}";
                    $report['errors'][] = "{$label}: {$e->getMessage()}";
                    Log::warning('Catalog import failed for a record', ['source' => $source, 'record' => $label, 'error' => $e->getMessage()]);
                }
            }
        }

        CatalogFeed::forget();

        return $report;
    }

    /** Problems that would stop each product row from importing. */
    public function validate(array $catalog): array
    {
        $paths = [];
        foreach ($catalog['categories'] ?? [] as $c) {
            foreach ($c['subs'] ?? [] as $s) {
                $paths["{$c['slug']}/{$s['slug']}"] = true;
            }
        }

        $errors = [];
        $seen = [];

        foreach ($catalog['products'] ?? [] as $i => $p) {
            $label = $p['sku'] ?? $p['name'] ?? "row {$i}";

            foreach (['id', 'name', 'brand', 'cat', 'sub', 'price'] as $key) {
                if (blank($p[$key] ?? null)) {
                    $errors[] = "{$label}: missing {$key}";
                }
            }

            if (! isset($paths[($p['cat'] ?? '').'/'.($p['sub'] ?? '')])) {
                $errors[] = "{$label}: unknown category path";
            }

            if (filled($p['sku'] ?? null) && isset($seen[$p['sku']])) {
                $errors[] = "{$label}: duplicate SKU in file";
            }

            $seen[$p['sku'] ?? "row{$i}"] = true;
        }

        return $errors;
    }

    private function importCategories(array $categories, string $source): array
    {
        $map = [];

        foreach (array_values($categories) as $i => $data) {
            $parent = Category::firstOrCreate(
                ['parent_id' => null, 'slug' => Str::slug($data['slug'])],
                ['name' => $data['name'], 'icon' => $data['art'] ?? null, 'sort_order' => $i, 'source' => $source, 'source_id' => $data['slug']],
            );

            foreach (array_values($data['subs'] ?? []) as $j => $sub) {
                $map["{$data['slug']}/{$sub['slug']}"] = Category::firstOrCreate(
                    ['parent_id' => $parent->id, 'slug' => Str::slug($sub['slug'])],
                    ['name' => $sub['name'], 'sort_order' => $j, 'source' => $source, 'source_id' => "{$data['slug']}/{$sub['slug']}"],
                )->id;
            }
        }

        return $map;
    }

    private function brand(string $name, string $source, ?string $logo = null, ?string $imageDir = null): int
    {
        $slug = Str::slug($name);

        return $this->brands[$slug] ??= Brand::firstOrCreate(
            ['slug' => $slug],
            ['name' => $name, 'logo' => $logo ? $this->image($logo, 'brands', $imageDir) : null, 'source' => $source, 'source_id' => $slug],
        )->id;
    }

    private function product(array $row, string $source, bool $update, bool $demo, ?string $imageDir): string
    {
        $sku = filled($row['sku'] ?? null) ? (string) $row['sku'] : null;

        $product = Product::withTrashed()->where('source', $source)->where('source_id', (string) $row['id'])->first()
            ?? ($sku ? Product::withTrashed()->where('sku', $sku)->first() : null);

        if ($product && (! $update || $product->trashed())) {
            return 'skipped';
        }

        $category = $this->categories["{$row['cat']}/{$row['sub']}"] ?? throw new \RuntimeException('Unknown category path');
        $price = (int) $row['price'];

        if ($price <= 0) {
            throw new \RuntimeException('Price is missing');
        }

        $data = [
            'category_id' => $category,
            'brand_id' => $this->brand($row['brand'], $source),
            'name' => $row['name'],
            'sku' => $sku,
            'price' => $price,
            'old_price' => ($row['oldPrice'] ?? 0) > $price ? (int) $row['oldPrice'] : null,
            'stock' => max(0, (int) ($row['stock'] ?? 0)),
            'is_preorder' => ($row['stock'] ?? 0) < 0,
            'warranty' => $row['warranty'] ?? null,
            'description' => $row['description'] ?? null,
            'compat' => $row['compat'] ?? null,
            'source' => $source,
            'source_id' => (string) $row['id'],
            'is_demo' => $demo,
        ];

        $existed = (bool) $product;

        if (! $existed) {
            $product = new Product;
            $data['slug'] = $this->uniqueSlug($row['slug'] ?? $row['name']);
            $data['published_at'] = $demo ? now()->subDays(max(0, 100 - (int) ($row['added'] ?? 0))) : now();

            // Sample popularity figures exist only on demo records.
            if ($demo) {
                $data += ['rating' => $row['rating'] ?? 0, 'reviews_count' => $row['reviews'] ?? 0, 'sold_count' => $row['sold'] ?? 0];
            }
        }

        $product->fill($data)->save();
        $product->syncSpecs($row['specs'] ?? []);

        $images = array_values(array_filter(array_map(fn ($path) => $this->image($path, 'products', $imageDir), $row['images'] ?? [])));

        if ($images) {
            $product->images()->delete();
            foreach ($images as $i => $path) {
                $product->images()->create(['path' => $path, 'sort_order' => $i]);
            }
        }

        return $existed ? 'updated' : 'created';
    }

    private function uniqueSlug(string $text): string
    {
        $base = Str::slug($text) ?: 'product';
        $slug = $base;

        for ($i = 2; Product::withTrashed()->where('slug', $slug)->exists(); $i++) {
            $slug = "{$base}-{$i}";
        }

        return $slug;
    }

    /**
     * Bundled assets are referenced as they are. Other files are copied from the image folder
     * into public storage under a content hash, so identical images are stored once.
     * Remote URLs are never downloaded.
     */
    private function image(string $path, string $folder, ?string $imageDir): ?string
    {
        if (preg_match('#^/assets/frontend/[A-Za-z0-9_./-]+$#', $path)) {
            return $path;
        }

        $root = $imageDir ? realpath($imageDir) : false;
        $file = $root ? realpath($root.DIRECTORY_SEPARATOR.ltrim($path, '/\\')) : false;

        if (! $file || ! str_starts_with($file, $root.DIRECTORY_SEPARATOR)) {
            Log::warning('Catalog import: image not found', ['image' => $path]);

            return null;
        }

        $extension = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][mime_content_type($file)] ?? null;

        if (! $extension) {
            Log::warning('Catalog import: unsupported image type', ['image' => $path]);

            return null;
        }

        $target = "{$folder}/".sha1_file($file).".{$extension}";

        if (! Storage::disk('public')->exists($target)) {
            Storage::disk('public')->put($target, file_get_contents($file));
        }

        return "/storage/{$target}";
    }
}
