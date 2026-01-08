@extends('layouts.public')

@section('content')
    <div class="max-w-4xl mx-auto">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <a href="{{ route('news.index') }}" class="text-indigo-600 hover:text-indigo-900 mb-4 inline-block">
                        ← Back to News
                    </a>

                    <h1 class="text-3xl font-bold mb-4">{{ $news->title }}</h1>
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                        <p class="text-sm text-gray-600">{{ $news->published_at->format('F j, Y') }}</p>
                        <div class="flex items-center gap-3">
                            <span class="text-sm text-gray-600 flex items-center gap-1">
                                <svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd" />
                                </svg>
                                {{ $news->liked_by_users_count }} {{ Str::plural('like', $news->liked_by_users_count) }}
                            </span>
                            
                            @auth
                                @if($isLiked)
                                    <form action="{{ route('news.unlike', $news) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center px-3 py-1.5 border border-red-300 rounded-md text-sm font-medium text-red-700 bg-white hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors">
                                            Unlike
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('news.like', $news) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center px-3 py-1.5 border border-indigo-300 rounded-md text-sm font-medium text-indigo-700 bg-white hover:bg-indigo-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                                            Like
                                        </button>
                                    </form>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="inline-flex items-center px-3 py-1.5 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                                    Login to like
                                </a>
                            @endauth
                        </div>
                    </div>

                    @if($news->image_path)
                        <img src="{{ asset('storage/' . $news->image_path) }}" alt="{{ $news->title }}" class="w-full h-auto rounded-lg mb-6">
                    @endif

                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="prose max-w-none">
                        <p class="whitespace-pre-wrap">{{ $news->content }}</p>
                    </div>
                </div>
            </div>
        </div>
@endsection

