<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Support\Storefront;

class PageController extends Controller
{
    public function About()
    {
        return Storefront::view('about');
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
        return Storefront::view('faq');
    } // End Method

    public function Privacy()
    {
        return Storefront::view('privacy');
    } // End Method

    public function Terms()
    {
        return Storefront::view('terms');
    } // End Method

    public function Returns()
    {
        return Storefront::view('returns');
    } // End Method

    public function Warranty()
    {
        return Storefront::view('warranty');
    } // End Method

    public function Delivery()
    {
        return Storefront::view('delivery');
    } // End Method

    public function Emi()
    {
        return Storefront::view('emi');
    } // End Method

    public function Reviews()
    {
        return Storefront::view('reviews');
    } // End Method
}
