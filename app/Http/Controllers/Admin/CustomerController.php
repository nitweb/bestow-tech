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

    public function CustomerStatus(Request $request, User $customer)
    {
        // The wanted state is sent explicitly, so a double click or a stale tab cannot flip it back.
        $request->validate(['is_active' => ['required', 'boolean']]);
        $active = $request->boolean('is_active');

        $customer->forceFill(['is_active' => $active] + ($active ? [] : ['remember_token' => null]))->save();

        $message = $active ? 'Customer account enabled.' : 'Customer account disabled.';

        return $request->expectsJson()
            ? response()->json(['is_active' => $active, 'message' => $message])
            : back()->with('success', $message);
    } // End Method
}
