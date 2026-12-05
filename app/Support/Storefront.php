<?php

namespace App\Support;

use App\Models\DeliveryZone;
use App\Models\District;
use App\Services\ShoppingLists;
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
            'lists' => app(ShoppingLists::class)->get($user),
        ] : null;
    }

    /** Delivery zones and the districts in the two nearer ones, as edited in the admin panel. */
    public static function delivery(): array
    {
        return [
            'zones' => DeliveryZone::all()->mapWithKeys(fn (DeliveryZone $z) => [$z->slug => ['label' => $z->name, 'charge' => $z->charge]])->all(),
            'districtZone' => District::with('zone')->whereHas('zone', fn ($q) => $q->where('slug', '!=', 'outside'))->get()
                ->mapWithKeys(fn (District $d) => [$d->name => $d->zone->slug])->all(),
        ];
    }

    public static function view(string $page, array $seo = [], array $routeParams = [], array $data = []): View
    {
        $view = $page === 'home' ? 'frontend.index' : "frontend.pages.{$page}";
        $defaults = config('storefront.pages.'.($page === 'home' ? 'index' : $page));

        $seo = array_merge($defaults, $seo);

        if ($page === 'home') {
            $seo['title'] = Site::get('home_title') ?: $seo['title'];
            $seo['description'] = Site::get('home_description') ?: $seo['description'];
            $seo['schema'] = Seo::shop();
        }

        // Page 2 onwards of a listing is its own page, not a copy of the first.
        $number = (int) request()->query('page', 1);

        if ($defaults['page'] === 'listing' && $number > 1) {
            $seo['title'] .= " (Page {$number})";
            $seo['canonical'] = url()->current().'?page='.$number;
        }

        return view($view, array_merge($data, [
            'seo' => $seo,
            'routeParams' => $routeParams,
        ]));
    }
}
