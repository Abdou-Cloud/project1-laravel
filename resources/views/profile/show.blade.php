@extends('layouts.public')

@section('content')
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Profile</h1>
        
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex flex-col md:flex-row items-start md:items-center space-y-4 md:space-y-0 md:space-x-6 mb-6">
                    @if($user->profile_photo_path)
                        <img src="{{ asset('storage/' . $user->profile_photo_path) }}" alt="{{ $user->name }}" class="w-20 h-20 rounded-full object-cover flex-shrink-0">
                    @endif
                    <div class="flex-1">
                        <h2 class="text-3xl font-bold text-gray-900 mb-1">{{ $user->name }}</h2>
                        @if($user->username)
                            <p class="text-gray-600 text-lg mb-2">{{ '@' . $user->username }}</p>
                        @endif
                        @auth
                            @if(auth()->id() === $user->id && $user->email)
                                <p class="text-gray-500 text-sm">{{ $user->email }}</p>
                            @endif
                        @endauth
                    </div>
                </div>

                <div class="space-y-4 mt-6">

                    @if($user->birthday)
                        <div>
                            <h3 class="font-semibold text-gray-700 mb-1">Birthday</h3>
                            <p class="text-gray-900">{{ $user->birthday->format('F j, Y') }}</p>
                        </div>
                    @endif

                    @if($user->about_me)
                        <div>
                            <h3 class="font-semibold text-gray-700 mb-2">About Me</h3>
                            <p class="text-gray-900 whitespace-pre-wrap">{{ $user->about_me }}</p>
                        </div>
                    @endif
                </div>

                @auth
                    @if(auth()->id() === $user->id)
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <a href="{{ route('profile.edit') }}" class="inline-block bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                                Edit Profile
                            </a>
                        </div>
                    @endif
                @endauth
            </div>
        </div>
    </div>
@endsection

