<?php

namespace App\Services;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;

/**
 * The catalog the storefront scripts read, built from the database.
 */
class CatalogFeed
{
    private const KEY = 'catalog.feed';

    public static function forget(): void
    {
        Cache::forget(self::KEY);
    }

    /** The feed as JSON. A string is cached because the cache does not restore objects. */
    public function json(): string
    {
        return Cache::remember(self::KEY, now()->addHour(), fn () => json_encode($this->build(), JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE));
    }

    private function build(): array
    {
        $products = Product::published()
            ->with(['brand', 'category.parent', 'images', 'values.attribute'])
            ->orderBy('id')
            ->get();

        $used = $products->pluck('category.parent_id')->unique();

        return [
            // Departments without a visible product are left out of menus.
            'categories' => Category::active()->topLevel()->whereIn('id', $used)
                ->with(['children' => fn ($q) => $q->where('is_active', true)])->get()
                ->map(fn (Category $c) => [
                    'slug' => $c->slug,
                    'name' => $this->clean($c->name),
                    'art' => $c->icon ?: 'cpu',
                    'subs' => $c->children->map(fn (Category $s) => ['slug' => $s->slug, 'name' => $this->clean($s->name)])->values()->all(),
                ])->values()->all(),
            'brands' => Brand::active()->orderBy('name')->get()
                ->map(fn (Brand $b) => array_filter(['name' => $this->clean($b->name), 'slug' => $b->slug, 'logo' => $b->logo]))->values()->all(),
            'products' => $products->map(fn (Product $p) => $this->product($p))->all(),
            // Preview coupons only. Real coupons arrive with checkout in Phase 7.
            'coupons' => (object) config('storefront.demo_coupons', []),
        ];
    }

    private function product(Product $p): array
    {
        $specs = [];
        foreach ($p->specs() as $name => $value) {
            $specs[$this->clean($name)] = $this->clean($value);
        }

        return [
            'id' => $p->id,
            'slug' => $p->slug,
            'sku' => $this->clean($p->sku ?? ''),
            'name' => $this->clean($p->name),
            'brand' => $this->clean($p->brand->name),
            'cat' => $p->category->parent->slug,
            'sub' => $p->category->slug,
            'price' => $p->price,
            'oldPrice' => $p->old_price ?? 0,
            'stock' => $p->availability(),
            'rating' => $p->rating,
            'reviews' => $p->reviews_count,
            'sold' => $p->sold_count,
            'added' => ($p->published_at ?? $p->created_at)->timestamp,
            'isNew' => (bool) $p->published_at?->gt(now()->subDays(15)),
            'demo' => $p->is_demo,
            'warranty' => $this->clean($p->warranty ?? ''),
            'description' => $this->clean($p->description ?? ''),
            'images' => $p->images->pluck('path')->all() ?: [Product::PLACEHOLDER],
            'specs' => (object) $specs,
            'compat' => $p->compat,
        ];
    }

    /**
     * Scripts build HTML from these strings, so characters that could open a tag or close an
     * attribute are swapped for look-alikes. The database keeps the original text.
     */
    private function clean(string $text): string
    {
        return strtr($text, ['<' => '‹', '>' => '›', '"' => '″', '`' => "'"]);
    }
}
