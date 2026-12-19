{{-- Tropical Coconut Nursery Ambient Background (Swaying Palms & Falling Leaves) --}}
<style>
    @keyframes palmSwayLeft {
        0%, 100% {
            transform: rotate(-1.8deg) skewX(0deg);
        }
        50% {
            transform: rotate(2.4deg) skewX(0.8deg);
        }
    }

    @keyframes palmSwayRight {
        0%, 100% {
            transform: rotate(2deg) skewX(0deg);
        }
        50% {
            transform: rotate(-2.2deg) skewX(-0.8deg);
        }
    }

    @keyframes coconutLeafFall {
        0% {
            transform: translate3d(0, -10vh, 0) rotate(0deg);
            opacity: 0;
        }
        10% {
            opacity: var(--leaf-opacity, 0.32);
        }
        35% {
            transform: translate3d(28px, 30vh, 0) rotate(75deg);
        }
        70% {
            transform: translate3d(-24px, 70vh, 0) rotate(165deg);
        }
        90% {
            opacity: var(--leaf-opacity, 0.32);
        }
        100% {
            transform: translate3d(18px, 112vh, 0) rotate(250deg);
            opacity: 0;
        }
    }

    .animate-palm-left {
        transform-origin: 25% 100%;
        animation: palmSwayLeft 9s ease-in-out infinite;
    }

    .animate-palm-right {
        transform-origin: 75% 100%;
        animation: palmSwayRight 10.5s ease-in-out infinite;
    }

    .coconut-leaf {
        position: absolute;
        top: -40px;
        will-change: transform, opacity;
        animation-name: coconutLeafFall;
        animation-timing-function: ease-in-out;
        animation-iteration-count: infinite;
    }

    .coconut-leaf-1 { left: 10%; animation-duration: 16s; animation-delay: -3s;  --leaf-opacity: 0.35; }
    .coconut-leaf-2 { left: 24%; animation-duration: 20s; animation-delay: -11s; --leaf-opacity: 0.28; }
    .coconut-leaf-3 { left: 42%; animation-duration: 18s; animation-delay: -6s;  --leaf-opacity: 0.32; }
    .coconut-leaf-4 { left: 61%; animation-duration: 22s; animation-delay: -15s; --leaf-opacity: 0.25; }
    .coconut-leaf-5 { left: 76%; animation-duration: 17s; animation-delay: -8s;  --leaf-opacity: 0.34; }
    .coconut-leaf-6 { left: 89%; animation-duration: 19s; animation-delay: -13s; --leaf-opacity: 0.30; }

    @media (prefers-reduced-motion: reduce) {
        .animate-palm-left,
        .animate-palm-right,
        .coconut-leaf {
            animation: none !important;
        }
        .coconut-leaf {
            display: none;
        }
    }
</style>

