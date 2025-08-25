<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // First run role seeder
        $this->call(RolesTableSeeder::class);

        // Then run company seeder (which also creates users)
        $this->call(CompanyTableSeeder::class);

        // Run other seeders
        $this->call([
            ClientSeeder::class,
            ProductSeeder::class,
            ShipmentSeeder::class,
            SupplierSeeder::class,
            InvoiceSeeder::class,
            UserSeeder::class,
        ]);
    }
}
