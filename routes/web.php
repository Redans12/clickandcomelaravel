<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\Restaurante;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/', function () {

    $paraEstaNoche = Restaurante::where('activo', true)
                                  ->orderBy('id_restaurante', 'asc')
                                  ->limit(5)
                                  ->get();

    $recomendados = Restaurante::where('activo', true)
                                  ->orderBy('id_restaurante', 'asc')
                                  ->skip(5)
                                  ->limit(5)
                                  ->get();

    $masRestaurantes = Restaurante::where('activo', true)
                                  ->orderBy('id_restaurante', 'asc')
                                  ->skip(10)
                                  ->limit(5)  
                                  ->get();

    return view('index', [
        'restaurantesRecomendados' => $recomendados,
        'restaurantesParaNoche' => $paraEstaNoche,
        'masRestaurantes' => $masRestaurantes
    ]);

})->name('index');


Route::get('/restaurantes/{restaurante}', function (App\Models\Restaurante $restaurante) {
    return "Estás viendo la página de: " . $restaurante->nombre;
})->name('restaurantes.show');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
