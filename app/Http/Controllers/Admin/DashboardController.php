<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Area;
use App\Models\District;
use App\Models\User;

class DashboardController extends Controller
{
    public function Index()
    {
        return view('admin.backend.index', [
            'stats' => [
                'Customers' => User::count(),
                'Admin accounts' => Admin::count(),
                'Districts' => District::count(),
                'Delivery areas' => Area::count(),
            ],
        ]);
    } // End Method
}
