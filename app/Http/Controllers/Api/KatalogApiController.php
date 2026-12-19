<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class KatalogApiController extends Controller
{
    public function products(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kategori' => ['nullable', 'in:tiket_masuk,paket_wisata,sewa_tempat'],
        ]);

        $products = Product::query()
            ->when($validated['kategori'] ?? null, fn ($q, $cat) => $q->where('category', $cat))
            ->orderBy('sort_order')
            ->limit(50)
            ->get();

        return response()->json([
            'status' => 'success',
            'total' => $products->count(),
            'data' => $products,
        ]);
    }
}
