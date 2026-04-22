<?php

use App\Http\Controllers\auth\AuthController;
use Illuminate\Support\Facades\Route;



Route::get('/{any}',function() {
    return view('app'); //aqui indicamos que cualquier ruta que nos manden la redirija a la vista app para poder montar la app de vue
})->where('any','.*');


