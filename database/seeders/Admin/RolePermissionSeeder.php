<?php

namespace Database\Seeders\Admin;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Safe to run repeatedly: roles edited in the admin panel keep their permissions.
     */
    public function run(): void
    {
        foreach (config('permissions.modules') as $module => $permissions) {
            foreach ($permissions as $slug => $name) {
                Permission::updateOrCreate(['slug' => $slug], ['name' => $name, 'module' => $module]);
            }
        }

        Role::firstOrCreate(['slug' => 'super-admin'], ['name' => 'Super Admin', 'description' => 'Full access, including admins and roles.'])
            ->forceFill(['is_super' => true])->save();

        foreach (config('permissions.roles') as $slug => $data) {
            $role = Role::firstOrCreate(['slug' => $slug], ['name' => $data['name']]);

            if ($role->wasRecentlyCreated) {
                $role->permissions()->sync(Permission::whereIn('slug', $data['permissions'])->pluck('id'));
            }
        }
    }
}
