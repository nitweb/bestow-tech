<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AdminUserController extends Controller
{
    public function AdminList()
    {
        return view('admin.backend.admins.admins_list', ['admins' => Admin::with('role')->orderBy('name')->paginate(20)]);
    } // End Method

    public function AdminAdd()
    {
        return view('admin.backend.admins.admins_add', ['roles' => Role::orderBy('name')->get()]);
    } // End Method

    public function AdminStore(Request $request)
    {
        Admin::create($this->validated($request));

        return redirect()->route('admin.admins.list')->with('success', 'Admin account created.');
    } // End Method

    public function AdminEdit(Admin $admin)
    {
        return view('admin.backend.admins.admins_edit', ['admin' => $admin, 'roles' => Role::orderBy('name')->get()]);
    } // End Method

    public function AdminUpdate(Request $request, Admin $admin)
    {
        $data = $this->validated($request, $admin);

        // Changing your own role or status could lock every Super Admin out.
        if ($admin->is(Auth::guard('admin')->user()) && ((int) $data['role_id'] !== $admin->role_id || ! $data['is_active'])) {
            return back()->withInput()->with('error', 'You cannot change your own role or disable your own account.');
        }

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $admin->update($data);

        return redirect()->route('admin.admins.list')->with('success', 'Admin account updated.');
    } // End Method

    public function AdminDelete(Admin $admin)
    {
        if ($admin->is(Auth::guard('admin')->user())) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $admin->delete();

        return redirect()->route('admin.admins.list')->with('success', 'Admin account deleted.');
    } // End Method

    private function validated(Request $request, ?Admin $admin = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:190', Rule::unique('admins')->ignore($admin)],
            'role_id' => ['required', Rule::exists('roles', 'id')],
            'password' => [$admin ? 'nullable' : 'required', 'confirmed', Password::min(12)],
        ]);

        return $data + ['is_active' => $request->boolean('is_active')];
    } // End Method
}
