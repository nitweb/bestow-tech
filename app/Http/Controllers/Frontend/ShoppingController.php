<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\CartPricing;
use App\Services\ShoppingLists;
use Illuminate\Http\Request;

class ShoppingController extends Controller
{
    public function Quote(Request $request, CartPricing $pricing)
    {
        $data = $request->validate([
            'items' => ['present', 'array', 'max:'.ShoppingLists::MAX_CART],
            'items.*.id' => ['required', 'integer'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:1000'],
            'coupon' => ['nullable', 'string', 'max:40'],
            'district' => ['nullable', 'string', 'max:60'],
        ]);

        return response()->json($pricing->quote($data['items'], $data['coupon'] ?? null, $data['district'] ?? null));
    } // End Method

    public function ListsUpdate(Request $request, ShoppingLists $lists)
    {
        return response()->json($lists->replace($request->user('web'), $this->input($request)));
    } // End Method

    public function ListsMerge(Request $request, ShoppingLists $lists)
    {
        return response()->json($lists->merge($request->user('web'), $this->input($request)));
    } // End Method

    private function input(Request $request): array
    {
        return $request->validate([
            'cart' => ['sometimes', 'array', 'max:'.ShoppingLists::MAX_CART],
            'cart.*.id' => ['required', 'integer'],
            'cart.*.qty' => ['required', 'integer', 'min:1', 'max:1000'],
            'wishlist' => ['sometimes', 'array', 'max:'.ShoppingLists::MAX_WISHLIST],
            'wishlist.*' => ['integer'],
            'compare' => ['sometimes', 'array', 'max:'.ShoppingLists::MAX_COMPARE],
            'compare.*' => ['integer'],
        ]);
    } // End Method
}
