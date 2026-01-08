<nav class="bg-white border-b border-gray-200" x-data="{ mobileMenuOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Left side: Brand and Desktop navigation links -->
            <div class="flex items-center space-x-4">
                <div class="flex flex-col">
                    <a href="{{ url('/') }}" class="text-2xl font-bold text-gray-900 hover:text-indigo-600 transition-colors duration-300">
                        MyBlog
                    </a>
                    <p class="text-xs text-gray-500 hidden md:block">News, FAQ, and contact — in one place.</p>
                </div>
                <!-- Desktop Navigation Links -->
                <div class="hidden md:flex items-center space-x-4">
                    <a href="{{ url('/') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium {{ request()->is('/') ? 'text-indigo-600 font-semibold' : '' }}">
                        Home
                    </a>
                    <a href="{{ route('news.index') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('news.*') ? 'text-indigo-600 font-semibold' : '' }}">
                        News
                    </a>
                    <a href="{{ route('faq.index') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('faq.*') ? 'text-indigo-600 font-semibold' : '' }}">
                        FAQ
                    </a>
                    <a href="{{ route('contact.index') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('contact.*') ? 'text-indigo-600 font-semibold' : '' }}">
                        Contact
                    </a>
                </div>
            </div>

            <!-- Right side: Desktop Auth links -->
            <div class="hidden md:flex items-center space-x-4">
                @auth
                    <!-- User is logged in -->
                    <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('dashboard') ? 'text-indigo-600 font-semibold' : '' }}">
                        Dashboard
                    </a>
                    
                    @if(auth()->user()->username)
                        <a href="{{ route('profile.show', auth()->user()->username) }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('profile.show') ? 'text-indigo-600 font-semibold' : '' }}">
                            My Profile
                        </a>
                    @else
                        <a href="{{ route('profile.edit') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">
                            Profile Settings
                        </a>
                    @endif

                    @if(auth()->user()->is_admin)
                        <!-- Admin dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium flex items-center {{ request()->routeIs('admin.*') ? 'text-indigo-600 font-semibold' : '' }}">
                                Admin
                                <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div x-show="open" @click.away="open = false" x-cloak class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 border border-gray-200">
                                <a href="{{ route('admin.users.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Users</a>
                                <a href="{{ route('admin.news.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">News</a>
                                <a href="{{ route('admin.faq-categories.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">FAQ Categories</a>
                                <a href="{{ route('admin.faq-items.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">FAQ Items</a>
                                <a href="{{ route('admin.contact-messages.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Contact Messages</a>
                                @if(Route::has('admin.faq-suggestions.index'))
                                    <a href="{{ route('admin.faq-suggestions.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">FAQ Suggestions</a>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- Logout form -->
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">
                            Logout
                        </button>
                    </form>
                @else
                    <!-- Guest user -->
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">
                        Login
                    </a>
                    @if(Route::has('register'))
                        <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-indigo-700">
                            Register
                        </a>
                    @endif
                @endauth
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden">
                <button @click="mobileMenuOpen = !mobileMenuOpen" type="button" class="inline-flex items-center justify-center p-2 rounded-md text-gray-700 hover:text-gray-900 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500" aria-expanded="false">
                    <span class="sr-only">Open main menu</span>
                    <!-- Hamburger icon -->
                    <svg x-show="!mobileMenuOpen" class="block h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <!-- Close icon -->
                    <svg x-show="mobileMenuOpen" x-cloak class="block h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile menu (collapsible) -->
        <div x-show="mobileMenuOpen" x-cloak class="md:hidden border-t border-gray-200">
            <div class="px-2 pt-2 pb-3 space-y-1">
                <!-- Main Navigation Links -->
                <a href="{{ url('/') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50 {{ request()->is('/') ? 'bg-gray-100 text-indigo-600' : '' }}">
                    Home
                </a>
                <a href="{{ route('news.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50 {{ request()->routeIs('news.*') ? 'bg-gray-100 text-indigo-600' : '' }}">
                    News
                </a>
                <a href="{{ route('faq.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50 {{ request()->routeIs('faq.*') ? 'bg-gray-100 text-indigo-600' : '' }}">
                    FAQ
                </a>
                <a href="{{ route('contact.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50 {{ request()->routeIs('contact.*') ? 'bg-gray-100 text-indigo-600' : '' }}">
                    Contact
                </a>

                <!-- Auth Links for Mobile -->
                @auth
                    <div class="border-t border-gray-200 pt-2 mt-2">
                        <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50 {{ request()->routeIs('dashboard') ? 'bg-gray-100 text-indigo-600' : '' }}">
                            Dashboard
                        </a>
                        
                        @if(auth()->user()->username)
                            <a href="{{ route('profile.show', auth()->user()->username) }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50 {{ request()->routeIs('profile.show') ? 'bg-gray-100 text-indigo-600' : '' }}">
                                My Profile
                            </a>
                        @else
                            <a href="{{ route('profile.edit') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">
                                Profile Settings
                            </a>
                        @endif

                        @if(auth()->user()->is_admin)
                            <div class="px-3 py-2">
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Admin</p>
                                <div class="space-y-1">
                                    <a href="{{ route('admin.users.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">Users</a>
                                    <a href="{{ route('admin.news.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">News</a>
                                    <a href="{{ route('admin.faq-categories.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">FAQ Categories</a>
                                    <a href="{{ route('admin.faq-items.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">FAQ Items</a>
                                    <a href="{{ route('admin.contact-messages.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">Contact Messages</a>
                                    @if(Route::has('admin.faq-suggestions.index'))
                                        <a href="{{ route('admin.faq-suggestions.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">FAQ Suggestions</a>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('logout') }}" class="px-3">
                            @csrf
                            <button type="submit" class="block w-full text-left px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">
                                Logout
                            </button>
                        </form>
                    </div>
                @else
                    <div class="border-t border-gray-200 pt-2 mt-2">
                        <a href="{{ route('login') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">
                            Login
                        </a>
                        @if(Route::has('register'))
                            <a href="{{ route('register') }}" class="block px-3 py-2 rounded-md text-base font-medium bg-indigo-600 text-white hover:bg-indigo-700 text-center">
                                Register
                            </a>
                        @endif
                    </div>
                @endauth
            </div>
        </div>
    </div>
</nav>

<style>
    [x-cloak] { display: none !important; }
</style>

