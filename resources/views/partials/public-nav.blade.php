<nav class="bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Left side: Brand and navigation links -->
            <div class="flex items-center space-x-4">
                <div class="flex flex-col">
                    <a href="{{ url('/') }}" class="text-2xl font-bold text-black hover:text-indigo-600 transition-colors duration-300">
                        MyBlog
                    </a>
                    <p class="text-xs text-black">News, FAQ, and contact — in one place.</p>
                </div>
                <!-- Navigation Links -->
                <div class="flex items-center space-x-4">
                    <a href="{{ url('/') }}" class="text-black hover:text-black px-3 py-2 rounded-md text-sm font-medium {{ request()->is('/') ? 'text-indigo-600 font-semibold' : '' }}">
                        Home
                    </a>
                    <a href="{{ route('news.index') }}" class="text-black hover:text-black px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('news.*') ? 'text-indigo-600 font-semibold' : '' }}">
                        News
                    </a>
                    <a href="{{ route('faq.index') }}" class="text-black hover:text-black px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('faq.*') ? 'text-indigo-600 font-semibold' : '' }}">
                        FAQ
                    </a>
                    <a href="{{ route('contact.index') }}" class="text-black hover:text-black px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('contact.*') ? 'text-indigo-600 font-semibold' : '' }}">
                        Contact
                    </a>
                </div>
            </div>

            <!-- Right side: Auth links -->
            <div class="flex items-center space-x-4">
                @auth
                    <!-- User is logged in -->
                    @if(auth()->user()->username)
                        <a href="{{ route('profile.show', auth()->user()->username) }}" class="text-black hover:text-black px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('profile.show') ? 'text-indigo-600 font-semibold' : '' }}">
                            My Profile
                        </a>
                    @else
                        <a href="{{ route('profile.edit') }}" class="text-black hover:text-black px-3 py-2 rounded-md text-sm font-medium">
                            Profile Settings
                        </a>
                    @endif

                    @if(auth()->user()->is_admin)
                        <!-- Admin dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="text-black hover:text-black px-3 py-2 rounded-md text-sm font-medium flex items-center {{ request()->routeIs('admin.*') ? 'text-indigo-600 font-semibold' : '' }}">
                                Admin
                                <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div x-show="open" @click.away="open = false" x-cloak class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 border border-gray-200">
                                <a href="{{ route('admin.users.index') }}" class="block px-4 py-2 text-sm text-black hover:bg-gray-100">Users</a>
                                <a href="{{ route('admin.news.index') }}" class="block px-4 py-2 text-sm text-black hover:bg-gray-100">News</a>
                                <a href="{{ route('admin.faq-categories.index') }}" class="block px-4 py-2 text-sm text-black hover:bg-gray-100">FAQ Categories</a>
                                <a href="{{ route('admin.faq-items.index') }}" class="block px-4 py-2 text-sm text-black hover:bg-gray-100">FAQ Items</a>
                                <a href="{{ route('admin.contact-messages.index') }}" class="block px-4 py-2 text-sm text-black hover:bg-gray-100">Contact Messages</a>
                                @if(Route::has('admin.faq-suggestions.index'))
                                    <a href="{{ route('admin.faq-suggestions.index') }}" class="block px-4 py-2 text-sm text-black hover:bg-gray-100">FAQ Suggestions</a>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- Logout form -->
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-black hover:text-black px-3 py-2 rounded-md text-sm font-medium">
                            Logout
                        </button>
                    </form>
                @else
                    <!-- Guest user -->
                    <a href="{{ route('login') }}" class="text-black hover:text-black px-3 py-2 rounded-md text-sm font-medium">
                        Login
                    </a>
                    @if(Route::has('register'))
                        <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-indigo-700">
                            Register
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</nav>

<style>
    [x-cloak] { display: none !important; }
</style>

