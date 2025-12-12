<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubscriptionController;

// Ruta principal: Muestra la tabla
Route::get('/', [SubscriptionController::class, 'index']);

// Ruta AJAX: Procesa el cobro
Route::post('/cobrar-suscripcion', [SubscriptionController::class, 'cobrar'])->name('subscription.charge');