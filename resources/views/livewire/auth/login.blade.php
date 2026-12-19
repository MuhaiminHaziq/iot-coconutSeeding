<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — Smart Coconut Nursery</title>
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
        };
    </script>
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

    {{-- Minimalist Top Bar --}}
    <header class="relative z-10 w-full px-6 py-5">
        <div class="max-w-5xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <span class="w-2 h-2 rounded-full bg-emerald-500 dark:bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.85)]"></span>
                <span class="text-xs font-semibold tracking-tight text-stone-800 dark:text-stone-200">
                    Smart Coconut Seedling IoT
                </span>
            </div>

            <div class="flex items-center gap-3">
                <span class="text-xs font-medium text-amber-800/80 dark:text-amber-200/70">
                    SGG CN16 Farm
                </span>

                <button type="button"
                        onclick="toggleTheme()"
                        aria-label="Toggle color theme"
                        class="inline-flex items-center gap-1.5 text-xs font-medium bg-white/80 hover:bg-white dark:bg-[#e8d8be]/[0.07] dark:hover:bg-[#e8d8be]/[0.14] text-stone-700 dark:text-stone-200 px-2.5 py-1 rounded-xl border border-stone-200/90 dark:border-[#e8d8be]/[0.12] transition cursor-pointer">
                    <svg class="w-3.5 h-3.5 text-amber-300 hidden dark:block" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                    </svg>
                    <svg class="w-3.5 h-3.5 text-emerald-700 block dark:hidden" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                    </svg>
                </button>
            </div>
        </div>
    </header>

    {{-- Main Content: Login Card + Team Credits --}}
    <main class="relative z-10 flex-1 flex flex-col items-center justify-center px-4 py-8 space-y-12">

        {{-- Centered Frosted Coconut Login Card --}}
        <div class="w-full max-w-[400px]">
            <div class="bg-white/85 dark:bg-[#0c1d14]/85 backdrop-blur-2xl rounded-[28px] border border-stone-200/90 dark:border-[#e8d8be]/[0.1] shadow-[0_24px_60px_-15px_rgba(68,51,34,0.14)] dark:shadow-[inset_0_1px_0_0_rgba(232,216,190,0.08),0_25px_70px_-15px_rgba(0,0,0,0.75)] p-8 sm:p-10 transition-colors duration-300">

                {{-- Coconut Palm Squircle Icon & Title --}}
                <div class="flex flex-col items-center text-center mb-8">
                    <div class="w-16 h-16 rounded-[18px] bg-gradient-to-b from-emerald-500 to-emerald-800 shadow-[0_12px_28px_-5px_rgba(16,185,129,0.45)] flex items-center justify-center mb-5 ring-1 ring-amber-200/30">
                        <svg class="w-8 h-8 text-amber-50" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21V10m-4 11h8M12 10c0-3.5-2.5-6-6.5-6.5M12 10c0-3.5 2.5-6 6.5-6.5M12 10c-2.5-1.5-5.5-1-8 1.5M12 10c2.5-1.5 5.5-1 8 1.5" />
                            <circle cx="10.2" cy="12.2" r="1.4" fill="currentColor" stroke="none" />
                            <circle cx="13.8" cy="12.2" r="1.4" fill="currentColor" stroke="none" />
                        </svg>
                    </div>

                    <h1 class="text-[24px] font-semibold tracking-[-0.02em] text-stone-900 dark:text-stone-50">
                        Coconut Nursery Control
                    </h1>
                    <p class="text-[14px] text-stone-500 dark:text-stone-400 mt-1 leading-relaxed">
                        Sign in with your operator ID to manage sensors &amp; actuators.
                    </p>
                </div>

                {{-- Error Alert Pill --}}
                @if ($errors->any())
                    <div class="mb-6 flex items-center gap-2.5 px-4 py-3 rounded-2xl bg-rose-50 dark:bg-rose-950/60 border border-rose-300 dark:border-rose-500/30 text-[13px] text-rose-700 dark:text-rose-300 font-medium">
                        <svg class="w-4 h-4 shrink-0 text-rose-500 dark:text-rose-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                        </svg>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                {{-- Login Form --}}
                <form method="POST" action="{{ route('login.submit') }}" class="space-y-4" onsubmit="handleSubmit(this)">
                    @csrf

                    {{-- Username Field --}}
                    <div>
                        <label for="name" class="block text-[12px] font-medium text-stone-700 dark:text-stone-300 mb-1.5 ml-1">
                            Operator Username
                        </label>
                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               required
                               autofocus
                               autocomplete="username"
                               placeholder="admin"
                               class="w-full h-12 px-4 rounded-2xl bg-[#f5f0e6] dark:bg-[#07140d]/90 border border-stone-300/90 dark:border-[#e8d8be]/[0.12] text-[15px] text-stone-900 dark:text-stone-100 placeholder-stone-400 dark:placeholder-stone-500 transition-all duration-200 focus:bg-white dark:focus:bg-[#091b12] focus:border-emerald-600 dark:focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-500/20">
                    </div>

                    {{-- Password Field with Toggle --}}
                    <div>
                        <label for="password" class="block text-[12px] font-medium text-stone-700 dark:text-stone-300 mb-1.5 ml-1">
                            Password
                        </label>
                        <div class="relative">
                            <input type="password"
                                   id="password"
                                   name="password"
                                   required
                                   autocomplete="current-password"
                                   placeholder="••••••••"
                                   class="w-full h-12 pl-4 pr-11 rounded-2xl bg-[#f5f0e6] dark:bg-[#07140d]/90 border border-stone-300/90 dark:border-[#e8d8be]/[0.12] text-[15px] text-stone-900 dark:text-stone-100 placeholder-stone-400 dark:placeholder-stone-500 transition-all duration-200 focus:bg-white dark:focus:bg-[#091b12] focus:border-emerald-600 dark:focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-500/20">

                            <button type="button"
                                    onclick="togglePassword()"
                                    aria-label="Toggle password visibility"
                                    class="absolute inset-y-0 right-0 px-3.5 flex items-center text-stone-500 dark:text-stone-400 hover:text-stone-900 dark:hover:text-stone-100 transition cursor-pointer">
                                <svg id="eye-open" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <svg id="eye-closed" class="w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- Submit Button --}}
                    <div class="pt-2">
                        <button type="submit"
                                id="submit-btn"
                                class="w-full h-12 rounded-2xl bg-emerald-600 hover:bg-emerald-500 active:scale-[0.99] text-white text-[15px] font-medium tracking-[-0.01em] shadow-[0_8px_24px_-4px_rgba(16,185,129,0.45)] transition-all duration-150 flex items-center justify-center gap-2 cursor-pointer">
                            <span>Continue</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Project Team Credits Section --}}
        @php
            $teamGroups = [
                [
                    'division'    => 'Software Deployment & Machine Learning',
                    'subtitle'    => 'Cloud Architecture, Dashboard & Decision Tree Engine',
                    'accent'      => 'emerald',
                    'members'     => [
                        [
                            'name'     => 'Muhaimin Haziq',
                            'role'     => 'Cloud Deployment & Backend',
                            'initials' => 'N1',
                            'photo'    => asset('images/team/haziq.png'),
                        ],
                        [
                            'name'     => 'Adib Aqeel',
                            'role'     => 'Machine Learning & Telemetry',
                            'initials' => 'N2',
                            'photo'    => asset('images/team/adib.png'),
                        ],
                    ],
                ],
                [
                    'division'    => 'Hardware & Product Mockup',
                    'subtitle'    => 'ESP32 Sensor Integration, Actuators & Nursery Enclosure',
                    'accent'      => 'amber',
                    'members'     => [
                        [
                            'name'     => 'Adam Mauil',
                            'role'     => 'IoT Firmware & Circuitry',
                            'badge'    => 'Team Lead',
                            'initials' => 'N3',
                            'photo'    => asset('images/team/mau.png'),
                        ],
                        [
                            'name'     => 'Mohamad Hanief',
                            'role'     => 'Product Mockup & Fabrication',
                            'initials' => 'N4',
                            'photo'    => asset('images/team/anep.png'),
                        ],
                    ],
                ],
            ];
        @endphp

        <section aria-labelledby="credits-heading" class="w-full max-w-5xl mx-auto">
            {{-- Section Header with Hairline Dividers --}}
            <div class="flex items-center gap-4 mb-6">
                <div class="h-px flex-1 bg-gradient-to-r from-transparent via-stone-300 dark:via-[#e8d8be]/[0.14] to-transparent"></div>
                <div class="text-center">
                    <span id="credits-heading" class="text-[11px] font-semibold uppercase tracking-[0.18em] text-emerald-700 dark:text-emerald-300/90">
                        Project Engineering Team
                    </span>
                </div>
                <div class="h-px flex-1 bg-gradient-to-r from-transparent via-stone-300 dark:via-[#e8d8be]/[0.14] to-transparent"></div>
            </div>

            {{-- 2-Column Division Grid --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                @foreach ($teamGroups as $group)
                    @php
                        $isEmerald = $group['accent'] === 'emerald';
                    @endphp

                    <div class="bg-white/80 dark:bg-[#0c1d14]/80 backdrop-blur-2xl rounded-[26px] border border-stone-200/90 dark:border-[#e8d8be]/[0.1] shadow-[0_16px_40px_-15px_rgba(68,51,34,0.1)] dark:shadow-[inset_0_1px_0_0_rgba(232,216,190,0.07),0_20px_50px_-15px_rgba(0,0,0,0.65)] p-6 transition-all duration-300">
                        {{-- Division Header --}}
                        <div class="flex items-start gap-3.5 pb-5 mb-5 border-b border-stone-200/80 dark:border-[#e8d8be]/[0.08]">
                            <div class="w-10 h-10 rounded-2xl shrink-0 flex items-center justify-center border {{ $isEmerald ? 'bg-emerald-500/12 border-emerald-500/25 text-emerald-700 dark:text-emerald-300' : 'bg-amber-500/12 border-amber-500/25 text-amber-700 dark:text-amber-300' }}">
                                @if ($isEmerald)
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5" />
                                    </svg>
                                @else
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 3v1.5M4.5 8.25H3m18 0h-1.5M4.5 12H3m18 0h-1.5m-15 3.75H3m18 0h-1.5M8.25 19.5V21M12 3v1.5m0 15V21m3.75-18v1.5m0 15V21m-9-1.5h10.5a2.25 2.25 0 002.25-2.25V6.75a2.25 2.25 0 00-2.25-2.25H6.75A2.25 2.25 0 004.5 6.75v10.5a2.25 2.25 0 002.25 2.25z" />
                                    </svg>
                                @endif
                            </div>

                            <div>
                                <h2 class="text-[15px] font-semibold tracking-tight text-stone-900 dark:text-stone-50">
                                    {{ $group['division'] }}
                                </h2>
                                <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">
                                    {{ $group['subtitle'] }}
                                </p>
                            </div>
                        </div>

                        {{-- 2 Member Cards inside Each Division (Square Photo Top, Name & Role Below) --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach ($group['members'] as $member)
                                <div class="relative group flex flex-col items-center text-center pt-9 pb-5 px-4 rounded-[22px] bg-[#f5f0e6]/85 hover:bg-white dark:bg-[#07140d]/80 dark:hover:bg-[#0b1f14] border border-stone-200/85 dark:border-[#e8d8be]/[0.08] transition-all duration-200 hover:-translate-y-0.5">

                                    {{-- Top-Left Floating Team Lead Badge (Clear of Portrait) --}}
                                    @if (!empty($member['badge']))
                                        <span class="absolute top-2.5 left-2.5 z-10 inline-flex items-center px-2 py-1 rounded-full text-[8.5px] leading-none font-bold uppercase tracking-wider bg-rose-500/15 text-rose-700 dark:text-rose-300 border border-rose-500/35 dark:border-rose-400/35 shadow-[0_4px_12px_-3px_rgba(244,63,94,0.45)]">
                                            {{ $member['badge'] }}
                                        </span>
                                    @endif

                                    {{-- Rounded-Square Portrait Frame --}}
                                    <div class="w-28 h-28 sm:w-32 sm:h-32 rounded-[22px] p-1.5 mb-4 bg-white dark:bg-[#0c1d14] border {{ $isEmerald ? 'border-emerald-500/30 dark:border-emerald-400/25 shadow-[0_8px_24px_-8px_rgba(16,185,129,0.28)]' : 'border-amber-500/30 dark:border-amber-400/25 shadow-[0_8px_24px_-8px_rgba(245,158,11,0.25)]' }} transition-transform duration-200 group-hover:scale-[1.02]">
                                        <div class="w-full h-full rounded-[16px] overflow-hidden bg-white dark:bg-[#10251a] flex items-center justify-center">
                                            <img src="{{ $member['photo'] }}"
                                                alt="{{ $member['name'] }}"
                                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                                class="w-full h-full object-cover object-top">
                                            <span style="display: none;"
                                                class="w-full h-full items-center justify-center text-base font-bold tracking-wide {{ $isEmerald ? 'text-emerald-700 dark:text-emerald-300' : 'text-amber-700 dark:text-amber-300' }}">
                                                {{ $member['initials'] }}
                                            </span>
                                        </div>
                                    </div>

                                    {{-- Full Name Below --}}
                                    <p class="text-[13px] sm:text-sm font-semibold text-stone-900 dark:text-stone-100 leading-snug">
                                        {{ $member['name'] }}
                                    </p>

                                    {{-- Role Pill Below Name --}}
                                    <span class="mt-2 inline-block px-3 py-1 rounded-full text-[11px] font-medium border {{ $isEmerald ? 'bg-emerald-500/12 text-emerald-700 dark:text-emerald-300 border-emerald-500/25 dark:border-emerald-400/20' : 'bg-amber-500/12 text-amber-800 dark:text-amber-300 border-amber-500/25 dark:border-amber-400/20' }}">
                                        {{ $member['role'] }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </main>

    <footer class="relative z-10 w-full px-6 py-5 text-[11px] text-stone-500">
        <div class="max-w-5xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 text-center sm:text-left">
            <span>ITT569 &bull; Smart Coconut Seedling Automation</span>
            <span>Developed by Muhaimin</span>
        </div>
    </footer>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const eyeOpen = document.getElementById('eye-open');
            const eyeClosed = document.getElementById('eye-closed');
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            eyeOpen.classList.toggle('hidden', isHidden);
            eyeClosed.classList.toggle('hidden', !isHidden);
        }

        function handleSubmit(form) {
            const btn = form.querySelector('#submit-btn');
            if (btn) {
                btn.disabled = true;
                btn.classList.add('opacity-75', 'cursor-wait');
                btn.querySelector('span').textContent = 'Signing in...';
            }
        }
    </script>
</body>
</html>