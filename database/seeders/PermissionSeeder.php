<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $actions = ['view', 'create', 'update', 'delete'];

        foreach (Module::all() as $module) {
            foreach ($actions as $action) {
                Permission::updateOrCreate(
                    ['slug' => $module->slug . '.' . $action],
                    [
                        'module_id' => $module->id,
                        'name' => ucfirst($action) . ' ' . $module->name,
                    ]
                );
            }
        }

        $admin = Role::where('slug', 'administrator')->first();

        if ($admin) {
            $admin->permissions()->sync(Permission::pluck('id')->toArray());
        }
    }
}