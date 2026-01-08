<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class NewsLikeController extends Controller
{
    public function store(News $news): RedirectResponse
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to like articles.');
        }

        $user = auth()->user();
        
        // Check if user already liked this news article
        if (!$user->likedNews()->where('news_id', $news->id)->exists()) {
            $user->likedNews()->attach($news->id);
        }

        return redirect()->back()->with('success', 'Article liked successfully.');
    }

    public function destroy(News $news): RedirectResponse
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to unlike articles.');
        }

        $user = auth()->user();
        
        // Detach the like
        $user->likedNews()->detach($news->id);

        return redirect()->back()->with('success', 'Article unliked successfully.');
    }
}
