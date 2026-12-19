<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'role' => ['nullable', 'in:customer,admin'],
        ]);

        $users = User::query()
            ->select('id', 'name', 'role', 'created_at')
            ->when($validated['role'] ?? null, fn ($q, $role) => $q->where('role', $role))
            ->latest('id')
            ->limit(50)
            ->get();

        return response()->json([
            'status' => 'success',
            'total' => $users->count(),
            'data' => $users,
        ]);
    }
}
