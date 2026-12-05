<?php

namespace App\Support;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

/**
 * Renders a storefront page with its <head> data and route parameters.
 */
class Storefront
{
    /** The signed-in customer as the storefront scripts need it, or null for guests. */
    public static function customer(): ?array
    {
        $user = Auth::guard('web')->user();

        return $user ? [
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'avatar' => $user->avatarUrl(),
            'addresses' => $user->addresses()->with(['district', 'area'])->get()->map(fn ($a) => [
                'id' => $a->id, 'label' => $a->label, 'name' => $a->name, 'phone' => $a->phone,
                'district' => $a->district->name, 'area' => $a->area->name, 'address' => $a->street,
            ])->all(),
        ] : null;
    }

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
