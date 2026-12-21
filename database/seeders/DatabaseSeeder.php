<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@retailpro.local'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('Admin@123'),
                'role' => 'admin',
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'counter@retailpro.local'],
            [
                'name' => 'Billing Counter',
                'password' => Hash::make('Counter@123'),
                'role' => 'counter',
            ],
        );

        $products = [
            ['Bread', 'PRD-BREAD', 50.00, 38.00, 5.00, 4],
            ['Milk', 'PRD-MILK', 32.00, 25.00, 5.00, 9],
            ['Eggs', 'PRD-EGGS', 72.00, 58.00, 0.00, 2],
            ['Rice', 'PRD-RICE', 95.00, 70.00, 5.00, 35],
            ['Cooking Oil', 'PRD-OIL', 180.00, 145.00, 12.00, 18],
            ['Sugar', 'PRD-SUGAR', 45.00, 34.00, 5.00, 28],
            ['Tea', 'PRD-TEA', 120.00, 92.00, 12.00, 12],
            ['Coffee', 'PRD-COFFEE', 220.00, 170.00, 18.00, 22],
            ['Soap', 'PRD-SOAP', 35.00, 25.00, 18.00, 42],
            ['Shampoo', 'PRD-SHAMPOO', 150.00, 110.00, 18.00, 6],
        ];

        foreach ($products as [$name, $code, $price, $purchasePrice, $tax, $stock]) {
            Product::query()->updateOrCreate(
                ['code' => $code],
                [
                    'name' => $name,
                    'price' => $price,
                    'purchase_price' => $purchasePrice,
                    'tax_percentage' => $tax,
                    'stock_quantity' => $stock,
                ],
            );
        }

        $customers = [
            ['John Kumar', 'john@example.com'],
            ['Priya Sharma', 'priya@example.com'],
            ['Arun Raj', 'arun@example.com'],
            ['Meera Nair', 'meera@example.com'],
            ['David Thomas', 'david@example.com'],
        ];

        foreach ($customers as [$name, $email]) {
            Customer::query()->updateOrCreate(
                ['email' => $email],
                ['name' => $name],
            );
        }
    }
}
