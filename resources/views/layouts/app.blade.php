<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] {
            display: none !important;
        }

        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }

        /* Prevent layout shift */
        body {
            overflow-x: hidden;
        }

        /* Mobile safari fixes */
        @supports (-webkit-touch-callout: none) {
            .min-h-screen {
                min-height: -webkit-fill-available;
            }
        }
    </style>
</head>

<body class="font-sans antialiased bg-gray-50">
    <x-loader />

    <div x-data="{ sidebarOpen: false }"
        @keydown.escape.window="sidebarOpen = false"
        class="relative flex min-h-screen"
        dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

        <!-- Overlay for mobile -->
        <div x-show="sidebarOpen"
            x-cloak
            x-transition:enter="transition-opacity ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="sidebarOpen = false"
            class="fixed inset-0 bg-black/50 z-40 md:hidden backdrop-blur-sm"></div>

        <!-- Sidebar -->
        <x-sidebar />

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0 md:ml-0">
            <!-- Navbar -->
            <x-navbar />

            <!-- Main Content -->
            <main class="flex-1 overflow-x-hidden">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-6 md:py-8">
                    {{ $slot }}
                </div>
            </main>

            <!-- Footer (optional) -->
            <footer class="bg-white border-t border-gray-200 mt-auto">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-4">
                    <p class="text-center text-sm text-gray-500">
                        © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                    </p>
                </div>
            </footer>
        </div>
    </div>

    <x-alerts />
    <script>
        function clientsData() {
            return {
                modalOpen: false,
                modalMode: 'create',
                editingClient: null,

                openModal(mode, clientData = null) {
                    this.modalMode = mode;
                    this.editingClient = clientData;
                    this.modalOpen = true;

                    if (mode === 'edit' && clientData) {
                        // Populate form with client data
                        this.$nextTick(() => {
                            Object.keys(clientData).forEach(key => {
                                const input = document.querySelector(`[name="${key}"]`);
                                if (input) input.value = clientData[key];
                            });
                        });
                    }
                },

                closeModal() {
                    this.modalOpen = false;
                    this.editingClient = null;
                }
            }
        }
    </script>
</body>


</html>