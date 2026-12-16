<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Coconut Nursery Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
<body class="bg-[#060d1f] text-slate-100 min-h-screen flex flex-col justify-between selection:bg-blue-500 selection:text-white relative overflow-x-hidden">

    {{-- Ambient Deep Blue Glow Orbs --}}
    <div class="pointer-events-none fixed inset-0 overflow-hidden">
        <div class="absolute -top-40 left-1/4 w-[760px] h-[420px] rounded-full bg-gradient-to-tr from-blue-600/20 via-sky-500/10 to-transparent blur-3xl"></div>
        <div class="absolute top-1/2 -right-32 w-[600px] h-[400px] rounded-full bg-gradient-to-tl from-indigo-900/35 via-blue-900/15 to-transparent blur-3xl"></div>
    </div>

    {{-- Frosted Dark-Blue Top Navbar --}}
    <nav class="sticky top-0 z-30 bg-[#081126]/80 backdrop-blur-xl border-b border-white/[0.08] px-6 py-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center gap-4">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-[10px] bg-gradient-to-b from-blue-500 to-blue-700 shadow-[0_4px_14px_rgba(37,99,235,0.5)] flex items-center justify-center ring-1 ring-white/15">
                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0012 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-[15px] sm:text-base font-semibold tracking-tight text-white">
                        Smart Coconut Seedling IoT Monitor
                    </h1>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <span class="hidden sm:inline-flex items-center gap-1.5 text-xs font-medium bg-sky-500/15 text-sky-300 border border-sky-400/25 px-3 py-1 rounded-full">
                    <span class="w-1.5 h-1.5 rounded-full bg-sky-400 shadow-[0_0_6px_rgba(56,189,248,0.9)]"></span>
                    TiDB Cloud Live
                </span>

                <span class="text-xs font-medium text-slate-300 hidden md:inline px-1">
                    {{ auth()->user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="text-xs font-medium bg-white/[0.07] hover:bg-white/[0.13] active:scale-[0.98] text-slate-200 px-3.5 py-1.5 rounded-xl border border-white/[0.1] transition cursor-pointer">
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

    <footer class="relative z-10 text-center text-[11px] text-slate-500 py-6">
        haziq orang subang bestari &bull; Coconut Nursery Automation System
    </footer>

    @livewireScripts
</body>
</html>