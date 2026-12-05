<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Page;
use App\Models\Product;

class SeoController extends Controller
{
    /** Pages that always exist and may be indexed. */
    private const FIXED = [
        '/', '/about-us', '/contact-us', '/stores', '/service-center', '/faq', '/privacy-policy', '/terms-and-conditions',
        '/return-policy', '/warranty-policy', '/delivery-information', '/emi-information', '/categories', '/brands', '/shop',
        '/offers', '/deals', '/new-arrivals', '/best-sellers', '/laptop-finder', '/pc-builder',
    ];

    public function Sitemap()
    {
        $urls = array_map(fn ($path) => [url($path), null], self::FIXED);

        $departments = Category::active()->topLevel()->with(['children' => fn ($q) => $q->where('is_active', true)])->get();

        foreach ($departments as $department) {
            $urls[] = [route('frontend.category', $department->slug), $department->updated_at];

            foreach ($department->children as $child) {
                $urls[] = [route('frontend.category', [$department->slug, $child->slug]), $child->updated_at];
            }
        }

        foreach (Brand::active()->whereHas('products', fn ($q) => $q->published())->orderBy('id')->get() as $brand) {
            $urls[] = [route('frontend.brand', $brand->slug), $brand->updated_at];
        }

        foreach (Product::published()->select(['id', 'slug', 'updated_at'])->orderBy('id')->lazy(500) as $product) {
            $urls[] = [route('frontend.product', $product->slug), $product->updated_at];
        }

        foreach (Page::where('is_system', false)->where('is_published', true)->orderBy('id')->get() as $page) {
            $urls[] = [url($page->url()), $page->updated_at];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

        // A single sitemap file may list 50,000 addresses at most.
        foreach (array_slice($urls, 0, 50000) as [$url, $changed]) {
            $xml .= '<url><loc>'.htmlspecialchars($url, ENT_XML1).'</loc>'.($changed ? '<lastmod>'.$changed->toAtomString().'</lastmod>' : '').'</url>'."\n";
        }

        return response($xml.'</urlset>'."\n", 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    } // End Method

    /** Only the live site invites search engines; local and test copies keep them out. */
    public function Robots()
    {
        $lines = app()->isProduction()
            ? ['User-agent: *', 'Disallow: /admin', '', 'Sitemap: '.url('/sitemap.xml')]
            : ['User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    } // End Method
}
