<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'Administrator', 'description' => 'Full system access'],
            ['name' => 'Manager', 'description' => 'Can manage assigned records'],
            ['name' => 'Staff', 'description' => 'Basic system access'],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['slug' => Str::slug($role['name'])],
                [
                    'name' => $role['name'],
                    'description' => $role['description'],
                    'is_active' => true,
                ]
            );
        }
    }
}