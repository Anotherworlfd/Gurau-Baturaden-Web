<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/users', function () {
    return response()->json([
        'status' => 'success',
        'data' => User::select('id', 'name', 'email', 'phone', 'role', 'created_at')->latest()->get(),
    ]);
});

Route::get('/users/{user}', function (User $user) {
    return response()->json([
        'status' => 'success',
        'data' => $user->only(['id', 'name', 'email', 'phone', 'role', 'created_at']),
    ]);
});
