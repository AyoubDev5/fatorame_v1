<aside
    x-cloak
    :class="sidebarOpen ? 'translate-x-0' : ( '{{ app()->getLocale() }}' == 'ar' ? 'translate-x-full' : '-translate-x-full' )"
    class="fixed inset-y-0 {{ app()->getLocale() == 'ar' ? 'right-0' : 'left-0' }} z-50 flex flex-col w-64 bg-slate-900 border-r border-slate-800 transition-transform duration-300 ease-in-out md:relative md:translate-x-0 shadow-xl md:shadow-none">
    
    <!-- Close button (mobile only) -->
    <button 
        @click="sidebarOpen = false" 
        class="absolute top-4 {{ app()->getLocale() == 'ar' ? 'left-4' : 'right-4' }} md:hidden text-gray-400 hover:text-white transition-colors p-2 rounded-lg hover:bg-slate-800">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path d="M6 18L18 6M6 6l12 12" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    </button>

    <!-- Logo -->
    <div class="flex items-center px-6 py-6 border-b border-slate-800">
        <img class="w-auto h-8" src="https://merakiui.com/images/logo.svg" alt="{{ config('app.name') }} logo">
        <span class="mx-3 text-xl font-bold text-white">{{ config('app.name') }}</span>
    </div>

    <!-- Navigation -->
    <div class="flex flex-col justify-between flex-1 overflow-y-auto">
        <nav class="px-4 py-6 space-y-8">
            <!-- Analytics Section -->
            <div class="space-y-2">
                <label class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                    {{ __('menu.analytics') }}
                </label>

                <a class="flex items-center px-3 py-2.5 text-gray-300 transition-all duration-200 transform rounded-lg hover:bg-slate-800 hover:text-white group" 
                   href="#">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 transition-transform group-hover:scale-110">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3m0 0l.5 1.5m-.5-1.5h-9.5m0 0l-.5 1.5m.75-9l3-3 2.148 2.148A12.061 12.061 0 0116.5 7.605" />
                    </svg>
                    <span class="mx-3 text-sm font-medium">{{ __('menu.dashboard') }}</span>
                </a>
            </div>

            <!-- Content Section -->
            <div class="space-y-2">
                <label class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                    {{ __('menu.content') }}
                </label>

                <a class="flex items-center px-3 py-2.5 text-gray-300 transition-all duration-200 transform rounded-lg hover:bg-slate-800 hover:text-white group" 
                   href="{{ route('clients.index') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 transition-transform group-hover:scale-110">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                    <span class="mx-3 text-sm font-medium">{{ __('menu.clients') }}</span>
                </a>

                <a class="flex items-center px-3 py-2.5 text-gray-300 transition-all duration-200 transform rounded-lg hover:bg-slate-800 hover:text-white group" 
                   href="#">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 transition-transform group-hover:scale-110">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                    </svg>
                    <span class="mx-3 text-sm font-medium">{{ __('menu.products') }}</span>
                </a>

                <a class="flex items-center px-3 py-2.5 text-gray-300 transition-all duration-200 transform rounded-lg hover:bg-slate-800 hover:text-white group" 
                   href="#">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 transition-transform group-hover:scale-110">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                    <span class="mx-3 text-sm font-medium">{{ __('menu.invoices') }}</span>
                </a>

                <a class="flex items-center px-3 py-2.5 text-gray-300 transition-all duration-200 transform rounded-lg hover:bg-slate-800 hover:text-white group" 
                   href="#">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 transition-transform group-hover:scale-110">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.506 3.506 12 4.125 12h2.25c.619 0 1.125.506 1.125 1.125v6.75C7.5 20.494 6.994 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.619.506-1.125 1.125-1.125h2.25c.619 0 1.125.506 1.125 1.125v11.25c0 .619-.506 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.619.506-1.125 1.125-1.125h2.25C20.494 3 21 3.506 21 4.125v15.75c0 .619-.506 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                    </svg>
                    <span class="mx-3 text-sm font-medium">{{ __('menu.reports') }}</span>
                </a>
            </div>

            <!-- Customization Section -->
            <div class="space-y-2">
                <label class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                    {{ __('menu.customization') }}
                </label>

                <a class="flex items-center px-3 py-2.5 text-gray-300 transition-all duration-200 transform rounded-lg hover:bg-slate-800 hover:text-white group" 
                   href="#">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 transition-transform group-hover:scale-110">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 011.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.56.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.893.149c-.425.07-.765.383-.93.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 01-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.397.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 01-.12-1.45l.527-.737c.25-.35.273-.806.108-1.204-.165-.397-.505-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.107-1.204l-.527-.738a1.125 1.125 0 01.12-1.45l.773-.773a1.125 1.125 0 011.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span class="mx-3 text-sm font-medium">{{ __('menu.settings') }}</span>
                </a>
            </div>
        </nav>

        <!-- Logout Section -->
        <div class="px-4 pb-6 border-t border-slate-800 pt-4">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex w-full items-center px-3 py-2.5 text-red-400 transition-all duration-200 transform rounded-lg hover:bg-red-900/20 hover:text-red-300 group">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 transition-transform group-hover:translate-x-1">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                    </svg>
                    <span class="mx-3 text-sm font-medium">
                        {{ __('auth.logout') }}
                    </span>
                </button>
            </form>
        </div>
    </div>
</aside>