@extends('layouts.admin')

@section('content')
    <h1 class="text-2xl font-bold text-black mb-6">Edit FAQ Category</h1>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-black">
                    <form method="POST" action="{{ route('admin.faq-categories.update', $faqCategory) }}">
                        @csrf
                        @method('PATCH')

                        <div class="mb-4">
                            <label for="name" class="block text-sm font-medium text-black">Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $faqCategory->name) }}" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-black bg-white focus:border-indigo-500 focus:ring-indigo-500">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center gap-4">
                            <button type="submit" class="bg-indigo-600 px-4 py-2 rounded hover:bg-indigo-700 font-medium" style="color: black;">
                                Update Category
                            </button>
                            <a href="{{ route('admin.faq-categories.index') }}" class="text-black hover:text-black">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection



