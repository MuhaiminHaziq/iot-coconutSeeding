<div wire:poll.5s class="bg-white/85 dark:bg-[#0c1d14]/80 backdrop-blur-2xl rounded-[24px] border border-stone-200/90 dark:border-[#e8d8be]/[0.09] shadow-[0_12px_36px_-12px_rgba(68,51,34,0.08)] dark:shadow-[inset_0_1px_0_0_rgba(232,216,190,0.07),0_20px_50px_-15px_rgba(0,0,0,0.65)] p-6 transition-colors duration-300">
    @php $alerts = $alerts ?? collect(); @endphp

    <div class="flex items-center justify-between mb-4">
        <div>
            <h3 class="text-base font-semibold text-stone-900 dark:text-stone-50">System Mitigation Alerts</h3>
            <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Automated safety triggers and threshold warnings</p>
        </div>
    </div>

    <div class="overflow-x-auto rounded-2xl border border-stone-200/90 dark:border-[#e8d8be]/[0.08] bg-[#faf7f0]/80 dark:bg-[#07140d]/65">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-stone-200/90 dark:border-[#e8d8be]/[0.09] bg-[#f3ede0]/80 dark:bg-[#e8d8be]/[0.03] text-[11px] font-semibold text-stone-500 dark:text-stone-400 uppercase tracking-wider">
                    <th class="py-3.5 px-4">Time</th>
                    <th class="py-3.5 px-4">Condition</th>
                    <th class="py-3.5 px-4">Mitigation Message</th>
                    <th class="py-3.5 px-4">Status</th>
                    <th class="py-3.5 px-4 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-200/70 dark:divide-[#e8d8be]/[0.06] text-sm">
                @forelse ($alerts as $alert)
                    <tr class="hover:bg-stone-200/40 dark:hover:bg-[#e8d8be]/[0.03] transition">
                        <td class="py-3.5 px-4 text-stone-500 dark:text-stone-400 whitespace-nowrap tabular-nums">
                            {{ $alert->created_at->format('Y-m-d H:i:s') }}
                        </td>
                        <td class="py-3.5 px-4 font-semibold text-stone-900 dark:text-stone-100 whitespace-nowrap">
                            {{ $alert->condition_type }}
                        </td>
                        <td class="py-3.5 px-4 text-stone-700 dark:text-stone-300">
                            {{ $alert->message }}
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            @if ($alert->is_resolved)
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border border-emerald-500/30 dark:border-emerald-400/25">
                                    Resolved
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-500/15 text-amber-700 dark:text-amber-300 border border-amber-500/30 dark:border-amber-400/25">
                                    Active
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            @if (!$alert->is_resolved)
                                <button type="button"
                                        wire:click="resolveAlert({{ $alert->id }})"
                                        class="px-3 py-1 rounded-xl text-xs font-semibold bg-emerald-600 text-white hover:bg-emerald-500 transition cursor-pointer">
                                    Mark Resolved
                                </button>
                            @else
                                <span class="text-xs text-stone-400 dark:text-stone-600">&mdash;</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-10 px-4 text-center text-sm text-stone-500">
                            No system alerts recorded yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>