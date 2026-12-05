<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\CatalogFeed;

class CatalogController extends Controller
{
    public function Feed(CatalogFeed $feed)
    {
        return response($feed->json(), 200, ['Content-Type' => 'application/json']);
    } // End Method
}
