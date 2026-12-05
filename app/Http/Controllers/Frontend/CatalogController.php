<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\CatalogFeed;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function Feed(Request $request, CatalogFeed $feed)
    {
        $json = $feed->json();
        $response = response($json, 200, ['Content-Type' => 'application/json', 'X-Robots-Tag' => 'noindex'])
            ->setEtag(md5($json));

        // The browser asks every time but downloads the list again only when it has changed.
        $response->headers->set('Cache-Control', 'no-cache, private');
        $response->isNotModified($request);

        return $response;
    } // End Method
}
