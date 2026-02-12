<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Support\CurrentStore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ClientesController extends Controller
{
    public function listar()
    {
        $storeId = CurrentStore::id();
        $page = request()->integer('page', 1);

        $data = Cache::tags(['store:' . $storeId])->remember("clientes.list.page.{$page}", 60, function () {
            return Customer::latest()->paginate(20);
        });

        return response()->json($data);
    }

    public function criar(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
        ]);

        $customer = Customer::create($data);

        Cache::tags(['store:' . CurrentStore::id()])->flush();

        return response()->json($customer, 201);
    }
}
