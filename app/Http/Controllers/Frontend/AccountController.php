<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Support\Storefront;

class AccountController extends Controller
{
    public function Dashboard()
    {
        return Storefront::view('account');
    } // End Method

    public function Profile()
    {
        return Storefront::view('account_profile');
    } // End Method

    public function ProfileEdit()
    {
        return Storefront::view('account_profile_edit');
    } // End Method

    public function Addresses()
    {
        return Storefront::view('account_addresses');
    } // End Method

    public function Orders()
    {
        return Storefront::view('account_orders');
    } // End Method

    public function Settings()
    {
        return Storefront::view('account_settings');
    } // End Method

    public function OrderDetail(string $order)
    {
        return Storefront::view('account_order', [], ['no' => $order]);
    } // End Method
}
