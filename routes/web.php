<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpresaController;

Route::get('/', function () {
    return redirect()->route('empresas.index'); // Redirige al listado de empresas
});

Route::resource('empresas', EmpresaController::class);
