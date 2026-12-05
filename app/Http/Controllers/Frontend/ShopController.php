<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\DemoCatalog;
use App\Support\Storefront;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ShopController extends Controller
{
    public function Categories()
    {
        return Storefront::view('categories');
    } // End Method

    public function Brands()
    {
        return Storefront::view('brands');
    } // End Method

    public function Offers()
    {
        return Storefront::view('offers');
    } // End Method

    public function Deals()
    {
        return Storefront::view('deals');
    } // End Method

    public function NewArrivals()
    {
        return Storefront::view('new_arrivals');
    } // End Method

    public function BestSellers()
    {
        return Storefront::view('best_sellers');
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

    public function Search(Request $request)
    {
        $term = trim((string) $request->query('q'));

        return Storefront::view('search', $term === '' ? [] : ['title' => 'Search results for '.Str::limit($term, 60)]);
    } // End Method

    public function Shop()
    {
        return Storefront::view('category', ['title' => 'Shop All Products'], [], ['heading' => 'All products']);
    } // End Method

    public function Category(DemoCatalog $catalog, string $category, ?string $subcategory = null)
    {
        $record = $catalog->category($category) ?? abort(404);
        $name = $record['name'];
        $params = ['cat' => $category];

        if ($subcategory !== null) {
            $child = collect($record['subs'])->firstWhere('slug', $subcategory) ?? abort(404);
            $name = $child['name'];
            $params['sub'] = $subcategory;
        }

        return Storefront::view('category', [
            'title' => $name,
            'description' => "{$name} at Bestow Tech BD, computer and electronics shop in Dhaka.",
        ], $params, ['heading' => $name]);
    } // End Method

    public function Brand(DemoCatalog $catalog, string $brand)
    {
        $record = $catalog->brand($brand) ?? abort(404);

        return Storefront::view('brand', [
            'title' => "{$record['name']} Products",
            'description' => "{$record['name']} products at Bestow Tech BD, computer and electronics shop in Dhaka.",
        ], ['brand' => $record['name']], ['heading' => $record['name']]);
    } // End Method

    public function Product(DemoCatalog $catalog, string $product)
    {
        $record = $catalog->product($product) ?? abort(404);

        if ($record['slug'] !== $product) {
            return redirect()->route('frontend.product', $record['slug'], 301);
        }

        $summary = collect($record['specs'])->map(fn ($value, $label) => "{$label}: {$value}")->implode(', ');

        return Storefront::view('product', [
            'title' => $record['name'],
            'description' => Str::limit("{$record['name']} at Bestow Tech BD. {$summary}", 155),
            'image' => $record['images'][0] ?? null,
            'type' => 'product',
        ], ['id' => $record['slug']], ['product' => $record]);
    } // End Method

    public function Campaign(?string $campaign = null)
    {
        $titles = ['winter' => 'Winter Upgrade Week', 'campus' => 'Back to Campus', 'office' => 'Office Refresh'];
        $campaign ??= 'winter';
        abort_unless(isset($titles[$campaign]), 404);

        return Storefront::view('campaign', ['title' => $titles[$campaign]], ['id' => $campaign]);
    } // End Method

    public function OrderSuccess(?string $order = null)
    {
        return Storefront::view('order_success', [], array_filter(['no' => $order]));
    } // End Method
}
