<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $popularProducts = Product::query()
            ->where('is_popular', true)
            ->orderBy('sort_order')
            ->take(4)
            ->get();

        $tiketMasuk = Product::category(Product::CATEGORY_TIKET)
            ->orderBy('sort_order')
            ->first();

        $reviews = Review::latest()->take(6)->get();

        return view('customer.home', [
            'popularProducts' => $popularProducts,
            'tiketMasuk' => $tiketMasuk,
            'reviews' => $reviews,
        ]);
    }

    public function paketWisata(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $products = Product::category(Product::CATEGORY_PAKET_WISATA)
            ->orderBy('sort_order')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->get();

        return view('customer.paket-wisata', [
            'products' => $products,
            'search' => $search,
        ]);
    }

    public function sewaTempat(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $products = Product::category(Product::CATEGORY_SEWA_TEMPAT)
            ->orderBy('sort_order')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('short_description', 'like', "%{$search}%")
                        ->orWhere('capacity', 'like', "%{$search}%");
                });
            })
            ->get();

        return view('customer.sewa-tempat', [
            'products' => $products,
            'search' => $search,
        ]);
    }

    public function semuaPaket(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = (string) $request->query('kategori', 'semua');

        $products = Product::query()
            ->orderBy('sort_order')
            ->when(in_array($category, [
                Product::CATEGORY_TIKET,
                Product::CATEGORY_PAKET_WISATA,
                Product::CATEGORY_SEWA_TEMPAT,
            ], true), fn ($query) => $query->where('category', $category))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('short_description', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('capacity', 'like', "%{$search}%");
                });
            })
            ->get();

        return view('customer.semua-paket', [
            'products' => $products,
            'search' => $search,
            'category' => $category,
        ]);
    }

    public function showProduct(Product $product): View
    {
        abort_unless($product->is_active, 404);

        return view('customer.product-detail', [
            'product' => $product,
        ]);
    }

    public function tiketMasuk(): View
    {
        $product = Product::active()
            ->category(Product::CATEGORY_TIKET)
            ->firstOrFail();

        return view('customer.product-detail', [
            'product' => $product,
        ]);
    }
}
