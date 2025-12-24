<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('News') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <a href="{{ route('news.index') }}" class="text-indigo-600 hover:text-indigo-900 mb-4 inline-block">
                        ← Back to News
                    </a>

                    <h1 class="text-3xl font-bold mb-4">{{ $news->title }}</h1>
                    <p class="text-sm text-gray-600 mb-6">{{ $news->published_at->format('F j, Y') }}</p>

                    @if($news->image_path)
                        <img src="{{ asset('storage/' . $news->image_path) }}" alt="{{ $news->title }}" class="w-full h-auto rounded-lg mb-6">
                    @endif

                    <div class="prose max-w-none">
                        <p class="whitespace-pre-wrap">{{ $news->content }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

