<?php

use App\Http\Controllers\Api\V1\AutenticacaoController;
use App\Http\Controllers\Api\V1\ClientesController;
use App\Http\Controllers\Api\V1\LojasController;
use App\Http\Controllers\Api\V1\PainelController;
use App\Http\Controllers\Api\V1\ProdutosController;
use App\Http\Controllers\Api\V1\VendasController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/lojas', [LojasController::class, 'criar']);
    Route::post('/entrar', [AutenticacaoController::class, 'entrar']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/lojas', [LojasController::class, 'listar'])->middleware('super_admin');
        Route::get('/painel', [PainelController::class, 'resumo']);

        Route::get('/vendas', [VendasController::class, 'listar'])->middleware('role:Admin|Vendedor');
        Route::post('/vendas', [VendasController::class, 'criar'])->middleware('role:Admin|Vendedor');
        Route::post('/relatorios/vendas', [VendasController::class, 'exportar'])->middleware('role:Admin|Vendedor');

        Route::get('/clientes', [ClientesController::class, 'listar'])->middleware('role:Admin|Vendedor');
        Route::post('/clientes', [ClientesController::class, 'criar'])->middleware('role:Admin|Vendedor');

        Route::get('/produtos', [ProdutosController::class, 'listar'])->middleware('role:Admin');
        Route::post('/produtos', [ProdutosController::class, 'criar'])->middleware('role:Admin');
    });
});
