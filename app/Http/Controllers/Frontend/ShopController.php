<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use App\Support\Seo;
use App\Support\Storefront;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ShopController extends Controller
{
    public function Offers()
    {
        return Storefront::view('offers');
    } // End Method

    public function LaptopFinder()
    {
        return Storefront::view('laptop_finder');
    } // End Method

    public function PcBuilder()
    {
        return Storefront::view('pc_builder');
    } // End Method

    public function Cart()
    {
        return Storefront::view('cart');
    } // End Method

    public function Checkout()
    {
        return Storefront::view('checkout');
    } // End Method

    public function Wishlist()
    {
        return Storefront::view('wishlist');
    } // End Method

    public function Compare()
    {
        return Storefront::view('compare');
    } // End Method

    public function TrackOrder()
    {
        return Storefront::view('track_order');
    } // End Method

    public function Campaign(?string $campaign = null)
    {
        $titles = ['winter' => 'Winter Upgrade Week', 'campus' => 'Back to Campus', 'office' => 'Office Refresh'];
        $campaign ??= 'winter';
        abort_unless(isset($titles[$campaign]), 404);

        return Storefront::view('campaign', ['title' => $titles[$campaign], 'canonical' => route('frontend.campaign', $campaign)], ['id' => $campaign]);
    } // End Method

    public function Categories()
    {
        return Storefront::view('categories', [], [], [
            'departments' => Category::active()->topLevel()->with(['children' => fn ($q) => $q->where('is_active', true)])->get(),
        ]);
    } // End Method

    public function Brands()
    {
        return Storefront::view('brands', [], [], ['brands' => Brand::active()->orderBy('name')->get()]);
    } // End Method

    public function Deals()
    {
        return Storefront::view('deals', [], [], ['products' => $this->page($this->listing()->whereNotNull('old_price'))]);
    } // End Method

    public function NewArrivals()
    {
        return Storefront::view('new_arrivals', [], [], ['products' => $this->page($this->listing(), 'published_at')]);
    } // End Method

    public function BestSellers()
    {
        return Storefront::view('best_sellers', [], [], ['products' => $this->page($this->listing())]);
    } // End Method

    public function Search(Request $request)
    {
        $term = trim((string) $request->query('q'));
        $query = $this->listing();

        foreach (array_filter(explode(' ', Str::limit($term, 100, ''))) as $word) {
            $like = '%'.addcslashes($word, '%_\\').'%';
            $query->where(fn (Builder $q) => $q->where('name', 'like', $like)
                ->orWhere('sku', 'like', $like)
                ->orWhereHas('brand', fn (Builder $b) => $b->where('name', 'like', $like))
                ->orWhereHas('category', fn (Builder $c) => $c->where('name', 'like', $like)));
        }

        return Storefront::view(
            'search',
            $term === '' ? [] : ['title' => 'Search results for '.Str::limit($term, 60)],
            [],
            ['products' => $this->page($query)],
        );
    } // End Method

    public function Shop()
    {
        return Storefront::view('category', ['title' => 'Shop All Products'], [], ['heading' => 'All products', 'products' => $this->page($this->listing())]);
    } // End Method

    public function Category(string $category, ?string $subcategory = null)
    {
        $record = Category::active()->whereNull('parent_id')->where('slug', $category)->firstOrFail();
        $params = ['cat' => $category];
        $query = $this->listing();

        if ($subcategory !== null) {
            $record = $record->children()->where('is_active', true)->where('slug', $subcategory)->firstOrFail();
            $params['sub'] = $subcategory;
            $query->where('category_id', $record->id);
        } else {
            $query->whereIn('category_id', $record->children()->pluck('id'));
        }

        return Storefront::view('category', [
            'title' => $record->meta_title ?: $record->name,
            'description' => $record->meta_description ?: "{$record->name} at Bestow Tech BD, computer and electronics shop in Dhaka.",
            'schema' => [Seo::breadcrumbs(Seo::categoryTrail($record))],
        ], $params, ['heading' => $record->name, 'products' => $this->page($query)]);
    } // End Method

    public function Brand(string $brand)
    {
        $record = Brand::active()->where('slug', $brand)->firstOrFail();
        $name = strtr($record->name, ['<' => '‹', '>' => '›', '"' => '″']);

        return Storefront::view('brand', [
            'title' => $record->meta_title ?: "{$record->name} Products",
            'description' => $record->meta_description ?: "{$record->name} products at Bestow Tech BD, computer and electronics shop in Dhaka.",
            'schema' => [Seo::breadcrumbs(['Brands' => route('frontend.brands'), $record->name => route('frontend.brand', $record->slug)])],
        ], ['brand' => $name], ['heading' => $record->name, 'products' => $this->page($this->listing()->where('brand_id', $record->id))]);
    } // End Method

    public function Product(string $product)
    {
        $with = ['brand', 'category.parent', 'images', 'values.attribute'];
        $record = Product::published()->with($with)->where('slug', $product)->first();

        if (! $record && ctype_digit($product)) {
            $byId = Product::published()->findOrFail((int) $product);

            return redirect()->route('frontend.product', $byId->slug, 301);
        }

        abort_unless((bool) $record, 404);

        $summary = collect($record->specs())->map(fn ($value, $label) => "{$label}: {$value}")->implode(', ');

        $description = $record->meta_description ?: Str::limit("{$record->name} at Bestow Tech BD. {$summary}", 155);

        return Storefront::view('product', [
            'title' => $record->meta_title ?: $record->name,
            'description' => $description,
            'schema' => Seo::product($record, $description),
            'image' => $record->mainImage(),
            'type' => 'product',
        ], ['id' => $record->slug], ['product' => $record]);
    } // End Method

    private function listing(): Builder
    {
        return Product::published()->with(['brand', 'images', 'values.attribute']);
    } // End Method

    private function page(Builder $query, string $order = 'sold_count')
    {
        return $query->orderByDesc($order)->orderByDesc('id')->paginate(24)->withQueryString();
    } // End Method
}
