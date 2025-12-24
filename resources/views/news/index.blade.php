<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('News') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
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
                                    <p class="text-gray-700">{{ Str::limit($article->content, 200) }}</p>
                                    <a href="{{ route('news.show', $article) }}" class="text-indigo-600 hover:text-indigo-900 text-sm mt-2 inline-block">
                                        Read more →
                                    </a>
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
        </div>
    </div>
</x-app-layout>

