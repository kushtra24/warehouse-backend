<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = [
            [
                'name' => 'Office Furniture Inc.',
                'contact_person' => 'John Smith',
                'email' => 'john.smith@officefurniture.com',
                'phone' => '+1-555-123-4567',
                'address' => '123 Business Park Drive',
                'city' => 'Chicago',
                'country' => 'USA',
                'notes' => 'Primary supplier for all office furniture',
                'company_id' => 1,
            ],
            [
                'name' => 'Tech Accessories Ltd',
                'contact_person' => 'Sarah Johnson',
                'email' => 'sarah@techaccessories.com',
                'phone' => '+1-555-987-6543',
                'address' => '456 Tech Boulevard',
                'city' => 'San Francisco',
                'country' => 'USA',
                'notes' => 'Specializes in computer and desk accessories',
                'company_id' => 1,
            ],
            [
                'name' => 'Paper Products Co.',
                'contact_person' => 'Michael Chang',
                'email' => 'michael@paperproducts.com',
                'phone' => '+1-555-456-7890',
                'address' => '789 Mill Road',
                'city' => 'Portland',
                'country' => 'USA',
                'notes' => 'Eco-friendly paper products supplier',
                'company_id' => 1,
            ],
            [
                'name' => 'Office Supplies Direct',
                'contact_person' => 'Emma Wilson',
                'email' => 'emma@officesuppliesdirect.com',
                'phone' => '+1-555-789-0123',
                'address' => '321 Supply Street',
                'city' => 'Boston',
                'country' => 'USA',
                'notes' => 'General office supplies at competitive prices',
                'company_id' => 1,
            ],
            [
                'name' => 'Lightning Electronics',
                'contact_person' => 'David Lee',
                'email' => 'david@lightningelectronics.com',
                'phone' => '+1-555-234-5678',
                'address' => '567 Electric Avenue',
                'city' => 'Austin',
                'country' => 'USA',
                'notes' => 'High-quality electronic office equipment',
                'company_id' => 1,
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }
}
