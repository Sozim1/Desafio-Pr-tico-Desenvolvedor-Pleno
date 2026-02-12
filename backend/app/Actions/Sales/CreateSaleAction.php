<?php

namespace App\Actions\Sales;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\User;
use App\Support\CurrentStore;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreateSaleAction
{
    /**
     * @param  array{customer_id?:int|null, items: array<int, array{product_id:int, qty:int, unit_price?:float}>}  $payload
     */
    public function execute(User $user, array $payload): Sale
    {
        return DB::transaction(function () use ($user, $payload): Sale {
            $sale = Sale::create([
                'store_id' => $user->store_id,
                'user_id' => $user->id,
                'customer_id' => $payload['customer_id'] ?? null,
                'total' => 0,
                'status' => 'paid',
            ]);

            $total = 0;

            foreach ($payload['items'] as $item) {
                $product = Product::where('id', $item['product_id'])->lockForUpdate()->firstOrFail();
                $qty = (int) $item['qty'];

                if ($product->stock < $qty) {
                    throw ValidationException::withMessages([
                        'stock' => 'Insufficient stock for product ' . $product->id,
                    ]);
                }

                $unitPrice = array_key_exists('unit_price', $item) ? (float) $item['unit_price'] : (float) $product->price;

                $product->decrement('stock', $qty);

                SaleItem::create([
                    'store_id' => $sale->store_id,
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'qty' => $qty,
                    'unit_price' => $unitPrice,
                ]);

                $total += $unitPrice * $qty;
            }

            $sale->update(['total' => $total]);

            Cache::tags(['store:' . ($sale->store_id ?? CurrentStore::id())])->flush();

            return $sale;
        });
    }
}