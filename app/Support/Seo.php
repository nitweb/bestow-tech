<?php

namespace App\Support;

use App\Models\Category;
use App\Models\Product;

/** Structured data (schema.org) for search engines. Ratings are left out until reviews are real. */
class Seo
{
    /** Safe to print inside a script tag: angle brackets are escaped. */
    public static function json(array $graph): string
    {
        return json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    }

    /** The shop and its search box, shown on the home page. */
    public static function shop(): array
    {
        $site = Site::all();

        return [
            array_filter([
                '@type' => 'ComputerStore',
                'name' => 'Bestow Tech BD',
                'url' => url('/'),
                'logo' => url($site['logo'] ?: Product::PLACEHOLDER),
                'image' => url($site['logo'] ?: Product::PLACEHOLDER),
                'telephone' => $site['phone_primary'],
                'email' => $site['email'],
                'address' => $site['branch1_address'] === '' ? null : ['@type' => 'PostalAddress', 'streetAddress' => $site['branch1_address'], 'addressLocality' => 'Dhaka', 'addressCountry' => 'BD'],
                'sameAs' => array_values(array_filter([$site['facebook_url'], $site['youtube_url'], $site['instagram_url']])),
            ]),
            [
                '@type' => 'WebSite',
                'name' => 'Bestow Tech BD',
                'url' => url('/'),
                'potentialAction' => [
                    '@type' => 'SearchAction',
                    'target' => url('/search').'?q={search_term_string}',
                    'query-input' => 'required name=search_term_string',
                ],
            ],
        ];
    }

    public static function product(Product $product, string $description): array
    {
        $url = route('frontend.product', $product->slug);
        $category = $product->category;
        $images = $product->images->pluck('path')->all() ?: [Product::PLACEHOLDER];

        return [
            array_filter([
                '@type' => 'Product',
                'name' => $product->name,
                'description' => $description,
                'sku' => $product->sku,
                'image' => array_map(fn ($path) => url($path), $images),
                'brand' => ['@type' => 'Brand', 'name' => $product->brand->name],
                'offers' => [
                    '@type' => 'Offer',
                    'url' => $url,
                    'price' => $product->price,
                    'priceCurrency' => 'BDT',
                    'availability' => 'https://schema.org/'.($product->is_preorder ? 'PreOrder' : ($product->stock > 0 ? 'InStock' : 'OutOfStock')),
                    'itemCondition' => 'https://schema.org/NewCondition',
                ],
            ]),
            self::breadcrumbs(self::categoryTrail($category) + [$product->name => $url]),
        ];
    }

    /** @return array<string, string> name => address, from the department down */
    public static function categoryTrail(Category $category): array
    {
        $parent = $category->parent;

        return $parent
            ? [$parent->name => route('frontend.category', $parent->slug), $category->name => route('frontend.category', [$parent->slug, $category->slug])]
            : [$category->name => route('frontend.category', $category->slug)];
    }

    /** @param array<string, string> $trail */
    public static function breadcrumbs(array $trail): array
    {
        $items = [];

        foreach (['Home' => url('/')] + $trail as $name => $url) {
            $items[] = ['@type' => 'ListItem', 'position' => count($items) + 1, 'name' => (string) $name, 'item' => $url];
        }

        return ['@type' => 'BreadcrumbList', 'itemListElement' => $items];
    }
}
