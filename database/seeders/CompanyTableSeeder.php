<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CompanyTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create default companies
        $companies = [
            [
                'name' => 'Company AA',
                'tax_id' => 'TAX-AA-1234',
                'email' => 'contact@companyaa.com',
                'phone' => '123-456-7890',
                'address' => '123 Main St, City A, Country',
                'active' => true,
            ],
            [
                'name' => 'Company BB',
                'tax_id' => 'TAX-BB-5678',
                'email' => 'contact@companybb.com',
                'phone' => '123-456-7891',
                'address' => '456 Second St, City B, Country',
                'active' => true,
            ],
            [
                'name' => 'Company CC',
                'tax_id' => 'TAX-CC-9012',
                'email' => 'contact@companycc.com',
                'phone' => '123-456-7892',
                'address' => '789 Third St, City C, Country',
                'active' => true,
            ]
        ];

        foreach ($companies as $companyData) {
            $company = Company::create($companyData);
            
            // Create a sample admin user for each company
            $adminUser = User::create([
                'name' => 'Admin ' . $company->name,
                'email' => 'admin@' . strtolower(str_replace(' ', '', $company->name)) . '.com',
                'password' => Hash::make('password'),
                'company_id' => $company->id,
                'is_admin' => false, // Company admin, but not system admin
            ]);
            
            // Assign admin role
            $adminRole = Role::where('slug', 'admin')->first();
            $adminUser->roles()->attach($adminRole);

            // Create a regular user for the company
            $user = User::create([
                'name' => 'User ' . $company->name,
                'email' => 'user@' . strtolower(str_replace(' ', '', $company->name)) . '.com',
                'password' => Hash::make('password'),
                'company_id' => $company->id,
                'is_admin' => false,
            ]);
            
            // Assign user role
            $userRole = Role::where('slug', 'user')->first();
            $user->roles()->attach($userRole);
        }

        // Create a system admin user that is not attached to any company
        $systemAdmin = User::create([
            'name' => 'System Administrator',
            'email' => 'admin@system.com',
            'password' => Hash::make('password'),
            'company_id' => null,
            'is_admin' => true,
        ]);
    }
}
