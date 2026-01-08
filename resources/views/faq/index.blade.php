@extends('layouts.public')

@section('content')
    <h1 class="text-3xl font-bold text-black mb-8">Frequently Asked Questions</h1>

    <div class="space-y-8">
        @forelse ($categories as $category)
            @if($category->items->count() > 0)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-4">{{ $category->name }}</h3>
                        <div class="space-y-4">
                            @foreach($category->items as $item)
                                <div class="border-b border-gray-200 pb-4 last:border-b-0 last:pb-0">
                                    <h4 class="font-medium text-black mb-2">{{ $item->question }}</h4>
                                    <p class="text-black whitespace-pre-wrap">{{ $item->answer }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        @empty
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-black text-center">
                    <p>No FAQ items available.</p>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-8 bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">
            <h3 class="text-xl font-semibold mb-4">Suggest a Question</h3>
            <form method="POST" action="{{ route('faq.suggest') }}" accept-charset="UTF-8">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-black">Name (optional)</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-black bg-white focus:border-indigo-500 focus:ring-indigo-500">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-black">Email (optional)</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-black bg-white focus:border-indigo-500 focus:ring-indigo-500">
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mb-6">
                    <label for="question" class="block text-sm font-medium text-black">Question</label>
                    <textarea name="question" id="question" rows="3" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('question') }}</textarea>
                    @error('question')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-6">
                    <button type="submit" style="background-color: #000000; color: #ffffff; padding: 12px 24px; border-radius: 6px; font-weight: 500; border: none; cursor: pointer; box-shadow: 0 4px 6px rgba(0,0,0,0.1);" onmouseover="this.style.backgroundColor='#1a1a1a'" onmouseout="this.style.backgroundColor='#000000'">
                        Submit Question
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection



