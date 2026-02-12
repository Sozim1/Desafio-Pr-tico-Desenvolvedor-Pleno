<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Support\CurrentStore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ProdutosController extends Controller
{
    public function listar()
    {
        $storeId = CurrentStore::id();
        $page = request()->integer('page', 1);

        $data = Cache::tags(['store:' . $storeId])->remember("produtos.list.page.{$page}", 60, function () {
            return Product::latest()->paginate(20);
        });

        return response()->json($data);
    }

    public function criar(Request $request)
    {
        $data = $request->validate([
            'sku' => ['required', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $product = Product::create($data);

        Cache::tags(['store:' . CurrentStore::id()])->flush();

        return response()->json($product, 201);
    }
}
