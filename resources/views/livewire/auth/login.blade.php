<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — Smart Coconut Nursery</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "SF Pro Display", "SF Pro Text", "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
    </style>
</head>
<body class="bg-[#060d1f] text-slate-100 min-h-screen flex flex-col justify-between selection:bg-blue-500 selection:text-white relative overflow-hidden">

    {{-- Deep Blue Ambient Glow Orbs --}}
    <div class="pointer-events-none fixed inset-0 overflow-hidden">
        <div class="absolute -top-36 left-1/2 -translate-x-1/2 w-[720px] h-[400px] rounded-full bg-gradient-to-tr from-blue-600/25 via-sky-500/15 to-transparent blur-3xl"></div>
        <div class="absolute -bottom-36 right-1/4 w-[540px] h-[340px] rounded-full bg-gradient-to-tl from-indigo-900/40 via-blue-900/20 to-transparent blur-3xl"></div>
    </div>

    {{-- Minimalist Top Bar --}}
    <header class="relative z-10 w-full px-6 py-5">
        <div class="max-w-5xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <span class="w-2 h-2 rounded-full bg-sky-400 shadow-[0_0_8px_rgba(56,189,248,0.8)]"></span>
                <span class="text-xs font-semibold tracking-tight text-slate-200">
                    Smart Coconut Seedling IoT
                </span>
            </div>
            <span class="text-xs font-medium text-slate-400">
                SGG CN16 Farm
            </span>
        </div>
    </header>

    {{-- Main Centered Dark Frosted Card --}}
    <main class="relative z-10 flex-1 flex items-center justify-center px-4 py-8">
        <div class="w-full max-w-[400px]">
            <div class="bg-[#0d1930]/80 backdrop-blur-2xl rounded-[28px] border border-white/[0.08] shadow-[0_25px_70px_-15px_rgba(0,0,0,0.7)] p-8 sm:p-10">

                {{-- Apple Squircle App Icon & Title --}}
                <div class="flex flex-col items-center text-center mb-8">
                    <div class="w-16 h-16 rounded-[18px] bg-gradient-to-b from-blue-500 to-blue-700 shadow-[0_12px_28px_-5px_rgba(37,99,235,0.55)] flex items-center justify-center mb-5 ring-1 ring-white/15">
                        <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0012 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75z" />
                        </svg>
                    </div>

                    <h1 class="text-[24px] font-semibold tracking-[-0.02em] text-white">
                        Nursery Control
                    </h1>
                    <p class="text-[14px] text-slate-400 mt-1 leading-relaxed">
                        Sign in with your operator ID to manage sensors &amp; actuators.
                    </p>
                </div>

                {{-- Error Alert Pill --}}
                @if ($errors->any())
                    <div class="mb-6 flex items-center gap-2.5 px-4 py-3 rounded-2xl bg-rose-950/60 border border-rose-500/30 text-[13px] text-rose-300 font-medium">
                        <svg class="w-4 h-4 shrink-0 text-rose-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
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
                        <label for="name" class="block text-[12px] font-medium text-slate-300 mb-1.5 ml-1">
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
                               class="w-full h-12 px-4 rounded-2xl bg-[#070f20]/90 border border-white/[0.1] text-[15px] text-white placeholder-slate-500 transition-all duration-200 focus:bg-[#09142b] focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/20">
                    </div>

                    {{-- Password Field with Toggle --}}
                    <div>
                        <label for="password" class="block text-[12px] font-medium text-slate-300 mb-1.5 ml-1">
                            Password
                        </label>
                        <div class="relative">
                            <input type="password"
                                   id="password"
                                   name="password"
                                   required
                                   autocomplete="current-password"
                                   placeholder="••••••••"
                                   class="w-full h-12 pl-4 pr-11 rounded-2xl bg-[#070f20]/90 border border-white/[0.1] text-[15px] text-white placeholder-slate-500 transition-all duration-200 focus:bg-[#09142b] focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/20">

                            <button type="button"
                                    onclick="togglePassword()"
                                    aria-label="Toggle password visibility"
                                    class="absolute inset-y-0 right-0 px-3.5 flex items-center text-slate-400 hover:text-white transition cursor-pointer">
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
                                class="w-full h-12 rounded-2xl bg-blue-600 hover:bg-blue-500 active:scale-[0.99] text-white text-[15px] font-medium tracking-[-0.01em] shadow-[0_8px_24px_-4px_rgba(37,99,235,0.55)] transition-all duration-150 flex items-center justify-center gap-2 cursor-pointer">
                            <span>Continue</span>
                            <svg class="w-4