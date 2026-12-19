<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['nullable', 'in:menunggu_pembayaran,menunggu_verifikasi,perlu_perbaikan,dikonfirmasi,dibatalkan'],
        ]);

        $orders = Order::with('items')
            ->select('id', 'order_code', 'visit_date', 'payment_method', 'payment_scheme', 'total_amount', 'paid_amount', 'status', 'created_at')
            ->when($validated['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->latest('id')
            ->limit(50)
            ->get();

        return response()->json([
            'status' => 'success',
            'total' => $orders->count(),
            'data' => $orders,
        ]);
    }
}