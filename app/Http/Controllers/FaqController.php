<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = (string) $request->query('kategori', 'semua');

        $faqs = Faq::with('user')
            ->when(in_array($category, ['umum', 'tiket', 'paket', 'gazebo'], true), fn ($q) => $q->where('category', $category))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('question', 'like', "%{$search}%")
                        ->orWhere('answer', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('customer.faq', [
            'faqs' => $faqs,
            'search' => $search,
            'category' => $category,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'in:umum,tiket,paket,gazebo'],
            'question' => ['required', 'string', 'min:5', 'max:255'],
            'answer' => ['nullable', 'string', 'max:2000'],
        ], [
            'question.required' => 'Pertanyaan wajib diisi.',
            'question.min' => 'Pertanyaan minimal 5 karakter.',
        ]);

        Faq::create([
            'user_id' => $request->user()->id,
            'category' => $validated['category'],
            'question' => $validated['question'],
            'answer' => $request->user()->isAdmin() ? ($validated['answer'] ?? null) : null,
        ]);

        return redirect()->route('faq.index')->with('success', 'Pertanyaan FAQ berhasil ditambahkan.');
    }

    public function update(Request $request, Faq $faq): RedirectResponse
    {
        $user = $request->user();
        abort_unless($faq->user_id === $user->id || $user->isAdmin(), 403);

        $validated = $request->validate([
            'category' => ['required', 'in:umum,tiket,paket,gazebo'],
            'question' => ['required', 'string', 'min:5', 'max:255'],
            'answer' => ['nullable', 'string', 'max:2000'],
        ], [
            'question.required' => 'Pertanyaan wajib diisi.',
            'question.min' => 'Pertanyaan minimal 5 karakter.',
        ]);

        $data = [
            'category' => $validated['category'],
            'question' => $validated['question'],
        ];

        if ($user->isAdmin()) {
            $data['answer'] = $validated['answer'] ?? null;
        }

        $faq->update($data);

        return redirect()->route('faq.index')->with('success', 'FAQ berhasil diperbarui.');
    }

    public function destroy(Request $request, Faq $faq): RedirectResponse
    {
        $user = $request->user();
        abort_unless($faq->user_id === $user->id || $user->isAdmin(), 403);

        $faq->delete();

        return redirect()->route('faq.index')->with('success', 'FAQ berhasil dihapus.');
    }
}

