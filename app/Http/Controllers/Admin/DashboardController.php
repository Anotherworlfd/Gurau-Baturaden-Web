<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalOrders = Order::count();
        $pendingVerificationCount = Order::where('status', Order::STATUS_MENUNGGU_VERIFIKASI)->count();
        $pendingVerificationAmount = (int) Order::where('status', Order::STATUS_MENUNGGU_VERIFIKASI)->sum('paid_amount');
        $totalRevenue = (int) Order::whereIn('status', [Order::STATUS_DIKONFIRMASI, Order::STATUS_SELESAI])->sum('paid_amount');
        $qrisPendingCount = Order::where('status', Order::STATUS_MENUNGGU_VERIFIKASI)
            ->where('payment_method', Order::METHOD_QRIS)
            ->count();

        $recentOrders = Order::with('items')
            ->latest()
            ->take(8)
            ->get();

        $gazebos = Product::category(Product::CATEGORY_SEWA_TEMPAT)
            ->orderBy('sort_order')
            ->get();

        return view('admin.dashboard', [
            'totalOrders' => $totalOrders,
            'pendingVerificationCount' => $pendingVerificationCount,
            'pendingVerificationAmount' => $pendingVerificationAmount,
            'totalRevenue' => $totalRevenue,
            'qrisPendingCount' => $qrisPendingCount,
            'recentOrders' => $recentOrders,
            'gazebos' => $gazebos,
        ]);
    }

    public function orders(Request $request): View
    {
        $status = (string) $request->query('status', 'semua');
        $search = trim((string) $request->query('q', ''));

        $orders = Order::with('items')
            ->when($status !== 'semua', fn ($query) => $query->where('status', $status))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('order_code', 'like', "%{$search}%")
                        ->orWhere('booking_code', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%")
                        ->orWhere('customer_phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders', [
            'orders' => $orders,
            'status' => $status,
            'search' => $search,
        ]);
    }

    public function payments(Request $request): View
    {
        $method = (string) $request->query('method', 'semua');
        $status = (string) $request->query('status', 'semua');
        $search = trim((string) $request->query('q', ''));

        $orders = Order::with('items', 'verifier')
            ->when($method !== 'semua', fn ($query) => $query->where('payment_method', $method))
            ->when($status !== 'semua', fn ($query) => $query->where('status', $status))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('order_code', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $pendingCount = Order::where('status', Order::STATUS_MENUNGGU_VERIFIKASI)->count();
        $pendingAmount = (int) Order::where('status', Order::STATUS_MENUNGGU_VERIFIKASI)->sum('paid_amount');
        $confirmedRevenue = (int) Order::whereIn('status', [Order::STATUS_DIKONFIRMASI, Order::STATUS_SELESAI])->sum('paid_amount');
        $qrisPending = Order::where('status', Order::STATUS_MENUNGGU_VERIFIKASI)
            ->where('payment_method', Order::METHOD_QRIS)
            ->count();

        return view('admin.payments', [
            'orders' => $orders,
            'method' => $method,
            'status' => $status,
            'search' => $search,
            'pendingCount' => $pendingCount,
            'pendingAmount' => $pendingAmount,
            'confirmedRevenue' => $confirmedRevenue,
            'qrisPending' => $qrisPending,
        ]);
    }

    public function showVerification(Order $order): View
    {
        $order->load('items.product', 'user', 'verifier');

        return view('admin.verify-payment', [
            'order' => $order,
        ]);
    }

    public function approvePayment(Request $request, Order $order): RedirectResponse
    {
        $request->validate([
            'confirmed_check' => ['accepted'],
        ], [
            'confirmed_check.accepted' => 'Centang pernyataan pencocokan bukti dan mutasi terlebih dahulu.',
        ]);

        $approvedOrder = DB::transaction(function () use ($request, $order): ?Order {
            $locked = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($locked->status === Order::STATUS_DIBATALKAN) {
                return null;
            }

            $locked->update([
                'booking_code' => $locked->booking_code ?: Order::generateBookingCode(),
                'status' => Order::STATUS_DIKONFIRMASI,
                'paid_amount' => $locked->paid_amount > 0 ? $locked->paid_amount : $locked->payableAmount(),
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
                'rejection_note' => null,
            ]);

            return $locked->fresh();
        });

        if (! $approvedOrder) {
            return redirect()->route('admin.payments.verify', $order)
                ->with('error', 'Pesanan yang sudah dibatalkan tidak dapat diverifikasi.');
        }

        return redirect()->route('admin.payments.verify', $approvedOrder)
            ->with('success', "Pembayaran disetujui! Kode booking {$approvedOrder->booking_code} telah diterbitkan.");
    }

    public function rejectPayment(Request $request, Order $order): RedirectResponse
    {
        if ($order->status === Order::STATUS_DIBATALKAN) {
            return redirect()->route('admin.payments.verify', $order)
                ->with('error', 'Pesanan sudah dibatalkan.');
        }

        $validated = $request->validate([
            'rejection_note' => ['required', 'string', 'max:500'],
        ], [
            'rejection_note.required' => 'Tuliskan alasan permintaan unggah ulang bukti pembayaran.',
        ]);

        $order->update([
            'status' => Order::STATUS_PERLU_PERBAIKAN,
            'rejection_note' => $validated['rejection_note'],
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
        ]);

        return redirect()->route('admin.payments.verify', $order)
            ->with('success', 'Permintaan unggah ulang bukti telah dikirim ke pelanggan.');
    }

    public function cancelOrder(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'cancellation_note' => ['nullable', 'string', 'max:500'],
        ]);

        $note = trim((string) ($validated['cancellation_note'] ?? ''));

        DB::transaction(function () use ($request, $order, $note): void {
            $locked = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            $locked->update([
                'status' => Order::STATUS_DIBATALKAN,
                'booking_code' => null,
                'rejection_note' => $note !== '' ? $note : 'Pesanan dibatalkan oleh admin Gurau Baturraden.',
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
            ]);
        });

        return redirect()->route('admin.payments.verify', $order)
            ->with('success', "Pesanan #{$order->order_code} berhasil dibatalkan.");
    }

    public function products(Request $request): View
    {
        $category = (string) $request->query('category', 'semua');

        $products = Product::query()
            ->when($category !== 'semua', fn ($query) => $query->where('category', $category))
            ->orderBy('sort_order')
            ->get();

        return view('admin.products', [
            'products' => $products,
            'category' => $category,
        ]);
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:tiket,paket_wisata,sewa_tempat'],
            'price' => ['required', 'integer', 'min:1000'],
            'unit_label' => ['required', 'string', 'max:30'],
            'capacity' => ['nullable', 'string', 'max:50'],
            'short_description' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string'],
        ]);

        $defaultImage = match ($validated['category']) {
            Product::CATEGORY_TIKET => 'images/gurau/hero-gurau.png',
            Product::CATEGORY_SEWA_TEMPAT => 'images/gurau/gazebo-kecil.png',
            default => 'images/gurau/paket-outbound.png',
        };

        Product::create([
            'slug' => Str::slug($validated['name']).'-'.Str::lower(Str::random(4)),
            'category' => $validated['category'],
            'name' => $validated['name'],
            'price' => $validated['price'],
            'unit_label' => $validated['unit_label'],
            'capacity' => $validated['capacity'] ?? null,
            'rating' => 4.8,
            'short_description' => $validated['short_description'] ?? Str::limit($validated['description'], 100),
            'description' => $validated['description'],
            'includes' => [
                ['icon' => 'trees', 'label' => 'Area wisata'],
                ['icon' => 'users', 'label' => 'Fasilitas Gurau'],
            ],
            'image_path' => $defaultImage,
            'is_popular' => false,
            'is_active' => true,
            'sort_order' => Product::max('sort_order') + 1,
        ]);

        return redirect()->route('admin.products')
            ->with('success', 'Paket/layanan baru berhasil ditambahkan.');
    }

    public function updateProduct(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:1000'],
            'capacity' => ['nullable', 'string', 'max:50'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $product->update([
            'name' => $validated['name'],
            'price' => $validated['price'],
            'capacity' => $validated['capacity'] ?? $product->capacity,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.products')
            ->with('success', "Data {$product->name} berhasil diperbarui.");
    }

    public function toggleAvailability(Product $product): RedirectResponse
    {
        $product->update([
            'is_active' => ! $product->is_active,
        ]);

        $statusText = $product->is_active ? 'Tersedia' : 'Tidak Tersedia';

        return back()->with('success', "Status {$product->name} diubah menjadi {$statusText}.");
    }

    public function destroyProduct(Product $product): RedirectResponse
    {
        $name = $product->name;

        if ($product->orderItems()->exists()) {
            $product->update(['is_active' => false]);

            return redirect()->route('admin.products')
                ->with('success', "Produk {$name} sudah memiliki riwayat pesanan sehingga dinonaktifkan (Tidak Tersedia).");
        }

        $product->delete();

        return redirect()->route('admin.products')
            ->with('success', "Produk {$name} berhasil dihapus.");
    }
}
