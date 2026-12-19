<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Coconut Nursery Dashboard</title>
    <script>
        if (localStorage.getItem('theme') === 'light') {
            document.documentElement.classList.remove('dark');
        } else {
            document.documentElement.classList.add('dark');
        }
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
        };

        window.toggleTheme = function () {
            const html = document.documentElement;
            const isDark = !html.classList.contains('dark');
            html.classList.toggle('dark', isDark);
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            window.dispatchEvent(new CustomEvent('theme-changed', { detail: { isDark } }));
        };
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @livewireStyles
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "SF Pro Display", "SF Pro Text", "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
    </style>
</head>
<body class="bg-[#f7f3ea] dark:bg-[#06110b] text-stone-800 dark:text-stone-100 min-h-screen flex flex-col justify-between selection:bg-emerald-500 selection:text-white relative overflow-x-hidden transition-colors duration-300">

    @include('partials.coconut-bg')

    {{-- Frosted Coconut Top Navbar --}}
    <nav class="sticky top-0 z-30 bg-[#fdfbf7]/85 dark:bg-[#08160e]/85 backdrop-blur-xl border-b border-stone-200/80 dark:border-[#e8d8be]/[0.09] px-6 py-4 transition-colors duration-300">
        <div class="max-w-7xl mx-auto flex justify-between items-center gap-4">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-[10px] bg-gradient-to-b from-emerald-500 to-emerald-800 shadow-[0_4px_14px_rgba(16,185,129,0.4)] flex items-center justify-center ring-1 ring-amber-200/30">
                    {{-- Coconut Palm Icon --}}
                    <svg class="w-4 h-4 text-amber-50" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21V10m-4 11h8M12 10c0-3.5-2.5-6-6.5-6.5M12 10c0-3.5 2.5-6 6.5-6.5M12 10c-2.5-1.5-5.5-1-8 1.5M12 10c2.5-1.5 5.5-1 8 1.5" />
                        <circle cx="10.2" cy="12.2" r="1.4" fill="currentColor" stroke="none" />
                        <circle cx="13.8" cy="12.2" r="1.4" fill="currentColor" stroke="none" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-[15px] sm:text-base font-semibold tracking-tight text-stone-900 dark:text-stone-50">
                        Smart Coconut Seedling IoT Monitor
                    </h1>
                </div>
            </div>

            <div class="flex items-center gap-2.5 sm:gap-3">
                <span class="hidden sm:inline-flex items-center gap-1.5 text-xs font-medium bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border border-emerald-500/30 dark:border-emerald-400/25 px-3 py-1 rounded-full">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 dark:bg-emerald-400 shadow-[0_0_6px_rgba(52,211,153,0.9)]"></span>
                    TiDB Cloud Live
                </span>

                {{-- Light / Dark Mode Toggle --}}
                <button type="button"
                        onclick="toggleTheme()"
                        aria-label="Toggle color theme"
                        class="inline-flex items-center gap-1.5 text-xs font-medium bg-stone-200/75 hover:bg-stone-300/75 dark:bg-[#e8d8be]/[0.07] dark:hover:bg-[#e8d8be]/[0.14] active:scale-[0.98] text-stone-700 dark:text-stone-200 px-3 py-1.5 rounded-xl border border-stone-300/80 dark:border-[#e8d8be]/[0.12] transition cursor-pointer">
                    {{-- Sun Icon (shown in Dark Mode to switch to Light) --}}
                    <svg class="w-3.5 h-3.5 text-amber-300 hidden dark:block" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                    </svg>
                    <span class="hidden dark:inline">Light</span>

                    {{-- Moon Icon (shown in Light Mode to switch to Dark) --}}
                    <svg class="w-3.5 h-3.5 text-emerald-700 block dark:hidden" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                    </svg>
                    <span class="inline dark:hidden">Dark</span>
                </button>

                <span class="text-xs font-medium text-stone-600 dark:text-stone-300 hidden md:inline px-1">
                    {{ auth()->user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="text-xs font-medium bg-stone-200/75 hover:bg-stone-300/75 dark:bg-[#e8d8be]/[0.07] dark:hover:bg-[#e8d8be]/[0.14] active:scale-[0.98] text-stone-800 dark:text-stone-200 px-3.5 py-1.5 rounded-xl border border-stone-300/80 dark:border-[#e8d8be]/[0.12] transition cursor-pointer">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    {{-- Main Dashboard Content --}}
    <main class="relative z-10 flex-1 w-full max-w-7xl mx-auto p-6 space-y-6">
        <livewire:nursery-monitor />
        <livewire:actuator-override />
        <livewire:alert-log-table />
    </main>

    <footer class="relative z-10 text-center text-[11px] text-stone-500 py-6">
        haziq orang subang bestari &bull; Coconut Nursery Automation System
    </footer>

    @livewireScripts
</body>
</html>