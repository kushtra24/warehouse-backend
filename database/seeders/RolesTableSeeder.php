<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles
        $roles = [
            [
                'name' => 'Administrator',
                'slug' => 'admin',
                'description' => 'Full access to all resources',
            ],
            [
                'name' => 'Manager',
                'slug' => 'manager',
                'description' => 'Access to company resources and user management',
            ],
            [
                'name' => 'User',
                'slug' => 'user',
                'description' => 'Basic access to company resources',
            ],
            [
                'name' => 'Viewer',
                'slug' => 'viewer',
                'description' => 'Read-only access to company resources',
            ]
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
