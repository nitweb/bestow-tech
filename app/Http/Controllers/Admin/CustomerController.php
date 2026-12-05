<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function CustomerList(Request $request)
    {
        $search = trim((string) $request->query('q'));

        $customers = User::withCount('addresses')
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%")->orWhere('phone', 'like', "%{$search}%")))
            ->latest('id')->paginate(25)->withQueryString();

        return view('admin.backend.customers.customers_list', compact('customers', 'search'));
    } // End Method

    public function CustomerShow(User $customer)
    {
        return view('admin.backend.customers.customers_show', ['customer' => $customer->load(['addresses.district', 'addresses.area'])]);
    } // End Method

    public function CustomerStatus(User $customer)
    {
        $customer->forceFill(['is_active' => ! $customer->is_active, 'remember_token' => null])->save();

        return back()->with('success', $customer->is_active ? 'Customer account enabled.' : 'Customer account disabled.');
    } // End Method
}
