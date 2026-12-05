<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Area;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\District;
use App\Models\User;

class DashboardController extends Controller
{
    public function Index()
    {
        return view('admin.backend.index', [
            'stats' => [
                'Products' => Product::count(),
                'Categories' => Category::count(),
                'Brands' => Brand::count(),
                'Out of stock' => Product::where('stock', 0)->where('is_preorder', false)->count(),
                'Customers' => User::count(),
                'Admin accounts' => Admin::count(),
                'Districts' => District::count(),
                'Delivery areas' => Area::count(),
            ],
        ]);
    } // End Method
}
