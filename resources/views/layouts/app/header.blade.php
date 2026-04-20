<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    @include('partials.head')
    <style>
        /* Transiciones suaves para el botón de tema y enlaces */
        .theme-toggle, .nav-link {
            transition: all 0.2s ease;
        }
    </style>
</head>
<body class="min-h-screen bg-white dark:bg-zinc-900">

    <!-- ========== HEADER ELEGANTE (SIN BÚSQUEDA) ========== -->
    <header class="sticky top-0 z-50 bg-white/70 backdrop-blur-md border-b border-gray-100 shadow-sm dark:bg-zinc-900/80 dark:border-zinc-800">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Logo + botón hamburguesa -->
                <div class="flex items-center gap-3">
                    <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />
                    <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-2 text-xl font-semibold bg-gradient-to-r from-sky-600 to-indigo-600 bg-clip-text text-transparent dark:from-sky-400 dark:to-indigo-400">
                        <svg class="w-6 h-6 text-sky-600 dark:text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                        </svg>
                        <span>TravelManager</span>
                    </a>
                </div>

                <!-- Navegación central (escritorio) -->
                <nav class="hidden lg:flex items-center space-x-1">
                    <a href="{{ route('dashboard') }}" wire:navigate
                       class="nav-link px-4 py-2 rounded-full text-sm font-medium
                              {{ request()->routeIs('dashboard')
                                 ? 'bg-sky-100 text-sky-700 dark:bg-sky-900/40 dark:text-sky-300'
                                 : 'text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-zinc-800' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('destinos.index') }}" wire:navigate
                       class="nav-link px-4 py-2 rounded-full text-sm font-medium
                              {{ request()->routeIs('destinos*')
                                 ? 'bg-sky-100 text-sky-700 dark:bg-sky-900/40 dark:text-sky-300'
                                 : 'text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-zinc-800' }}">
                        Destinos
                    </a>
                </nav>

                <!-- Right: botón de tema + menú usuario -->
                <div class="flex items-center gap-2">
                    <!-- Botón para cambiar modo claro/oscuro -->
                    <button id="theme-toggle" class="theme-toggle p-2 rounded-full text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-zinc-800 transition-colors">
                        <!-- Icono sol (claro) -->
                        <svg id="theme-toggle-light" class="w-5 h-5 hidden dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <!-- Icono luna (oscuro) -->
                        <svg id="theme-toggle-dark" class="w-5 h-5 block dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                    </button>
                    <x-desktop-user-menu />
                </div>
            </div>
        </div>
    </header>

    <!-- ========== SIDEBAR MÓVIL ========== -->
    <flux:sidebar collapsible="mobile" sticky class="lg:hidden border-r border-gray-200 bg-white dark:border-zinc-700 dark:bg-zinc-900 shadow-xl">
        <flux:sidebar.header>
            <div class="flex items-center gap-2 text-lg font-semibold text-sky-700 dark:text-sky-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                </svg>
                <span>TravelManager</span>
            </div>
            <flux:sidebar.collapse class="in-data-flux-sidebar-on-desktop:not-in-data-flux-sidebar-collapsed-desktop:-mr-2" />
        </flux:sidebar.header>

        <flux:sidebar.nav>
            <flux:sidebar.group :heading="__('Menú')">
                <flux:sidebar.item icon="layout-grid" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                    {{ __('Dashboard') }}
                </flux:sidebar.item>
                <flux:sidebar.item icon="map-pin" :href="route('destinos.index')" :current="request()->routeIs('destinos*')" wire:navigate>
                    {{ __('Destinos') }}
                </flux:sidebar.item>
            </flux:sidebar.group>
        </flux:sidebar.nav>
    </flux:sidebar>

    <!-- ========== CONTENIDO PRINCIPAL CENTRADO ========== -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{ $slot }}
    </main>

    @persist('toast')
        <flux:toast.group>
            <flux:toast />
        </flux:toast.group>
    @endpersist

    @fluxScripts

    <script>
        // Lógica para alternar el tema (claro/oscuro)
        (function() {
            const themeToggle = document.getElementById('theme-toggle');
            const html = document.documentElement;

            function setTheme(theme) {
                if (theme === 'dark') {
                    html.classList.add('dark');
                    localStorage.setItem('theme', 'dark');
                } else {
                    html.classList.remove('dark');
                    localStorage.setItem('theme', 'light');
                }
            }

            // Al cargar, aplicar tema guardado
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme) {
                setTheme(savedTheme);
            } else {
                // Opcional: detectar preferencia del sistema
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                setTheme(prefersDark ? 'dark' : 'light');
            }

            // Evento del botón
            themeToggle.addEventListener('click', () => {
                const isDark = html.classList.contains('dark');
                setTheme(isDark ? 'light' : 'dark');
            });
        })();
    </script>
</body>
</html>