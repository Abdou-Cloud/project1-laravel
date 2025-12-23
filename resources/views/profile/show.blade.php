<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex items-center space-x-6 mb-6">
                        @if($user->profile_photo_path)
                            <img src="{{ asset('storage/' . $user->profile_photo_path) }}" alt="{{ $user->name }}" class="w-32 h-32 rounded-full object-cover">
                        @else
                            <div class="w-32 h-32 rounded-full bg-gray-300 flex items-center justify-center text-4xl text-gray-600">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif
                        <div>
                            <h1 class="text-3xl font-bold">{{ $user->name }}</h1>
                            <p class="text-gray-600">@{{ $user->username }}</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        @if($user->birthday)
                            <div>
                                <h3 class="font-semibold text-gray-700">Birthday</h3>
                                <p class="text-gray-900">{{ $user->birthday->format('F j, Y') }}</p>
                            </div>
                        @endif

                        @if($user->about_me)
                            <div>
                                <h3 class="font-semibold text-gray-700">About Me</h3>
                                <p class="text-gray-900 whitespace-pre-wrap">{{ $user->about_me }}</p>
                            </div>
                        @endif

                        <div>
                            <h3 class="font-semibold text-gray-700">Email</h3>
                            <p class="text-gray-900">{{ $user->email }}</p>
                        </div>
                    </div>

                    @auth
                        @if(auth()->id() === $user->id)
                            <div class="mt-6">
                                <a href="{{ route('profile.edit') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                                    Edit Profile
                                </a>
                            </div>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

