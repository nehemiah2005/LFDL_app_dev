<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Address;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin & Customer Accounts
        $admin = Account::firstOrCreate(
            ['email' => 'admin@lfdl.ph'],
            [
                'name' => 'LFDL Admin',
                'password' => 'password123',
                'role' => 'ADMIN',
                'phone_number' => '09171234567',
                'account_status' => 'ACTIVE',
            ]
        );

        $customer = Account::firstOrCreate(
            ['email' => 'rider@lfdl.ph'],
            [
                'name' => 'Juan Dela Cruz',
                'password' => 'password123',
                'role' => 'USER',
                'phone_number' => '09187654321',
                'account_status' => 'ACTIVE',
            ]
        );

        Address::firstOrCreate(
            ['account_id' => $customer->account_id, 'is_default' => true],
            [
                'recipient_name' => 'Juan Dela Cruz',
                'phone_number' => '09187654321',
                'street' => '123 Bonifacio High Street',
                'city' => 'Taguig',
                'province' => 'Metro Manila',
                'postal_code' => '1634',
            ]
        );

        // 2. Exact Figma Categories (in exact display order)
        $headwears = Category::firstOrCreate(['category_name' => 'HEADWEARS']);
        $hoodies = Category::firstOrCreate(['category_name' => 'HOODIES']);
        $shirts = Category::firstOrCreate(['category_name' => 'SHIRTS']);
        $bottoms = Category::firstOrCreate(['category_name' => 'BOTTOMS']);
        $accessories = Category::firstOrCreate(['category_name' => 'ACCESSORIES']);

        // 3. Figma Products & Size Variants
        $catalog = [
            [
                'name' => 'LFDL ANORAK JACKET',
                'category_id' => $hoodies->category_id,
                'description' => 'Lightweight reflective windbreaker anorak built for late-night fixed gear rides.',
                'price' => 1750.00,
                'sizes' => ['S', 'M', 'L', 'XL'],
            ],
            [
                'name' => 'EVERYTHINGILOVE TEE',
                'category_id' => $shirts->category_id,
                'description' => 'Heavyweight cotton streetwear tee featuring back graphic print.',
                'price' => 850.00,
                'sizes' => ['S', 'M', 'L', 'XL'],
            ],
            [
                'name' => 'Real friends x LFDL',
                'category_id' => $shirts->category_id,
                'description' => 'Limited collaboration graphic tee with Stay Locked chest print.',
                'price' => 850.00,
                'sizes' => ['S', 'M', 'L', 'XL'],
            ],
            [
                'name' => 'LFDL HOODIE',
                'category_id' => $hoodies->category_id,
                'description' => 'Heavyweight fleece pullover hoodie with back reflective LFDL logo.',
                'price' => 1250.00,
                'sizes' => ['S', 'M', 'L', 'XL'],
            ],
            [
                'name' => 'TOTE REFLECTIVE BAG',
                'category_id' => $accessories->category_id,
                'description' => 'High-visibility reflective logo sling/tote bag for daily commuters.',
                'price' => 650.00,
                'sizes' => ['One Size'],
            ],
            [
                'name' => 'LFDL X SUAVE',
                'category_id' => $accessories->category_id,
                'description' => 'Limited collaboration collectible deck.',
                'price' => 1650.00,
                'sizes' => ['One Size'],
            ],
            [
                'name' => 'LFDL KEYCHAIN',
                'category_id' => $accessories->category_id,
                'description' => 'Embossed rubberized LIVE FAST, DIE LAST. keychain.',
                'price' => 200.00,
                'sizes' => ['One Size'],
            ],
            [
                'name' => 'LFDL PINS',
                'category_id' => $accessories->category_id,
                'description' => 'Set of 3 glossy LFDL button pins.',
                'price' => 250.00,
                'sizes' => ['One Size'],
            ],
        ];

        foreach ($catalog as $index => $item) {
            $product = Product::firstOrCreate(
                ['product_name' => $item['name']],
                [
                    'category_id' => $item['category_id'],
                    'created_by' => $admin->account_id,
                    'description' => $item['description'],
                    'status' => 'AVAILABLE',
                ]
            );

            foreach ($item['sizes'] as $size) {
                $sku = sprintf('LFDL-%03d-%s', $index + 1, strtoupper(str_replace(' ', '', $size)));

                ProductVariant::firstOrCreate(
                    ['sku' => $sku],
                    [
                        'product_id' => $product->product_id,
                        'size' => $size,
                        'price' => $item['price'],
                        'stock_quantity' => 15,
                    ]
                );
            }
        }
    }
}