<?php

namespace App\Http\Controllers;

use App\Models\FaqCategory;
use App\Models\FaqSuggestion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(): View
    {
        $categories = FaqCategory::with('items')->orderBy('name')->get();

        return view('faq.index', compact('categories'));
    }

    public function suggest(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'question' => ['required', 'string', 'max:500'],
        ]);

        FaqSuggestion::create($validated);

        return redirect()->route('faq.index')
            ->with('success', 'Thank you! Your question has been submitted for review.');
    }
}
