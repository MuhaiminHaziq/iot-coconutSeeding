<div wire:poll.5s class="bg-[#0b162c]/80 backdrop-blur-2xl rounded-[24px] border border-white/[0.08] shadow-[inset_0_1px_0_0_rgba(255,255,255,0.06),0_20px_50px_-15px_rgba(0,0,0,0.65)] p-6">
    @php $alerts = $alerts ?? collect(); @endphp

    <div class="flex items-center justify-between mb-4">
        <div>
            <h3 class="text-base font-semibold text-white">System Mitigation Alerts</h3>
            <p class="text-xs text-slate-400 mt-0.5">Automated safety triggers and threshold warnings</p>
        </div>
    </div>

    <div class="overflow-x-auto rounded-2xl border border-white/[0.07] bg-[#070f20]/60">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-white/[0.08] bg-white/[0.03] text-[11px] font-semibold text-slate-400 uppercase tracking-wider">
                    <th class="py-3.5 px-4">Time</th>
                    <th class="py-3.5 px-4">Condition</th>
                    <th class="py-3.5 px-4">Mitigation Message</th>
                    <th class="py-3.5 px-4">Status</th>
                    <th class="py-3.5 px-4 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/[0.06] text-sm">
                @forelse ($alerts as $alert)
                    <tr class="hover:bg-white/[0.03] transition">
                        <td class="py-3.5 px-4 text-slate-400 whitespace-nowrap tabular-nums">
                            {{ $alert->created_at->format('Y-m-d H:i:s') }}
                        </td>
                        <td class="py-3.5 px-4 font-semibold text-white whitespace-nowrap">
                            {{ $alert->condition_type }}
                        </td>
                        <td class="py-3.5 px-4 text-slate-300">
                            {{ $alert->message }}
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            @if ($alert->is_resolved)
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-400/15 text-emerald-300 border border-emerald-400/25">
                                    Resolved
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-rose-400/15 text-rose-300 border border-rose-400/25">
                                    Active
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            @if (!$alert->is_resolved)
                                <button type="button"
                                        wire:click="resolveAlert({{ $alert->id }})"
                                        class="px-3 py-1 rounded-xl text-xs font-semibold bg-blue-600 text-white hover:bg-blue-500 transition cursor-pointer">
                                    Mark Resolved
                                </button>
                            @else
                                <span class="text-xs text-slate-600">&mdash;</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-10 px-4 text-center text-sm text-slate-500">
                            No system alerts recorded yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>