<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CoffeeShopController;

Route::post('/guardar_orden', [CoffeeShopController::class, 'guardar_orden']);

