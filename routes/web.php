<?php

use App\Http\Controllers\ProfileController;
use FontLib\Table\Type\name;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnimeController;
use App\Http\Controllers\GeraTokenController;
// Certifique-se de importar o controlador correto para logout, se necessário
use App\Http\Controllers\Auth\AuthenticatedSessionController;




require __DIR__.'/auth.php'; // Rotas de autenticação padrão do Laravel
Route::get('/valida_mail/{codigo}', [GeraTokenController::class,'validar_email'])->name('valida_mail');
