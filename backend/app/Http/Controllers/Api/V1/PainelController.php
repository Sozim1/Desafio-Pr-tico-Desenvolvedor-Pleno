<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Sale;
use App\Support\CurrentStore;
use Illuminate\Support\Facades\Cache;

class PainelController extends Controller
{
    public function resumo()
    {
        $storeId = CurrentStore::id();

        $data = Cache::tags(['store:' . $storeId])->remember('painel.resumo', 60, function () {
            $totalVendas = Sale::count();
            $totalReceita = (float) Sale::sum('total');
            $estoqueBaixo = Product::where('stock', '<', 5)->count();
            $ultimasVendas = Sale::latest()->take(5)->get();

            return [
                'total_vendas' => $totalVendas,
                'total_receita' => $totalReceita,
                'estoque_baixo' => $estoqueBaixo,
                'ultimas_vendas' => $ultimasVendas,
            ];
        });

        return response()->json($data);
    }
}