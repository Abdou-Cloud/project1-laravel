@extends('layouts.admin')

@section('content')
    <h1 class="text-2xl font-bold text-black mb-6">Edit FAQ Item</h1>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-black">
                    <form method="POST" action="{{ route('admin.faq-items.update', $faqItem) }}">
                        @csrf
                        @method('PATCH')

                        <div class="mb-4">
                            <label for="faq_category_id" class="block text-sm font-medium text-black">Category</label>
                            <select name="faq_category_id" id="faq_category_id" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-black bg-white focus:border-indigo-500 focus:ring-indigo-500">
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('faq_category_id', $faqItem->faq_category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('faq_category_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="question" class="block text-sm font-medium text-black">Question</label>
                            <input type="text" name="question" id="question" value="{{ old('question', $faqItem->question) }}" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-black bg-white focus:border-indigo-500 focus:ring-indigo-500">
                            @error('question')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="answer" class="block text-sm font-medium text-black">Answer</label>
                            <textarea name="answer" id="answer" rows="6" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-black bg-white focus:border-indigo-500 focus:ring-indigo-500">{{ old('answer', $faqItem->answer) }}</textarea>
                            @error('answer')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center gap-4">
                            <button type="submit" class="bg-indigo-600 px-4 py-2 rounded hover:bg-indigo-700 font-medium" style="color: white;">
                                Update FAQ Item
                            </button>
                            <a href="{{ route('admin.faq-items.index') }}" class="text-black hover:text-black">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection



