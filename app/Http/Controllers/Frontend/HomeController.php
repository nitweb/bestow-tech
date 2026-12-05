<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Support\Storefront;

class HomeController extends Controller
{
    public function Index()
    {
        return Storefront::view('home');
    } // End Method
}
