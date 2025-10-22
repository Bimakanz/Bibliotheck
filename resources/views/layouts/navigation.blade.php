{{-- resources/views/layouts/navigation.blade.php --}}
@php
    $user = Auth::user();
@endphp

<nav x-data="{ open: false, lastScrollY: 0, show: true }"
     x-init="window.addEventListener('scroll', () => {
         if (window.scrollY > lastScrollY && window.scrollY > 50) {
             show = false;
         } else {
             show = true;
         }
         lastScrollY = window.scrollY;
     })"
     :class="show ? 'translate-y-0' : '-translate-y-full'"
     class="fixed top-4 left-1/2 transform -translate-x-1/2 w-full max-w-6xl z-50 transition-transform duration-300 ease-in-out">
    <!-- Primary Navigation Menu -->
    <div class="mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-lg rounded-2xl shadow-xl border border-gray-100/50 dark:border-gray-700/50 py-3 px-6 flex justify-between items-center">
            <div class="flex items-center">
                <!-- Logo with animation -->
                <div class="shrink-0 flex items-center transform transition-all duration-300 hover:scale-105">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-3">
                        <div class="relative">
                            <span class="text-2xl">📚</span>
                            <div class="absolute inset-0 bg-gradient-to-r from-indigo-500/20 to-purple-500/20 rounded-full blur-md animate-pulse"></div>
                        </div>
                        <span class="text-xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 via-purple-500 to-pink-500">
                            Bibliotheck
                        </span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-2 sm:-my-px sm:ms-8 sm:flex items-center">
                    <a href="{{ route('dashboard') }}" class="rounded-xl px-4 py-2 text-sm font-medium transition-all duration-300 hover:scale-[1.03] hover:shadow-lg relative group {{ request()->routeIs('dashboard') ? 'bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100/50 dark:hover:bg-gray-700/50' }}">
                        <span class="relative z-10">Dashboard</span>
                        <div class="absolute inset-0 bg-gradient-to-r from-indigo-500/10 to-purple-500/10 rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </a>

                    <a href="{{ route('admin.peminjaman.index') }}" class="rounded-xl px-4 py-2 text-sm font-medium transition-all duration-300 hover:scale-[1.03] hover:shadow-lg relative group {{ request()->routeIs('admin.peminjaman.*') ? 'bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100/50 dark:hover:bg-gray-700/50' }}">
                        <span class="relative z-10">Kelola Peminjaman</span>
                        <div class="absolute inset-0 bg-gradient-to-r from-indigo-500/10 to-purple-500/10 rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </a>

                    @if ($user->role === 'siswa')
                        <a href="{{ route('buku.index') }}" class="rounded-xl px-4 py-2 text-sm font-medium transition-all duration-300 hover:scale-[1.03] hover:shadow-lg relative group {{ request()->routeIs('buku.*') ? 'bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100/50 dark:hover:bg-gray-700/50' }}">
                            <span class="relative z-10">Daftar Buku</span>
                            <div class="absolute inset-0 bg-gradient-to-r from-indigo-500/10 to-purple-500/10 rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </a>
                    @elseif ($user->role === 'jaga')
                        <a href="{{ route('admin.dashboard') }}" class="rounded-xl px-4 py-2 text-sm font-medium transition-all duration-300 hover:scale-[1.03] hover:shadow-lg relative group {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100/50 dark:hover:bg-gray-700/50' }}">
                            <span class="relative z-10">Kelola Buku</span>
                            <div class="absolute inset-0 bg-gradient-to-r from-indigo-500/10 to-purple-500/10 rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </a>
                    @endif
                </div>
            </div>

            <!-- User Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:space-x-4">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 rounded-full border border-transparent text-sm leading-4 font-medium text-gray-700 dark:text-gray-300 bg-gradient-to-r from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-800 hover:from-indigo-100 hover:to-purple-100 dark:hover:from-indigo-900 dark:hover:to-purple-900 focus:outline-none transition-all duration-300 hover:scale-105 shadow-sm group">
                            <div class="relative flex items-center space-x-2.5">
                                <div class="relative">
                                    <div class="bg-gradient-to-r from-indigo-500 to-purple-500 w-8 h-8 rounded-full flex items-center justify-center text-white text-sm font-bold shadow-md">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <div class="absolute -top-0.5 -right-0.5 w-3 h-3 bg-green-500 rounded-full border border-white dark:border-gray-800 flex items-center justify-center">
                                        <div class="w-1.5 h-1.5 bg-white rounded-full"></div>
                                    </div>
                                </div>
                                <span class="hidden md:block font-medium text-gray-800 dark:text-gray-200 text-sm">{{ $user->name }}</span>
                                <div class="ms-1 transition-transform duration-300 group-hover:rotate-180">
                                    <svg class="fill-current h-4 w-4 text-gray-600 dark:text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            <div class="flex items-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                <span>Profile</span>
                            </div>
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                <div class="flex items-center space-x-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                    </svg>
                                    <span>Log Out</span>
                                </div>
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-lg text-gray-500 dark:text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-800 focus:text-gray-600 dark:focus:text-gray-300 transition duration-200 ease-in-out group">
                    <div class="relative w-6 h-6">
                        <span :class="{'hidden': open, 'block': ! open }" class="block">
                            <div class="absolute top-1.5 left-0 w-full h-0.5 bg-gray-600 dark:bg-gray-400 rounded-full transition-all duration-300 group-hover:translate-x-1"></div>
                            <div class="absolute top-1/2 left-0 w-full h-0.5 bg-gray-600 dark:bg-gray-400 rounded-full transition-all duration-300 -translate-y-1/2 group-hover:translate-x-1 delay-75"></div>
                            <div class="absolute bottom-1.5 left-0 w-full h-0.5 bg-gray-600 dark:bg-gray-400 rounded-full transition-all duration-300 group-hover:translate-x-1 delay-150"></div>
                        </span>
                        <span :class="{'block': open, 'hidden': ! open }" class="hidden">
                            <div class="absolute top-1/2 left-1/2 w-6 h-0.5 bg-gray-600 dark:bg-gray-400 rounded-full -translate-x-1/2 -translate-y-1/2 rotate-45"></div>
                            <div class="absolute top-1/2 left-1/2 w-6 h-0.5 bg-gray-600 dark:bg-gray-400 rounded-full -translate-x-1/2 -translate-y-1/2 -rotate-45"></div>
                        </span>
                    </div>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open && show, 'hidden': ! open || !show}" class="hidden sm:hidden fixed top-20 left-1/2 transform -translate-x-1/2 w-full max-w-xs z-50 transition-opacity duration-300" :style="show ? 'opacity: 1;' : 'opacity: 0; pointer-events: none;'">
        <div class="bg-white/90 dark:bg-gray-800/90 backdrop-blur-lg rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 pt-2 pb-3 px-4 space-y-2">
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 p-3 rounded-xl transition-all duration-300 hover:bg-gray-100/50 dark:hover:bg-gray-700/50 {{ request()->routeIs('dashboard') ? 'bg-indigo-100 dark:bg-indigo-900/50' : '' }}">
                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                <span class="font-medium text-gray-800 dark:text-gray-200">Dashboard</span>
            </a>

            <a href="{{ route('admin.peminjaman.index') }}" class="flex items-center space-x-3 p-3 rounded-xl transition-all duration-300 hover:bg-gray-100/50 dark:hover:bg-gray-700/50 {{ request()->routeIs('admin.peminjaman.*') ? 'bg-indigo-100 dark:bg-indigo-900/50' : '' }}">
                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <span class="font-medium text-gray-800 dark:text-gray-200">Kelola Peminjaman</span>
            </a>

            @if ($user->role === 'siswa')
                <a href="{{ route('buku.index') }}" class="flex items-center space-x-3 p-3 rounded-xl transition-all duration-300 hover:bg-gray-100/50 dark:hover:bg-gray-700/50 {{ request()->routeIs('buku.*') ? 'bg-indigo-100 dark:bg-indigo-900/50' : '' }}">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                    <span class="font-medium text-gray-800 dark:text-gray-200">Daftar Buku</span>
                </a>
            @elseif ($user->role === 'jaga')
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 p-3 rounded-xl transition-all duration-300 hover:bg-gray-100/50 dark:hover:bg-gray-700/50 {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-100 dark:bg-indigo-900/50' : '' }}">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    <span class="font-medium text-gray-800 dark:text-gray-200">Kelola Buku</span>
                </a>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="mt-2 bg-white/90 dark:bg-gray-800/90 backdrop-blur-lg rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 p-4">
            <div class="border-b border-gray-200 dark:border-gray-700 pb-3 mb-3">
                <div class="flex items-center space-x-3">
                    <div class="bg-gradient-to-r from-indigo-500 to-purple-500 w-10 h-10 rounded-full flex items-center justify-center text-white text-sm font-bold">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <div>
                        <div class="font-medium text-gray-800 dark:text-gray-200">{{ $user->name }}</div>
                        <div class="font-medium text-xs text-gray-500">{{ $user->email ?? $user->name }}</div>
                    </div>
                </div>
            </div>

            <div class="space-y-2">
                <a href="{{ route('profile.edit') }}" class="flex items-center space-x-3 p-3 rounded-xl transition-all duration-300 hover:bg-gray-100/50 dark:hover:bg-gray-700/50">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <span class="font-medium text-gray-800 dark:text-gray-200">Profile</span>
                </a>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();" class="flex items-center space-x-3 p-3 rounded-xl transition-all duration-300 hover:bg-gray-100/50 dark:hover:bg-gray-700/50">
                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        <span class="font-medium text-gray-800 dark:text-gray-200">Log Out</span>
                    </a>
                </form>
            </div>
        </div>
    </div>
</nav>
