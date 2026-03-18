<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticolController;

Route::get('/', function () {
    return redirect()->route('articole.index');
});

// Aceasta este linia care lipsește din lista ta:
Route::resource('articole', ArticolController::class);