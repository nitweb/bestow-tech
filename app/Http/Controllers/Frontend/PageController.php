<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Support\Storefront;

class PageController extends Controller
{
    public function About()
    {
        return $this->builtIn('about', 'about-us');
    } // End Method

    public function Contact()
    {
        return Storefront::view('contact');
    } // End Method

    public function Stores()
    {
        return Storefront::view('stores');
    } // End Method

    public function ServiceCenter()
    {
        return Storefront::view('service_center');
    } // End Method

    public function Faq()
    {
        return $this->builtIn('faq', 'faq');
    } // End Method

    public function Privacy()
    {
        return $this->builtIn('privacy', 'privacy-policy');
    } // End Method

    public function Terms()
    {
        return $this->builtIn('terms', 'terms-and-conditions');
    } // End Method

    public function Returns()
    {
        return $this->builtIn('returns', 'return-policy');
    } // End Method

    public function Warranty()
    {
        return $this->builtIn('warranty', 'warranty-policy');
    } // End Method

    public function Delivery()
    {
        return $this->builtIn('delivery', 'delivery-information');
    } // End Method

    public function Emi()
    {
        return $this->builtIn('emi', 'emi-information');
    } // End Method

    public function Reviews()
    {
        return Storefront::view('reviews');
    } // End Method

    public function Custom(string $slug)
    {
        $page = Page::where('slug', $slug)->where('is_system', false)->where('is_published', true)->firstOrFail();

        return $this->content('content', $page);
    } // End Method

    /** The designed page, unless its text or search details were changed in the admin panel. */
    private function builtIn(string $view, string $slug)
    {
        $page = Page::where('slug', $slug)->where('is_system', true)->first();

        if ($page && filled($page->body)) {
            return $this->content($view === 'faq' ? 'content_faq' : 'content', $page, $view);
        }

        return Storefront::view($view, array_filter(['title' => $page?->meta_title, 'description' => $page?->meta_description]));
    } // End Method

    private function content(string $template, Page $page, ?string $design = null)
    {
        $scripts = $template === 'content_faq' ? ['pages/misc'] : ['pages/policy'];

        return Storefront::view($template, [
            'title' => $page->meta_title ?: $page->title,
            'description' => $page->meta_description ?: ($page->intro ?: $page->title.' - Bestow Tech BD.'),
            'page' => $design === 'faq' ? 'faq' : '',
            'scripts' => $scripts,
        ], [], ['content' => $page]);
    } // End Method
}
