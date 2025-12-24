<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        $news = News::orderBy('published_at', 'desc')->get();

        return view('news.index', compact('news'));
    }

    public function show(News $news): View
    {
        return view('news.show', compact('news'));
    }
}
