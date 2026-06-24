<header class="glass sticky top-0 z-10 border-b border-slate-200 dark:border-slate-800">
    <div class="flex items-center justify-between px-6 h-20">
        <!-- Search -->
        <div class="flex items-center bg-slate-100 dark:bg-slate-800/50 rounded-full px-4 py-2 w-64 md:w-96 border border-transparent focus-within:border-indigo-500/50 focus-within:bg-white dark:focus-within:bg-slate-800 transition-all">
            <i class="fa-solid fa-search text-slate-400"></i>
            <input type="text" placeholder="Search reservations..." class="bg-transparent border-none focus:ring-0 text-sm ml-2 w-full text-slate-700 dark:text-slate-200 placeholder-slate-400">
        </div>

        <!-- Right Side -->
        <div class="flex items-center gap-4">

            <!-- Notifications -->
            <button class="relative w-10 h-10 rounded-full flex items-center justify-center text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                <i class="fa-regular fa-bell"></i>
                <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full"></span>
            </button>

            <!-- Profile Dropdown -->
            <div class="relative ml-2" x-data="{ open: false }">
                <button @click="open = !open" class="flex items-center gap-3 focus:outline-none">
                    <div class="w-10 h-10 rounded-full bg-indigo-100 dark:bg-indigo-900 flex items-center justify-center text-indigo-600 dark:text-indigo-400 font-bold border-2 border-white dark:border-slate-800 shadow-sm">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div class="hidden md:block text-left">
                        <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ auth()->user()->roles->pluck('name')->implode(', ') }}</p>
                    </div>
                    <i class="fa-solid fa-chevron-down text-xs text-slate-400 ml-1"></i>
                </button>

                <!-- Dropdown Menu -->
                <div x-show="open" @click.away="open = false" class="absolute right-0 mt-3 w-48 bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-100 dark:border-slate-700 py-2 z-50 glass" style="display: none;">
                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50">
                        <i class="fa-regular fa-user mr-2"></i> Profile
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20">
                            <i class="fa-solid fa-arrow-right-from-bracket mr-2"></i> Log Out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
