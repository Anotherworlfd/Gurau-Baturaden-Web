<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $items = $request->user()
            ->cartItems()
            ->with('product')
            ->latest()
            ->get();

        $selectedItems = $items->where('is_selected', true);
        $selectedSubtotal = $selectedItems->sum(fn (CartItem $item): int => $item->subtotal());
        $allSelected = $items->isNotEmpty() && $items->every(fn (CartItem $item): bool => $item->is_selected);

        return view('customer.cart', [
            'items' => $items,
            'selectedCount' => $selectedItems->count(),
            'selectedSubtotal' => $selectedSubtotal,
            'allSelected' => $allSelected,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:200'],
            'visit_date' => ['nullable', 'date'],
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $quantity = (int) ($validated['quantity'] ?? 1);

        $item = CartItem::where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->first();

        if ($item) {
            $item->update([
                'quantity' => $item->quantity + $quantity,
                'is_selected' => true,
            ]);
        } else {
            CartItem::create([
                'user_id' => $request->user()->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'visit_date' => $validated['visit_date'] ?? now()->addDays(3)->toDateString(),
                'is_selected' => true,
            ]);
        }

        return back()->with('success', "{$product->name} berhasil ditambahkan ke keranjang.");
    }

    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        abort_unless($cartItem->user_id === $request->user()->id, 403);

        if ($request->has('toggle_select')) {
            $cartItem->update(['is_selected' => ! $cartItem->is_selected]);

            return redirect()->route('cart.index');
        }

        $action = $request->input('action');

        if ($action === 'increment') {
            $cartItem->increment('quantity');
        } elseif ($action === 'decrement' && $cartItem->quantity > 1) {
            $cartItem->decrement('quantity');
        } elseif ($request->filled('quantity')) {
            $qty = max(1, min(200, (int) $request->input('quantity')));
            $cartItem->update(['quantity' => $qty]);
        }

        return redirect()->route('cart.index');
    }

    public function toggleAll(Request $request): RedirectResponse
    {
        $selectAll = $request->boolean('select_all');

        $request->user()->cartItems()->update([
            'is_selected' => $selectAll,
        ]);

        return redirect()->route('cart.index');
    }

    public function destroy(Request $request, CartItem $cartItem): RedirectResponse
    {
        abort_unless($cartItem->user_id === $request->user()->id, 403);
        $cartItem->delete();

        return redirect()->route('cart.index')->with('success', 'Produk dihapus dari keranjang.');
    }
}