<div class="pointer-events-none fixed inset-0 overflow-hidden z-0" aria-hidden="true">
    {{-- Ambient Tropical Canopy & Coconut Husk Glow Orbs --}}
    <div class="absolute -top-40 left-1/4 w-[760px] h-[420px] rounded-full bg-gradient-to-tr from-emerald-400/20 via-lime-300/15 to-transparent dark:from-emerald-600/20 dark:via-lime-400/10 blur-3xl"></div>
    <div class="absolute top-1/2 -right-32 w-[620px] h-[420px] rounded-full bg-gradient-to-tl from-amber-400/20 via-emerald-300/15 to-transparent dark:from-amber-700/20 dark:via-emerald-900/25 blur-3xl"></div>

    {{-- Left Swaying Coconut Palm Tree --}}
    <div class="animate-palm-left absolute -bottom-6 -left-16 sm:-left-8 w-[260px] sm:w-[340px] lg:w-[400px] opacity-[0.14] dark:opacity-[0.16] text-emerald-700 dark:text-emerald-400">
        <svg viewBox="0 0 360 520" fill="none" class="w-full h-auto">
            <path d="M55 520 C75 390, 115 260, 178 145 L196 150 C142 268, 108 395, 92 520 Z" fill="url(#palmTrunkLeft)" />
            <path d="M63 475 Q82 472 97 478 M71 430 Q90 427 104 433 M81 385 Q100 382 114 388 M93 340 Q112 337 125 343 M108 295 Q126 292 138 298 M124 250 Q142 247 154 253 M143 205 Q160 202 171 208"
                  stroke="#1c1917" stroke-width="2.5" stroke-linecap="round" opacity="0.45" />

            {{-- Coconuts Cluster --}}
            <circle cx="177" cy="156" r="10" fill="#78553a" />
            <circle cx="195" cy="158" r="10.5" fill="#5c3f28" />
            <circle cx="186" cy="167" r="9.5" fill="#8c6343" />

            {{-- Palm Fronds --}}
            <path d="M186 146 C140 95, 72 98, 22 142 C72 122, 132 124, 184 150 Z" fill="currentColor" />
            <path d="M186 145 C148 72, 92 48, 36 66 C88 70, 138 92, 185 148 Z" fill="currentColor" opacity="0.85" />
            <path d="M188 145 C186 78, 162 34, 126 14 C154 46, 172 88, 187 147 Z" fill="currentColor" opacity="0.75" />
            <path d="M189 146 C225 78, 274 52, 326 68 C276 74, 230 96, 189 149 Z" fill="currentColor" opacity="0.9" />
            <path d="M190 148 C242 104, 298 112, 344 156 C294 134, 242 130, 189 151 Z" fill="currentColor" />
            <path d="M188 150 C226 138, 268 164, 292 212 C258 180, 224 162, 187 152 Z" fill="currentColor" opacity="0.7" />
            <path d="M184 150 C142 142, 102 168, 82 218 C114 184, 148 164, 185 152 Z" fill="currentColor" opacity="0.7" />

            <defs>
                <linearGradient id="palmTrunkLeft" x1="60" y1="520" x2="195" y2="145" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#5c3f28" />
                    <stop offset="100%" stop-color="#276749" />
                </linearGradient>
            </defs>
        </svg>
    </div>

    {{-- Right Swaying Coconut Palm Tree --}}
    <div class="animate-palm-right hidden sm:block absolute -bottom-8 -right-14 lg:-right-6 w-[300px] lg:w-[380px] opacity-[0.12] dark:opacity-[0.14] text-teal-700 dark:text-teal-400">
        <svg viewBox="0 0 360 520" fill="none" class="w-full h-auto">
            <path d="M305 520 C285 385, 242 255, 176 135 L158 140 C215 262, 250 392, 268 520 Z" fill="url(#palmTrunkRight)" />
            <path d="M297 475 Q278 472 263 478 M288 430 Q269 427 255 433 M277 385 Q258 382 244 388 M264 340 Q245 337 232 343 M249 295 Q231 292 219 298 M232 250 Q214 247 202 253 M212 205 Q195 202 184 208"
                  stroke="#1c1917" stroke-width="2.5" stroke-linecap="round" opacity="0.45" />

            {{-- Coconuts Cluster --}}
            <circle cx="176" cy="147" r="10" fill="#78553a" />
            <circle cx="158" cy="150" r="10.5" fill="#5c3f28" />
            <circle cx="167" cy="159" r="9.5" fill="#8c6343" />

            {{-- Palm Fronds --}}
            <path d="M168 137 C215 86, 285 90, 336 135 C285 114, 224 116, 170 141 Z" fill="currentColor" />
            <path d="M168 136 C206 64, 264 40, 320 58 C268 62, 218 84, 169 139 Z" fill="currentColor" opacity="0.85" />
            <path d="M166 136 C168 70, 192 26, 228 8 C200 40, 182 80, 167 138 Z" fill="currentColor" opacity="0.75" />
            <path d="M165 137 C128 70, 78 44, 26 60 C76 66, 122 88, 165 140 Z" fill="currentColor" opacity="0.9" />
            <path d="M164 139 C112 96, 56 104, 10 148 C60 126, 112 122, 165 142 Z" fill="currentColor" />
            <path d="M166 141 C128 130, 86 156, 62 204 C96 172, 130 154, 167 143 Z" fill="currentColor" opacity="0.7" />
            <path d="M170 141 C212 134, 252 160, 272 210 C240 176, 206 156, 169 143 Z" fill="currentColor" opacity="0.7" />

            <defs>
                <linearGradient id="palmTrunkRight" x1="300" y1="520" x2="160" y2="135" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#5c3f28" />
                    <stop offset="100%" stop-color="#234e52" />
                </linearGradient>
            </defs>
        </svg>
    </div>

    {{-- Falling Coconut Palm Leaflets --}}
    @php
        $fallingLeaves = [
            ['class' => 'coconut-leaf-1 w-5 h-7 text-emerald-600 dark:text-emerald-400'],
            ['class' => 'coconut-leaf-2 w-4 h-6 text-lime-700 dark:text-lime-300'],
            ['class' => 'coconut-leaf-3 w-5 h-7 text-teal-600 dark:text-teal-300'],
            ['class' => 'coconut-leaf-4 w-4 h-6 text-emerald-700 dark:text-emerald-300'],
            ['class' => 'coconut-leaf-5 w-5 h-7 text-amber-700 dark:text-amber-300'],
            ['class' => 'coconut-leaf-6 w-4 h-6 text-emerald-600 dark:text-emerald-400'],
        ];
    @endphp

    @foreach ($fallingLeaves as $leaf)
        <div class="coconut-leaf {{ $leaf['class'] }}">
            <svg viewBox="0 0 24 36" fill="none" class="w-full h-full">
                <path d="M12 1 C17 9, 17 24, 12 35 C7 24, 7 9, 12 1 Z" fill="currentColor" />
                <path d="M12 3 L12 33" stroke="#1c1917" stroke-width="1.2" stroke-linecap="round" opacity="0.4" />
            </svg>
        </div>
    @endforeach
</div>