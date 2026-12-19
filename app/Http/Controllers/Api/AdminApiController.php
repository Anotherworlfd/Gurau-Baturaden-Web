<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;

class AdminApiController extends Controller
{
    public function summary(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => [
                'total_orders' => Order::count(),
                'pending_verification' => Order::where('status', Order::STATUS_MENUNGGU_VERIFIKASI)->count(),
                'confirmed_orders' => Order::where('status', Order::STATUS_DIKONFIRMASI)->count(),
                'total_revenue' => (int) Order::where('status', Order::STATUS_DIKONFIRMASI)->sum('paid_amount'),
                'total_products' => Product::count(),
                'active_products' => Product::where('is_active', true)->count(),
            ],
        ]);
    }
}
