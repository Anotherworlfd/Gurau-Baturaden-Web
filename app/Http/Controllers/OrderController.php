<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $filter = (string) $request->query('status', 'semua');

        $query = $request->user()
            ->orders()
            ->with('items.product')
            ->latest();

        if ($filter === 'belum_bayar') {
            $query->whereIn('status', [
                Order::STATUS_MENUNGGU_PEMBAYARAN,
                Order::STATUS_PERLU_PERBAIKAN,
            ]);
        } elseif ($filter === 'diproses') {
            $query->where('status', Order::STATUS_MENUNGGU_VERIFIKASI);
        } elseif ($filter === 'selesai') {
            $query->whereIn('status', [
                Order::STATUS_DIKONFIRMASI,
                Order::STATUS_SELESAI,
            ]);
        }

        return view('customer.orders', [
            'orders' => $query->get(),
            'filter' => $filter,
        ]);
    }

    public function create(Request $request, Product $product): View
    {
        abort_unless($product->is_active, 404);

        return view('customer.checkout', [
            'mode' => 'single',
            'product' => $product,
            'cartItems' => collect(),
            'quantity' => max(1, (int) $request->query('qty', 1)),
            'visitDate' => (string) $request->query('date', now()->addDays(2)->toDateString()),
            'user' => $request->user(),
        ]);
    }

    public function createFromCart(Request $request): View|RedirectResponse
    {
        $cartItems = $request->user()
            ->cartItems()
            ->with('product')
            ->where('is_selected', true)
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Pilih minimal satu produk di keranjang untuk melanjutkan pemesanan.');
        }

        return view('customer.checkout', [
            'mode' => 'cart',
            'product' => null,
            'cartItems' => $cartItems,
            'quantity' => 1,
            'visitDate' => now()->addDays(2)->toDateString(),
            'user' => $request->user(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'mode' => ['required', 'in:single,cart'],
            'product_id' => ['required_if:mode,single', 'nullable', 'exists:products,id'],
            'quantity' => ['required_if:mode,single', 'nullable', 'integer', 'min:1', 'max:500'],
            'visit_date' => ['required', 'date', 'after_or_equal:today'],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'payment_method' => ['required', 'in:qris,bank_transfer'],
            'payment_scheme' => ['nullable', 'in:full,dp_50'],
        ], [
            'visit_date.required' => 'Tanggal kunjungan wajib dipilih.',
            'visit_date.after_or_equal' => 'Tanggal kunjungan tidak boleh di masa lalu.',
            'customer_name.required' => 'Nama lengkap pemesan wajib diisi.',
            'customer_phone.required' => 'Nomor WhatsApp/Telepon wajib diisi.',
        ]);

        $user = $request->user();
        $lineItems = [];

        if ($validated['mode'] === 'single') {
            $product = Product::findOrFail($validated['product_id']);
            $qty = (int) $validated['quantity'];
            $lineItems[] = [
                'product' => $product,
                'quantity' => $qty,
                'subtotal' => $product->price * $qty,
            ];
        } else {
            $cartItems = $user->cartItems()
                ->with('product')
                ->where('is_selected', true)
                ->get();

            if ($cartItems->isEmpty()) {
                return redirect()->route('cart.index')
                    ->with('error', 'Tidak ada item terpilih di keranjang.');
            }

            foreach ($cartItems as $cartItem) {
                if ($cartItem->product) {
                    $lineItems[] = [
                        'product' => $cartItem->product,
                        'quantity' => $cartItem->quantity,
                        'subtotal' => $cartItem->subtotal(),
                    ];
                }
            }
        }

        foreach ($lineItems as $item) {
            if (! $item['product']->is_active) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'visit_date' => "{$item['product']->name} sedang tidak tersedia.",
                    ]);
            }
        }

        $subtotal = collect($lineItems)->sum('subtotal');
        $adminFee = 1000;
        $totalAmount = $subtotal + $adminFee;
        $paymentScheme = $validated['payment_scheme'] ?? 'full';

        $order = DB::transaction(function () use ($user, $validated, $lineItems, $subtotal, $adminFee, $totalAmount, $paymentScheme): Order {
            $order = Order::create([
                'order_code' => Order::generateOrderCode(),
                'user_id' => $user->id,
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'visit_date' => $validated['visit_date'],
                'notes' => $validated['notes'] ?? null,
                'subtotal' => $subtotal,
                'admin_fee' => $adminFee,
                'total_amount' => $totalAmount,
                'payment_scheme' => $paymentScheme,
                'paid_amount' => 0,
                'payment_method' => $validated['payment_method'],
                'status' => Order::STATUS_MENUNGGU_PEMBAYARAN,
                'payment_deadline' => now()->addHours(2),
            ]);

            foreach ($lineItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product']->id,
                    'product_name' => $item['product']->name,
                    'unit_price' => $item['product']->price,
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            if ($validated['mode'] === 'cart') {
                CartItem::where('user_id', $user->id)
                    ->where('is_selected', true)
                    ->delete();
            }

            return $order;
        });

        return redirect()->route('orders.pay', $order);
    }

    public function show(Request $request, Order $order): View
    {
        $this->authorizeOrder($request, $order);
        $order->load('items.product', 'verifier');

        return view('customer.order-detail', [
            'order' => $order,
        ]);
    }

    public function pay(Request $request, Order $order): View|RedirectResponse
    {
        $this->authorizeOrder($request, $order);
        $order->load('items.product');

        if (in_array($order->status, [
            Order::STATUS_DIKONFIRMASI,
            Order::STATUS_SELESAI,
            Order::STATUS_DIBATALKAN,
        ], true)) {
            return redirect()->route('orders.show', $order);
        }

        return view('customer.payment', [
            'order' => $order,
        ]);
    }

    public function switchPaymentMethod(Request $request, Order $order): RedirectResponse
    {
        $this->authorizeOrder($request, $order);

        $validated = $request->validate([
            'payment_method' => ['required', 'in:qris,bank_transfer'],
        ]);

        if (in_array($order->status, [Order::STATUS_MENUNGGU_PEMBAYARAN, Order::STATUS_PERLU_PERBAIKAN], true)) {
            $order->update(['payment_method' => $validated['payment_method']]);
        }

        return redirect()->route('orders.pay', $order)
            ->with('success', 'Metode pembayaran berhasil diubah.');
    }

    public function uploadProof(Request $request, Order $order): RedirectResponse
    {
        $this->authorizeOrder($request, $order);

        if ($order->status === Order::STATUS_DIBATALKAN) {
            return redirect()->route('orders.show', $order)
                ->with('error', 'Pesanan ini telah dibatalkan oleh admin dan tidak dapat dibayar.');
        }

        $request->validate([
            'payment_proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'payment_proof.required' => 'Pilih foto bukti pembayaran terlebih dahulu.',
            'payment_proof.image' => 'File bukti harus berupa gambar (JPG / PNG).',
            'payment_proof.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        $path = $request->file('payment_proof')->store('payment-proofs', 'public');

        $order->update([
            'payment_proof_path' => $path,
            'payment_proof_uploaded_at' => now(),
            'paid_amount' => $order->payableAmount(),
            'status' => Order::STATUS_MENUNGGU_VERIFIKASI,
            'rejection_note' => null,
        ]);

        return redirect()->route('orders.show', $order)
            ->with('success', 'Bukti pembayaran berhasil dikirim. Menunggu verifikasi admin.');
    }

    public function ticket(Request $request, Order $order): View|RedirectResponse
    {
        $this->authorizeOrder($request, $order);
        $order->load('items.product');

        if (! $order->booking_code) {
            return redirect()->route('orders.show', $order)
                ->with('error', 'Kode booking akan terbit setelah pembayaran dikonfirmasi admin.');
        }

        return view('customer.ticket', [
            'order' => $order,
        ]);
    }

    private function authorizeOrder(Request $request, Order $order): void
    {
        $user = $request->user();
        abort_unless($user && ($order->user_id === $user->id || $user->isAdmin()), 403);
    }
}
