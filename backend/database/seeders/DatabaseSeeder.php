<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $faker = fake();

        $stores = collect(range(1, 3))->map(function () use ($faker) {
            return Store::create([
                'name' => $faker->company,
                'slug' => Str::slug($faker->unique()->company),
            ]);
        });

        foreach ($stores as $store) {
            app(PermissionRegistrar::class)->setPermissionsTeamId($store->id);

            $adminRole = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
            $sellerRole = Role::firstOrCreate(['name' => 'Vendedor', 'guard_name' => 'web']);

            $admin = User::factory()->create([
                'name' => $faker->name,
                'email' => $faker->unique()->safeEmail,
                'store_id' => $store->id,
            ]);
            $admin->assignRole($adminRole);

            $seller = User::factory()->create([
                'name' => $faker->name,
                'email' => $faker->unique()->safeEmail,
                'store_id' => $store->id,
            ]);
            $seller->assignRole($sellerRole);

            $products = collect(range(1, 12))->map(function () use ($faker, $store) {
                return Product::create([
                    'store_id' => $store->id,
                    'sku' => strtoupper($faker->bothify('SKU-####')),
                    'name' => $faker->words(3, true),
                    'price' => $faker->randomFloat(2, 10, 500),
                    'stock' => $faker->numberBetween(5, 50),
                ]);
            });

            $customers = collect(range(1, 20))->map(function () use ($faker, $store) {
                return Customer::create([
                    'store_id' => $store->id,
                    'name' => $faker->name,
                    'email' => $faker->safeEmail,
                ]);
            });

            foreach (range(1, 15) as $i) {
                DB::transaction(function () use ($faker, $store, $products, $customers, $admin) {
                    $sale = Sale::create([
                        'store_id' => $store->id,
                        'user_id' => $admin->id,
                        'customer_id' => $customers->random()->id,
                        'total' => 0,
                        'status' => 'paid',
                    ]);

                    $total = 0;
                    $itemsCount = $faker->numberBetween(1, 3);

                    $picked = $products->random($itemsCount);
                    foreach ($picked as $product) {
                        $qty = min($product->stock, $faker->numberBetween(1, 4));
                        if ($qty < 1) {
                            continue;
                        }

                        $product->decrement('stock', $qty);

                        $unitPrice = $product->price;
                        SaleItem::create([
                            'store_id' => $store->id,
                            'sale_id' => $sale->id,
                            'product_id' => $product->id,
                            'qty' => $qty,
                            'unit_price' => $unitPrice,
                        ]);

                        $total += $unitPrice * $qty;
                    }

                    $sale->update(['total' => $total]);
                });
            }
        }
    }
}