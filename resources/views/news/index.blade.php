@extends('layouts.public')

@section('content')
    <h1 class="text-3xl font-bold text-gray-900 mb-8">News</h1>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

            <div class="space-y-6">
                @forelse ($news as $article)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <div class="flex items-start space-x-4">
                                @if($article->image_path)
                                    <img src="{{ asset('storage/' . $article->image_path) }}" alt="{{ $article->title }}" class="w-32 h-32 object-cover rounded flex-shrink-0">
                                @endif
                                <div class="flex-1">
                                    <h3 class="text-xl font-semibold mb-2">
                                        <a href="{{ route('news.show', $article) }}" class="text-indigo-600 hover:text-indigo-900">
                                            {{ $article->title }}
                                        </a>
                                    </h3>
                                    <p class="text-sm text-gray-600 mb-2">{{ $article->published_at->format('F j, Y') }}</p>
                                    <p class="text-gray-700">{{ Str::limit($article->content, 180) }}</p>
                                    <div class="flex items-center justify-between mt-3">
                                        <a href="{{ route('news.show', $article) }}" class="text-indigo-600 hover:text-indigo-900 text-sm inline-block">
                                            Read more →
                                        </a>
                                        <span class="text-sm text-gray-600 flex items-center gap-1">
                                            <svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd" />
                                            </svg>
                                            {{ $article->liked_by_users_count }} {{ Str::plural('like', $article->liked_by_users_count) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900 text-center">
                            <p>No news articles available.</p>
                        </div>
                    </div>
                @endforelse
            </div>
@endsection

