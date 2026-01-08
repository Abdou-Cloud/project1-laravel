<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>
            Admin - MyBlog
            @if(isset($title))
                - {{ $title }}
            @endif
        </title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-100">
        <div class="min-h-screen">
            @include('partials.nav')

            <!-- Admin Header -->
            <div class="bg-indigo-600 text-white">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                    <div class="flex items-center justify-between">
                        <h1 class="text-2xl font-bold">Admin Panel</h1>
                        <div class="flex items-center space-x-4">
                            <a href="{{ route('admin.users.index') }}" class="text-white hover:text-indigo-200 px-3 py-1 rounded text-sm {{ request()->routeIs('admin.users.*') ? 'bg-indigo-700' : '' }}">Users</a>
                            <a href="{{ route('admin.news.index') }}" class="text-white hover:text-indigo-200 px-3 py-1 rounded text-sm {{ request()->routeIs('admin.news.*') ? 'bg-indigo-700' : '' }}">News</a>
                            <a href="{{ route('admin.faq-categories.index') }}" class="text-white hover:text-indigo-200 px-3 py-1 rounded text-sm {{ request()->routeIs('admin.faq-categories.*') ? 'bg-indigo-700' : '' }}">FAQ Categories</a>
                            <a href="{{ route('admin.faq-items.index') }}" class="text-white hover:text-indigo-200 px-3 py-1 rounded text-sm {{ request()->routeIs('admin.faq-items.*') ? 'bg-indigo-700' : '' }}">FAQ Items</a>
                            @if(Route::has('admin.faq-suggestions.index'))
                                <a href="{{ route('admin.faq-suggestions.index') }}" class="text-white hover:text-indigo-200 px-3 py-1 rounded text-sm {{ request()->routeIs('admin.faq-suggestions.*') ? 'bg-indigo-700' : '' }}">FAQ Suggestions</a>
                            @endif
                            <a href="{{ route('admin.contact-messages.index') }}" class="text-white hover:text-indigo-200 px-3 py-1 rounded text-sm {{ request()->routeIs('admin.contact-messages.*') ? 'bg-indigo-700' : '' }}">Contact Messages</a>
                            <a href="{{ url('/') }}" class="text-white hover:text-indigo-200 px-3 py-1 rounded text-sm border border-indigo-400">Back to Site</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Flash Messages -->
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4" role="alert">
                    <p class="font-bold">Success</p>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4" role="alert">
                    <p class="font-bold">Error</p>
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            @if(isset($errors) && $errors->any())
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4" role="alert">
                    <p class="font-bold">Validation Errors</p>
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Page Content -->
            <main class="py-12">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    @yield('content')
                </div>
            </main>
        </div>
    </body>
</html>

