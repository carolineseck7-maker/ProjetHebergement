<?php

use App\Http\Controllers\FormationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FormationController::class, 'index'])->name('accueil');

Route::get('/formation/{slug}', [FormationController::class, 'show'])->name('formation');
