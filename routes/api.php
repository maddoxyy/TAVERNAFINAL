<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GeraTokenController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\ProdutoController;
use App\Http\Middleware\Api_Auth;
use App\Http\Controllers\CarrinhoController;

//
Route::post('/registrar', [GeraTokenController::class, 'gerauser']);

Route::post('/pdf', [ProdutoController::class, 'vem_pdf']);
Route::post('/login', [GeraTokenController::class, 'store']);
Route::get('/validar-email/{codigo}', [GeraTokenController::class, 'validar_email']);

  Route::apiResource('produtos', ProdutoController::class);
  Route::apiResource('catalogos', CatalogoController::class);
      // Produtos acessíveis publicamente
    Route::get('/retorna_produtos',[ProdutoController::class,'retorna_produtos']);

    // CRUD catálogo/produtos públicos
  Route::prefix('carrinho')->group(function () {
    Route::get('/', [CarrinhoController::class, 'index']);
    Route::get('/contagem', [CarrinhoController::class, 'contagem']);
    Route::post('/adicionar', [CarrinhoController::class, 'adicionar']);
    Route::put('/atualizar', [CarrinhoController::class, 'atualizarQuantidade']);
    Route::delete('/remover/{produtoId}', [CarrinhoController::class, 'remover']);
    Route::delete('/limpar', [CarrinhoController::class, 'limpar']);
});


    // Buscar produtos por catálogo
    Route::get('catalogos/{id}/produtos', [ProdutoController::class, 'porCatalogo']);

Route::middleware([Api_Auth::class])->group(function() {

  Route::post('/carrinho/calcular', [CarrinhoController::class, 'calcularTotais']);


   // Route::apiResource('/user', [GeraTokenController::class]);


    Route::get('/user', [GeraTokenController::class,'getUser']);

});

