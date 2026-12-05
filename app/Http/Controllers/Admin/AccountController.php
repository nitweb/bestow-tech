<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AccountController extends Controller
{
    public function AccountEdit()
    {
        return view('admin.backend.account.account_edit', ['admin' => Auth::guard('admin')->user()]);
    } // End Method

    public function AccountUpdate(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $admin->update($request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:190', Rule::unique('admins')->ignore($admin)],
            'current_password' => ['required', 'current_password:admin'],
        ]) );

        return back()->with('success', 'Your details were saved.');
    } // End Method

    public function PasswordUpdate(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password:admin'],
            'password' => ['required', 'confirmed', Password::min(12)],
        ]);

        Auth::guard('admin')->user()->update(['password' => $data['password']]);
        $request->session()->regenerate();

        return back()->with('success', 'Your password was changed.');
    } // End Method
}
