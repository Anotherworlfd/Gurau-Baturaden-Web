<?php

use App\Http\Controllers\Api\KatalogApiController;
use Illuminate\Support\Facades\Route;

Route::get('/products', [KatalogApiController::class, 'products']);
