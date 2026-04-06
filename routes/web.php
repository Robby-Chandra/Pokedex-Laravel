<?php

use App\Http\Controllers\PokemonController;
use Illuminate\Support\Facades\Route;


// show home page
Route::get('/', [PokemonController::class, 'index']);

// show html form
Route::get('/pokemon/create', [PokemonController::class, 'create']);

// catches the submitted form data and saves it
Route::post('/pokemon', [PokemonController::class, 'store']);

// delete specific data
Route::delete('/pokemon/{id}', [PokemonController::class, 'destroy']);

// show edit form for specific data
Route::get('/pokemon/{id}/edit', [PokemonController::class, 'edit']);

// catches the edited data and update the db
Route::put('/pokemon/{id}', [PokemonController::class, 'update']);