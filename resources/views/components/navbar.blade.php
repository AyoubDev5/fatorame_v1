<nav class="bg-white/90 backdrop-blur-md border-b border-gray-200 sticky top-0 z-30 shadow-sm">
    <div class="mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-3">
            <!-- Left Section: Menu + Breadcrumb -->
            <div class="flex items-center gap-3 min-w-0 flex-1">
                <!-- Mobile Menu Button -->
                <button
                    @click.stop="sidebarOpen = true"
                    class="md:hidden inline-flex items-center justify-center p-2 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-gray-900 transition-colors flex-shrink-0"
                    aria-label="Open menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <!-- Breadcrumb -->
                <nav class="flex min-w-0" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-2 rtl:space-x-reverse">
                        <li class="hidden sm:block">
                            <span class="text-sm font-medium text-gray-400 truncate">FatoraMe</span>
                        </li>
                        <li class="flex items-center min-w-0">
                            <svg class="hidden sm:block h-5 w-5 flex-shrink-0 text-gray-300 {{ app()->getLocale() == 'ar' ? 'rotate-180' : '' }}"
                                viewBox="0 0 20 20" fill="currentColor">
                                <path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" />
                            </svg>
                            <h1 class="sm:ml-2 rtl:sm:mr-2 text-sm font-bold text-gray-900 truncate">
                                {{ __('menu.dashboard') }}
                            </h1>
                        </li>
                    </ol>
                </nav>
            </div>

            <!-- Center Section: Search (Desktop) -->
            <div class="hidden lg:flex flex-1 max-w-md">
                <div class="relative w-full group">
                    <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'right-0 pr-3' : 'left-0 pl-3' }} flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400 group-focus-within:text-indigo-500 transition-colors"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text"
                        class="block w-full {{ app()->getLocale() == 'ar' ? 'pr-10 pl-20' : 'pl-10 pr-20' }} py-2 text-sm text-gray-700 placeholder-gray-400 bg-white border border-gray-300 rounded-lg focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-300 focus:ring-opacity-40 transition-all"
                        placeholder="{{ __('search.placeholder') }}..."
                        id="navbar-search">
                    <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'left-0 pl-3' : 'right-0 pr-3' }} flex items-center pointer-events-none">
                        <kbd class="hidden lg:inline-flex items-center px-2 py-0.5 border border-gray-200 rounded text-xs font-medium text-gray-400 bg-gray-50">
                            Ctrl K
                        </kbd>
                    </div>
                </div>
            </div>

            <!-- Right Section: Actions -->
            <div class="flex items-center gap-2 flex-shrink-0" x-data="{ searchOpen: false }">
                <!-- Mobile Search Icon -->
                <button @click="searchOpen = true"
                    class="lg:hidden p-2 rounded-lg text-gray-600 hover:bg-gray-100 transition-colors"
                    aria-label="Search">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </button>

                <!-- Mobile Search Modal -->
                <div x-show="searchOpen"
                    x-cloak
                    @keydown.escape.window="searchOpen = false"
                    class="fixed inset-0 z-50 lg:hidden"
                    style="display: none;">
                    <!-- Backdrop -->
                    <div x-show="searchOpen"
                        x-transition:enter="ease-out duration-300"
                        x-transition:enter-start="opacity-0"
                        x-transition:enter-end="opacity-100"
                        x-transition:leave="ease-in duration-200"
                        x-transition:leave-start="opacity-100"
                        x-transition:leave-end="opacity-0"
                        @click="searchOpen = false"
                        class="fixed inset-0 bg-black/60 backdrop-blur-sm"></div>

                    <!-- Modal Content -->
                    <div x-show="searchOpen"
                        x-transition:enter="ease-out duration-300"
                        x-transition:enter-start="opacity-0 scale-95 -translate-y-10"
                        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                        x-transition:leave="ease-in duration-200"
                        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                        x-transition:leave-end="opacity-0 scale-95 -translate-y-10"
                        class="fixed top-0 inset-x-0 p-4 pt-safe"
                        @click.away="searchOpen = false">

                        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden max-w-2xl mx-auto">
                            <!-- Search Header -->
                            <div class="flex items-center gap-3 p-4 border-b border-gray-200">
                                <div class="flex-1 relative">
                                    <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'right-0 pr-3' : 'left-0 pl-3' }} flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                    </div>
                                    <input type="text"
                                        x-ref="mobileSearch"
                                        @click.away="searchOpen && $refs.mobileSearch.focus()"
                                        class="block w-full {{ app()->getLocale() == 'ar' ? 'pr-10 pl-4' : 'pl-10 pr-4' }} py-3 text-base text-gray-900 placeholder-gray-400 bg-transparent border-0 focus:outline-none focus:ring-0"
                                        placeholder="{{ __('search.placeholder') }}..."
                                        autocomplete="off"
                                        id="mobile-search-input">
                                </div>
                                <button @click="searchOpen = false"
                                    class="p-2 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>

                            <!-- Search Content/Results -->
                            <div class="max-h-[60vh] overflow-y-auto">
                                <!-- Quick Actions -->
                                <div class="p-3">
                                    <p class="px-3 py-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                                        {{ __('search.quick_actions') }}
                                    </p>
                                    <div class="space-y-1 mt-2">
                                        <a href="#" class="flex items-center gap-3 px-3 py-3 rounded-lg hover:bg-gray-50 transition-colors group">
                                            <div class="w-10 h-10 rounded-lg bg-indigo-100 flex items-center justify-center group-hover:bg-indigo-200 transition-colors">
                                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                </svg>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-medium text-gray-900">{{__('search.new_invoice')}}</p>
                                                <p class="text-xs text-gray-500 truncate"> {{__('search.create_new_invoice')}} </p>
                                            </div>
                                        </a>

                                        <a href="#" class="flex items-center gap-3 px-3 py-3 rounded-lg hover:bg-gray-50 transition-colors group">
                                            <div class="w-10 h-10 rounded-lg bg-green-100 flex items-center justify-center group-hover:bg-green-200 transition-colors">
                                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                                </svg>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-medium text-gray-900">{{__('search.add_client')}} </p>
                                                <p class="text-xs text-gray-500 truncate">{{__('search.create_new_client_profile')}}</p>
                                            </div>
                                        </a>

                                        <a href="#" class="flex items-center gap-3 px-3 py-3 rounded-lg hover:bg-gray-50 transition-colors group">
                                            <div class="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center group-hover:bg-purple-200 transition-colors">
                                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                                </svg>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-medium text-gray-900">{{__('search.new_product')}}</p>
                                                <p class="text-xs text-gray-500 truncate">{{__('search.add_product_to_inventory')}}</p>
                                            </div>
                                        </a>
                                    </div>
                                </div>

                                <!-- Recent Searches -->
                                <div class="p-3 border-t border-gray-100">
                                    <p class="px-3 py-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                                        {{__('search.recent_searches')}}
                                    </p>
                                    <div class="space-y-1 mt-2">
                                        <button class="flex items-center gap-3 w-full px-3 py-2.5 rounded-lg hover:bg-gray-50 transition-colors text-left group">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <span class="text-sm text-gray-700 flex-1">Invoice #1234</span>
                                            <svg class="w-4 h-4 text-gray-300 opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                            </svg>
                                        </button>

                                        <button class="flex items-center gap-3 w-full px-3 py-2.5 rounded-lg hover:bg-gray-50 transition-colors text-left group">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <span class="text-sm text-gray-700 flex-1">Client reports</span>
                                            <svg class="w-4 h-4 text-gray-300 opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Search Footer -->
                            <div class="p-3 bg-gray-50 border-t border-gray-200">
                                <div class="flex items-center justify-between text-xs text-gray-500">
                                    <span>{{__('search.press_ESC_to_close')}}</span>
                                    <span class="flex items-center gap-1">
                                        <kbd class="px-2 py-1 bg-white border border-gray-200 rounded text-xs">↵</kbd>
                                        {{__('search.to_select')}}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Language Switcher -->
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open"
                        class="px-3 py-2 text-xs font-bold text-gray-600 hover:text-indigo-600 hover:bg-gray-100 uppercase rounded-lg transition-colors"
                        aria-label="Change language">
                        {{ app()->getLocale() }}
                    </button>
                    <div x-show="open"
                        x-cloak
                        @click.away="open = false"
                        x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="transform opacity-0 scale-95"
                        x-transition:enter-end="transform opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="transform opacity-100 scale-100"
                        x-transition:leave-end="transform opacity-0 scale-95"
                        class="absolute {{ app()->getLocale() == 'ar' ? 'left-0' : 'right-0' }} mt-2 w-40 bg-white border border-gray-200 rounded-lg shadow-lg z-50 overflow-hidden">
                        <a href="{{ url('lang/en') }}"
                            class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                            <span class="mr-2">🇬🇧</span> English
                        </a>
                        <a href="{{ url('lang/ar') }}"
                            class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                            <span class="mr-2">🇸🇦</span> العربية
                        </a>
                    </div>
                </div>

                <!-- Notifications -->
                <button type="button"
                    class="relative p-2 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-gray-900 transition-colors"
                    aria-label="Notifications">
                    <span class="absolute top-1.5 {{ app()->getLocale() == 'ar' ? 'left-1.5' : 'right-1.5' }} block h-2 w-2 rounded-full bg-red-500 ring-2 ring-white"></span>
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                    </svg>
                </button>

                <!-- Upgrade Button -->
                <button type="button"
                    class="hidden sm:inline-flex items-center justify-center px-4 py-2 rounded-lg text-sm font-medium text-white bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all shadow-sm hover:shadow-md"
                    style="min-width: 120px;">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                    <span>{{ __('menu.unlock_pro') }}</span>
                </button>
            </div>
        </div>
    </div>
</nav>

<script>
    // Keyboard shortcut for search (Ctrl/Cmd + K)
    window.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            const searchInput = document.getElementById('navbar-search');
            if (searchInput) {
                searchInput.focus();
            }
        }
    });

    // Auto-focus mobile search when opened
    document.addEventListener('alpine:initialized', () => {
        // Watch for mobile search modal opening
        const observer = new MutationObserver((mutations) => {
            mutations.forEach((mutation) => {
                if (mutation.target.id === 'mobile-search-input') {
                    const input = document.getElementById('mobile-search-input');
                    if (input && input.offsetParent !== null) {
                        setTimeout(() => input.focus(), 100);
                    }
                }
            });
        });

        // Observe the body for changes
        const mobileSearchInput = document.getElementById('mobile-search-input');
        if (mobileSearchInput) {
            observer.observe(mobileSearchInput.parentElement, {
                attributes: true,
                childList: true,
                subtree: true
            });
        }
    });
</script>