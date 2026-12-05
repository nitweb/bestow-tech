<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Area;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Enquiry;
use App\Models\Product;
use App\Models\District;
use App\Models\Order;
use App\Models\User;

class DashboardController extends Controller
{
    public function Index()
    {
        $admin = auth('admin')->user();

        return view('admin.backend.index', [
            'recent' => $admin->hasPermission('orders.manage') ? Order::latest('id')->take(8)->get() : null,
            'sales' => $admin->hasPermission('orders.manage') ? [
                'Orders today' => number_format(Order::whereDate('created_at', today())->count()),
                'Open orders' => number_format(Order::whereNull('cancelled_at')->where('stage', '<', Order::DELIVERED)->count()),
                'Delivered orders' => number_format(Order::whereNull('cancelled_at')->where('stage', Order::DELIVERED)->count()),
                'Paid sales' => '৳'.number_format(Order::whereNull('cancelled_at')->where('payment_status', 'paid')->sum('total')),
            ] : [],
            'stats' => [
                'Products' => Product::count(),
                'Categories' => Category::count(),
                'Brands' => Brand::count(),
                'Out of stock' => Product::where('stock', 0)->where('is_preorder', false)->count(),
                'Customers' => User::count(),
                'Admin accounts' => Admin::count(),
                'Districts' => District::count(),
                'Delivery areas' => Area::count(),
                ...($admin->hasPermission('enquiries.manage') ? ['New messages' => Enquiry::open()->count()] : []),
            ],
        ]);
    } // End Method
}
