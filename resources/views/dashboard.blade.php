@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Dashboard</h1>

        <!-- Quick Links Card -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Quick Links</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <a href="{{ route('news.index') }}" class="group relative bg-indigo-600 text-black px-6 py-4 rounded-lg text-center font-medium transition-all duration-300 shadow-sm overflow-hidden hover:shadow-md hover:scale-105">
                        <div class="flex items-center justify-center space-x-2 relative z-10">
                            <svg class="w-5 h-5 transform group-hover:-translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                            <span class="transform group-hover:translate-x-1 transition-transform duration-300">Browse News</span>
                        </div>
                        <div class="absolute inset-0 bg-indigo-700 transform translate-x-full group-hover:translate-x-0 transition-transform duration-300"></div>
                    </a>
                    <a href="{{ route('faq.index') }}" class="group relative bg-indigo-600 text-black px-6 py-4 rounded-lg text-center font-medium transition-all duration-300 shadow-sm overflow-hidden hover:shadow-md hover:scale-105">
                        <div class="flex items-center justify-center space-x-2 relative z-10">
                            <svg class="w-5 h-5 transform group-hover:-translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                            <span class="transform group-hover:translate-x-1 transition-transform duration-300">FAQ</span>
                        </div>
                        <div class="absolute inset-0 bg-indigo-700 transform translate-x-full group-hover:translate-x-0 transition-transform duration-300"></div>
                    </a>
                    <a href="{{ route('contact.index') }}" class="group relative bg-indigo-600 text-black px-6 py-4 rounded-lg text-center font-medium transition-all duration-300 shadow-sm overflow-hidden hover:shadow-md hover:scale-105">
                        <div class="flex items-center justify-center space-x-2 relative z-10">
                            <svg class="w-5 h-5 transform group-hover:-translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                            <span class="transform group-hover:translate-x-1 transition-transform duration-300">Contact</span>
                        </div>
                        <div class="absolute inset-0 bg-indigo-700 transform translate-x-full group-hover:translate-x-0 transition-transform duration-300"></div>
                    </a>
                    @if(auth()->user()->username)
                        <a href="{{ route('profile.show', auth()->user()->username) }}" class="group relative bg-indigo-600 text-black px-6 py-4 rounded-lg text-center font-medium transition-all duration-300 shadow-sm overflow-hidden hover:shadow-md hover:scale-105">
                            <div class="flex items-center justify-center space-x-2 relative z-10">
                                <svg class="w-5 h-5 transform group-hover:-translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                </svg>
                                <span class="transform group-hover:translate-x-1 transition-transform duration-300">View my public profile</span>
                            </div>
                            <div class="absolute inset-0 bg-indigo-700 transform translate-x-full group-hover:translate-x-0 transition-transform duration-300"></div>
                        </a>
                    @endif
                    <a href="{{ route('profile.edit') }}" class="group relative bg-indigo-600 text-black px-6 py-4 rounded-lg text-center font-medium transition-all duration-300 shadow-sm overflow-hidden hover:shadow-md hover:scale-105">
                        <div class="flex items-center justify-center space-x-2 relative z-10">
                            <svg class="w-5 h-5 transform group-hover:-translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                            <span class="transform group-hover:translate-x-1 transition-transform duration-300">Edit my profile</span>
                        </div>
                        <div class="absolute inset-0 bg-indigo-700 transform translate-x-full group-hover:translate-x-0 transition-transform duration-300"></div>
                    </a>
                    @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.users.index') }}" class="group relative bg-purple-600 text-black px-6 py-4 rounded-lg text-center font-medium transition-all duration-300 shadow-sm overflow-hidden hover:shadow-md hover:scale-105">
                            <div class="flex items-center justify-center space-x-2 relative z-10">
                                <svg class="w-5 h-5 transform group-hover:-translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                </svg>
                                <span class="transform group-hover:translate-x-1 transition-transform duration-300">Admin panel</span>
                            </div>
                            <div class="absolute inset-0 bg-purple-700 transform translate-x-full group-hover:translate-x-0 transition-transform duration-300"></div>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
