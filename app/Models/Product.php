<?php

namespace App\Models;

use App\Models\Concerns\ClearsCatalogCache;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['category_id', 'brand_id', 'name', 'slug', 'sku', 'price', 'old_price', 'stock', 'is_preorder', 'warranty', 'description', 'compat', 'rating', 'reviews_count', 'sold_count', 'is_active', 'is_demo', 'meta_title', 'meta_description', 'source', 'source_id', 'published_at'])]
class Product extends Model
{
    use ClearsCatalogCache, SoftDeletes;

    public const PLACEHOLDER = '/assets/frontend/images/icons/favicon.svg';

    protected $attributes = ['is_active' => true, 'is_preorder' => false, 'is_demo' => false, 'stock' => 0, 'rating' => 0, 'reviews_count' => 0, 'sold_count' => 0];

    protected function casts(): array
    {
        return [
            'compat' => 'array',
            'rating' => 'float',
            'is_active' => 'boolean',
            'is_preorder' => 'boolean',
            'is_demo' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function values(): HasMany
    {
        return $this->hasMany(ProductAttributeValue::class)->orderBy('sort_order')->orderBy('id');
    }

    /** Visible on the website: the product, its subcategory, that category's parent and its brand are all active. */
    public function scopePublished(Builder $query): void
    {
        $query->where('products.is_active', true)
            ->whereHas('brand', fn (Builder $q) => $q->where('is_active', true))
            ->whereHas('category', fn (Builder $q) => $q->where('is_active', true)
                ->whereHas('parent', fn (Builder $p) => $p->where('is_active', true)));
    }

    /** @return array<string, string> */
    public function specs(): array
    {
        return $this->values->mapWithKeys(fn (ProductAttributeValue $v) => [$v->attribute->name => $v->value])->all();
    }

    /** Replace all specifications, keeping the given order. */
    public function syncSpecs(array $specs): void
    {
        $this->values()->delete();
        $sort = 0;

        foreach ($specs as $name => $value) {
            $this->values()->create([
                'attribute_id' => Attribute::firstOrCreate(['name' => $name])->id,
                'value' => $value,
                'sort_order' => $sort++,
            ]);
        }
    }

    public function mainImage(): string
    {
        return $this->images->first()?->path ?? self::PLACEHOLDER;
    }

    public function availability(): int
    {
        return $this->is_preorder ? -1 : $this->stock;
    }
}
