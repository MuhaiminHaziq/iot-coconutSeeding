<div wire:poll.5s class="bg-white/85 dark:bg-[#0c1d14]/80 backdrop-blur-2xl rounded-[24px] border border-stone-200/90 dark:border-[#e8d8be]/[0.09] shadow-[0_12px_36px_-12px_rgba(68,51,34,0.08)] dark:shadow-[inset_0_1px_0_0_rgba(232,216,190,0.07),0_20px_50px_-15px_rgba(0,0,0,0.65)] p-6 transition-colors duration-300">
    @php
        $device       = $device ?? null;
        $networks     = $networks ?? [];
        $currentSsid  = $device?->wifi_ssid;
        $currentRssi  = $device?->wifi_rssi;
        $status       = $device?->wifi_update_status ?? 'idle';
        $pendingSsid  = $device?->pending_wifi_ssid;
        $isOnline     = $device?->isOnline() ?? false;

        $signalLabel = null;
        $signalClass = 'text-stone-500 dark:text-stone-400';
        if ($currentRssi !== null) {
            if ($currentRssi >= -60) {
                $signalLabel = 'Strong';
                $signalClass = 'text-emerald-600 dark:text-emerald-400';
            } elseif ($currentRssi >= -75) {
                $signalLabel = 'Good';
                $signalClass = 'text-amber-600 dark:text-amber-400';
            } else {
                $signalLabel = 'Weak';
                $signalClass = 'text-rose-600 dark:text-rose-400';
            }
        }
    @endphp

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-start gap-3">
            <div class="w-10 h-10 rounded-2xl shrink-0 flex items-center justify-center border {{ $isOnline ? 'bg-emerald-500/12 border-emerald-500/25 text-emerald-700 dark:text-emerald-300' : 'bg-stone-200/70 border-stone-300/80 text-stone-500 dark:bg-[#e8d8be]/[0.05] dark:border-[#e8d8be]/[0.1] dark:text-stone-400' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.288 15.038a5.25 5.25 0 017.424 0M5.106 11.856c3.807-3.808 9.98-3.808 13.788 0M1.924 8.674c5.565-5.565 14.587-5.565 20.152 0M12.53 18.22l-.53.53-.53-.53a.75.75 0 011.06 0z" />
                </svg>
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h3 class="text-base font-semibold text-stone-900 dark:text-stone-50">ESP32 Wi-Fi Settings</h3>

                    @if ($status === 'pending')
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-500/15 text-amber-700 dark:text-amber-300 border border-amber-500/30">
                            Pending: {{ $pendingSsid }}
                        </span>
                    @elseif ($status === 'applied')
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border border-emerald-500/30">
                            Switched
                        </span>
                    @elseif ($status === 'failed')
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-rose-500/15 text-rose-700 dark:text-rose-300 border border-rose-500/30">
                            Failed (Rolled Back)
                        </span>
                    @endif
                </div>

                <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">
                    @if ($currentSsid)
                        Connected to <span class="font-semibold text-stone-800 dark:text-stone-200">{{ $currentSsid }}</span>
                        @if ($currentRssi !== null)
                            &middot; <span class="font-medium {{ $signalClass }}">{{ $signalLabel }} ({{ $currentRssi }} dBm)</span>
                        @endif
                    @else
                        Waiting for ESP32 to report its current Wi-Fi network
                    @endif
                </p>
            </div>
        </div>

        <button type="button"
                wire:click="togglePanel"
                class="self-start sm:self-center px-4 py-2 rounded-xl text-xs font-semibold border transition cursor-pointer {{ $expanded ? 'bg-stone-200/80 text-stone-800 border-stone-300 dark:bg-[#e8d8be]/[0.08] dark:text-stone-100 dark:border-[#e8d8be]/[0.15]' : 'bg-emerald-600 text-white border-emerald-600 hover:bg-emerald-500 shadow-[0_4px_14px_rgba(16,185,129,0.35)]' }}">
            {{ $expanded ? 'Hide Settings' : 'Change Wi-Fi' }}
        </button>
    </div>

    @if ($expanded)
        <div class="mt-5 pt-5 border-t border-stone-200/80 dark:border-[#e8d8be]/[0.08] space-y-4">
            @if ($feedbackMessage)
                <div class="px-4 py-2.5 rounded-2xl text-xs font-medium bg-emerald-50 text-emerald-800 border border-emerald-300/80 dark:bg-emerald-950/50 dark:text-emerald-300 dark:border-emerald-500/30">
                    {{ $feedbackMessage }}
                </div>
            @endif

            @if (!$isOnline)
                <div class="px-4 py-2.5 rounded-2xl text-xs font-medium bg-amber-50 text-amber-800 border border-amber-300/80 dark:bg-amber-950/40 dark:text-amber-200 dark:border-amber-500/30">
                    ESP32 is currently offline. A queued switch will only apply after it comes back online. For offline setup, connect your phone to the <strong>CoconutNursery-Setup</strong> hotspot (or hold the ESP32 <strong>BOOT</strong> button for 3 seconds).
                </div>
            @endif

            <form wire:submit="queueWifiSwitch" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <div class="md:col-span-5">
                    <label for="wifi-ssid-select" class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">
                        Available 2.4 GHz Network
                    </label>
                    <select id="wifi-ssid-select"
                            wire:model.live="selectedSsid"
                            class="w-full h-11 px-3.5 rounded-2xl bg-[#f5f0e6] dark:bg-[#07140d]/90 border border-stone-300/90 dark:border-[#e8d8be]/[0.12] text-sm text-stone-900 dark:text-stone-100 focus:border-emerald-600 focus:outline-none focus:ring-4 focus:ring-emerald-500/20">
                        <option value="">-- Select a scanned Wi-Fi --</option>
                        @foreach ($networks as $net)
                            @php
                                $netSsid = $net['ssid'] ?? '';
                                $netRssi = $net['rssi'] ?? null;
                                $isOpen  = !empty($net['open']);
                            @endphp
                            @if ($netSsid !== '')
                                <option value="{{ $netSsid }}">
                                    {{ $netSsid }}
                                    @if ($netRssi !== null) ({{ $netRssi }} dBm) @endif
                                    @if ($isOpen) [Open] @endif
                                </option>
                            @endif
                        @endforeach
                        <option value="__custom__">+ Enter custom / hidden SSID</option>
                    </select>
                </div>

                @if ($selectedSsid === '__custom__')
                    <div class="md:col-span-3">
                        <label for="wifi-custom-ssid" class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">
                            Custom Wi-Fi Name
                        </label>
                        <input id="wifi-custom-ssid"
                               type="text"
                               wire:model="customSsid"
                               maxlength="32"
                               placeholder="Enter 2.4 GHz SSID"
                               class="w-full h-11 px-3.5 rounded-2xl bg-[#f5f0e6] dark:bg-[#07140d]/90 border border-stone-300/90 dark:border-[#e8d8be]/[0.12] text-sm text-stone-900 dark:text-stone-100 focus:border-emerald-600 focus:outline-none focus:ring-4 focus:ring-emerald-500/20">
                    </div>
                @endif

                <div class="{{ $selectedSsid === '__custom__' ? 'md:col-span-4' : 'md:col-span-5' }}">
                    <label for="wifi-password" class="block text-xs font-medium text-stone-700 dark:text-stone-300 mb-1.5">
                        Wi-Fi Password <span class="text-stone-400 font-normal">(encrypted, never shown again)</span>
                    </label>
                    <input id="wifi-password"
                           type="{{ $showPassword ? 'text' : 'password' }}"
                           wire:model="password"
                           maxlength="63"
                           autocomplete="new-password"
                           placeholder="Leave blank if open network"
                           class="w-full h-11 px-3.5 rounded-2xl bg-[#f5f0e6] dark:bg-[#07140d]/90 border border-stone-300/90 dark:border-[#e8d8be]/[0.12] text-sm text-stone-900 dark:text-stone-100 focus:border-emerald-600 focus:outline-none focus:ring-4 focus:ring-emerald-500/20">
                </div>

                <div class="md:col-span-2 flex items-center gap-2">
                    <button type="submit"
                            class="w-full h-11 px-4 rounded-2xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold shadow-sm transition cursor-pointer">
                        Switch Wi-Fi
                    </button>
                </div>
            </form>

            <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] text-stone-500 dark:text-stone-400">
                <label class="inline-flex items-center gap-1.5 cursor-pointer select-none">
                    <input type="checkbox" wire:model.live="showPassword" class="rounded border-stone-300 text-emerald-600 focus:ring-emerald-500">
                    <span>Show password while typing</span>
                </label>

                @if ($status === 'pending')
                    <button type="button"
                            wire:click="cancelPendingSwitch"
                            class="text-rose-600 dark:text-rose-400 hover:underline font-semibold cursor-pointer">
                        Cancel pending switch
                    </button>
                @endif
            </div>

            @error('ssid')
                <p class="text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
            @enderror
            @error('password')
                <p class="text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
            @enderror

            <p class="text-[11px] text-stone-400 dark:text-stone-500">
                ESP32 only supports 2.4 GHz Wi-Fi. Nearby networks refresh roughly every 5 minutes. If the new password is wrong, the ESP32 automatically rolls back to its previous working network.
            </p>
        </div>
    @endif
</div>
