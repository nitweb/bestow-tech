<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    public function RoleList()
    {
        return view('admin.backend.roles.roles_list', ['roles' => Role::withCount(['admins', 'permissions'])->orderBy('name')->get()]);
    } // End Method

    public function RoleAdd()
    {
        return view('admin.backend.roles.roles_add', ['role' => new Role, 'modules' => $this->modules()]);
    } // End Method

    public function RoleStore(Request $request)
    {
        $data = $this->validated($request);
        $role = Role::create($data + ['slug' => $this->slug($data['name'])]);
        $role->permissions()->sync($request->input('permissions', []));

        return redirect()->route('admin.roles.list')->with('success', 'Role created.');
    } // End Method

    public function RoleEdit(Role $role)
    {
        abort_if($role->is_super, 403);

        return view('admin.backend.roles.roles_edit', ['role' => $role->load('permissions'), 'modules' => $this->modules()]);
    } // End Method

    public function RoleUpdate(Request $request, Role $role)
    {
        abort_if($role->is_super, 403);

        $role->update($this->validated($request, $role));
        $role->permissions()->sync($request->input('permissions', []));

        return redirect()->route('admin.roles.list')->with('success', 'Role updated.');
    } // End Method

    public function RoleDelete(Role $role)
    {
        abort_if($role->is_super, 403);

        if ($role->admins()->exists()) {
            return back()->with('error', 'Move its admins to another role before deleting it.');
        }

        $role->delete();

        return redirect()->route('admin.roles.list')->with('success', 'Role deleted.');
    } // End Method

    private function modules()
    {
        return Permission::orderBy('id')->get()->groupBy('module');
    } // End Method

    private function slug(string $name): string
    {
        $base = Str::slug($name) ?: 'role';
        $slug = $base;

        for ($i = 2; Role::where('slug', $slug)->exists(); $i++) {
            $slug = "{$base}-{$i}";
        }

        return $slug;
    } // End Method

    private function validated(Request $request, ?Role $role = null): array
    {
        $request->validate([
            'permissions' => ['array'],
            'permissions.*' => [Rule::exists('permissions', 'id')],
        ]);

        return $request->validate([
            'name' => ['required', 'string', 'max:60', Rule::unique('roles')->ignore($role)],
            'description' => ['nullable', 'string', 'max:190'],
        ]);
    } // End Method
}
