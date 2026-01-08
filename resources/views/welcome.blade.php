@extends('layouts.public')

@section('content')
    <div class="max-w-4xl mx-auto text-center">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Welcome to MyBlog</h1>
        <p class="text-xl text-gray-600 mb-8">
            Your one-stop destination for news, frequently asked questions, and getting in touch with us.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-12">
            <div class="bg-white p-6 rounded-lg shadow-sm">
                <h2 class="text-2xl font-semibold text-gray-900 mb-3">News</h2>
                <p class="text-gray-600 mb-4">Stay updated with our latest news and announcements.</p>
                <a href="{{ route('news.index') }}" class="inline-block bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700">
                    View News
                </a>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-sm">
                <h2 class="text-2xl font-semibold text-gray-900 mb-3">FAQ</h2>
                <p class="text-gray-600 mb-4">Find answers to commonly asked questions.</p>
                <a href="{{ route('faq.index') }}" class="inline-block bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700">
                    View FAQ
                </a>
                </div>

            <div class="bg-white p-6 rounded-lg shadow-sm">
                <h2 class="text-2xl font-semibold text-gray-900 mb-3">Contact</h2>
                <p class="text-gray-600 mb-4">Get in touch with us for any inquiries or support.</p>
                <a href="{{ route('contact.index') }}" class="inline-block bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700">
                    Contact Us
                </a>
                </div>
        </div>
    </div>
@endsection
