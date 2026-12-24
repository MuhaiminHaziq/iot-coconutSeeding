{{-- Floating Glass Bottom Navigation --}}
@php
    $navItems = [
        ['route' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'home'],
        ['route' => 'telemetry', 'label' => 'Recent Telemetry & ML Outputs', 'icon' => 'table'],
        ['route' => 'alerts', 'label' => 'System Mitigation Alerts', 'icon' => 'bell'],
    ];
@endphp

<style>
    .bottom-nav-indicator {
        transition: transform 320ms cubic-bezier(0.34, 1.45, 0.64, 1);
    }

    .bottom-nav-indicator.is-static {
        transition: none;
    }
</style>

<nav aria-label="Main navigation" class="fixed bottom-4 left-1/2 z-50 -translate-x-1/2">
    <div data-bottom-nav class="relative flex items-center gap-1.5 sm:gap-2 rounded-full border border-white/15 bg-[#131813]/80 px-2.5 py-2 shadow-[0_20px_50px_-10px_rgba(0,0,0,0.75),inset_0_1px_0_rgba(255,255,255,0.16)] backdrop-blur-2xl ring-1 ring-black/30">
        {{-- Sliding active bubble --}}
        <span data-nav-indicator
              aria-hidden="true"
              class="bottom-nav-indicator is-static pointer-events-none absolute left-0 top-1/2 z-0 flex h-12 w-12 sm:h-14 sm:w-14 -translate-y-1/2 items-center justify-center rounded-full bg-white/[0.14] text-white ring-1 ring-white/15 shadow-[inset_0_1px_2px_rgba(255,255,255,0.18)] will-change-transform">
            <span class="flex h-7 w-7 items-center justify-center rounded-[9px] bg-white"></span>
        </span>

        @foreach ($navItems as $item)
            @php $active = request()->routeIs($item['route']); @endphp
            <a href="{{ route($item['route']) }}"
               title="{{ $item['label'] }}"
               aria-label="{{ $item['label'] }}"
               data-nav-item
               @if ($active) aria-current="page" @endif
               class="relative z-10 flex h-12 w-12 sm:h-14 sm:w-14 items-center justify-center rounded-full transition-colors duration-300 active:scale-95 {{ $active ? 'text-stone-900' : 'text-stone-300 hover:bg-white/10 hover:text-white' }}">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    @switch($item['icon'])
                        @case('home')
                            <path d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                            @break
                        @case('table')
                            <path d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 01-1.125-1.125V6.375c0-.621.504-1.125 1.125-1.125h17.25c.621 0 1.125.504 1.125 1.125v12a1.125 1.125 0 01-1.125 1.125m-17.25 0h17.25M3.75 9h16.5m-16.5 4.5h16.5M9 9v10.5m6-10.5v10.5" />
                            @break
                        @case('bell')
                            <path d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                            @break
                    @endswitch
                </svg>
            </a>
        @endforeach
    </div>
</nav>

<script>
    (function () {
        const nav = document.querySelector('[data-bottom-nav]');
        if (!nav) return;

        const indicator = nav.querySelector('[data-nav-indicator]');
        const items = Array.from(nav.querySelectorAll('[data-nav-item]'));
        if (!indicator || items.length === 0) return;

        let activeItem = nav.querySelector('[data-nav-item][aria-current="page"]') || items[0];
        let navigating = false;

        const positionOf = (item) => item.getBoundingClientRect().left - nav.getBoundingClientRect().left - nav.clientLeft;

        function moveIndicator(item, animate) {
            if (!item) return;
            indicator.classList.toggle('is-static', !animate);
            indicator.style.width = item.getBoundingClientRect().width + 'px';
            indicator.style.height = item.getBoundingClientRect().height + 'px';
            indicator.style.transform = `translate3d(${positionOf(item)}px, -50%, 0)`;
        }

        function setActive(item) {
            items.forEach((el) => {
                const isActive = el === item;
                el.classList.toggle('text-stone-900', isActive);
                el.classList.remove('text-stone-300', 'hover:bg-white/10', 'hover:text-white');
                if (!isActive) {
                    el.classList.add('text-stone-300', 'hover:bg-white/10', 'hover:text-white');
                }
                if (isActive) {
                    el.setAttribute('aria-current', 'page');
                } else {
                    el.removeAttribute('aria-current');
                }
            });
        }

        // Place the indicator on the active item without animating on first paint.
        moveIndicator(activeItem, false);
        requestAnimationFrame(() => {
            moveIndicator(activeItem, false);
            requestAnimationFrame(() => indicator.classList.remove('is-static'));
        });

        window.addEventListener('load', () => moveIndicator(activeItem, false));
        window.addEventListener('resize', () => moveIndicator(activeItem, false));
        window.addEventListener('pageshow', () => {
            const current = nav.querySelector('[data-nav-item][aria-current="page"]') || items[0];
            activeItem = current;
            moveIndicator(activeItem, false);
            navigating = false;
        });

        items.forEach((item) => {
            item.addEventListener('click', (event) => {
                if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
                    return;
                }
                if (item === activeItem || navigating) {
                    event.preventDefault();
                    return;
                }

                const href = item.href;
                event.preventDefault();
                navigating = true;
                activeItem = item;

                // Slide the circle to the clicked item first, then navigate.
                moveIndicator(item, true);

                window.setTimeout(() => setActive(item), 270);
                window.setTimeout(() => {
                    window.location.href = href;
                }, 340);
            });
        });
    })();
</script>
