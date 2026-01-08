<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        $news = News::withCount('likedByUsers')
            ->orderBy('published_at', 'desc')
            ->get();

        return view('news.index', compact('news'));
    }

    public function show(News $news): View
    {
        $news->loadCount('likedByUsers');
        
        $isLiked = false;
        if (auth()->check()) {
            $isLiked = auth()->user()->likedNews()->where('news_id', $news->id)->exists();
        }

        return view('news.show', compact('news', 'isLiked'));
    }
}
