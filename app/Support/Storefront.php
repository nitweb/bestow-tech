<?php

namespace App\Support;

use Illuminate\Contracts\View\View;

/**
 * Renders a storefront page with its <head> data and route parameters.
 */
class Storefront
{
    public static function view(string $page, array $seo = [], array $routeParams = [], array $data = []): View
    {
        $view = $page === 'home' ? 'frontend.index' : "frontend.pages.{$page}";
        $defaults = config('storefront.pages.'.($page === 'home' ? 'index' : $page));

        return view($view, array_merge($data, [
            'seo' => array_merge($defaults, $seo),
            'routeParams' => $routeParams,
        ]));
    }
}
