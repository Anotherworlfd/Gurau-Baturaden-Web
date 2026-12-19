<?php

use App\Http\Controllers\Api\AdminApiController;
use Illuminate\Support\Facades\Route;

Route::get('/admin/summary', [AdminApiController::class, 'summary']);
