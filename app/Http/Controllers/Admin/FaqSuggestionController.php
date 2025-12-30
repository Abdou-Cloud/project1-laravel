<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FaqCategory;
use App\Models\FaqItem;
use App\Models\FaqSuggestion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqSuggestionController extends Controller
{
    public function index(): View
    {
        $suggestions = FaqSuggestion::where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.faq.suggestions.index', compact('suggestions'));
    }

    public function approve(Request $request, FaqSuggestion $faqSuggestion): RedirectResponse
    {
        $validated = $request->validate([
            'faq_category_id' => ['required', 'exists:faq_categories,id'],
            'answer' => ['required', 'string'],
        ]);

        FaqItem::create([
            'faq_category_id' => $validated['faq_category_id'],
            'question' => $faqSuggestion->question,
            'answer' => $validated['answer'],
        ]);

        $faqSuggestion->update([
            'status' => 'approved',
            'faq_category_id' => $validated['faq_category_id'],
            'approved_at' => now(),
        ]);

        return redirect()->route('admin.faq-suggestions.index')
            ->with('success', 'Suggestion approved and FAQ item created.');
    }

    public function reject(FaqSuggestion $faqSuggestion): RedirectResponse
    {
        $faqSuggestion->update([
            'status' => 'rejected',
        ]);

        return redirect()->route('admin.faq-suggestions.index')
            ->with('success', 'Suggestion rejected.');
    }
}
