<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\Sales\CreateSaleAction;
use App\Http\Controllers\Controller;
use App\Jobs\ExportSalesReportJob;
use App\Models\Sale;
use App\Support\CurrentStore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class VendasController extends Controller
{
    public function listar()
    {
        $storeId = CurrentStore::id();
        $page = request()->integer('page', 1);

        $data = Cache::tags(['store:' . $storeId])->remember("vendas.list.page.{$page}", 60, function () {
            return Sale::with(['items', 'customer', 'user'])->latest()->paginate(20);
        });

        return response()->json($data);
    }

    public function criar(Request $request, CreateSaleAction $action)
    {
        $payload = $request->validate([
            'customer_id' => ['nullable', 'integer'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'items.*.unit_price' => ['nullable', 'numeric', 'min:0'],
        ]);

        $sale = $action->execute($request->user(), $payload);

        Cache::tags(['store:' . CurrentStore::id()])->flush();

        return response()->json($sale->load(['items', 'customer', 'user']), 201);
    }

    public function exportar(Request $request)
    {
        $user = $request->user();

        ExportSalesReportJob::dispatch($user->store_id, $user->id);

        return response()->json(['message' => 'Relatorio solicitado'], 202);
    }
}
