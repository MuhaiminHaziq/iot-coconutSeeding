<div class="bg-white rounded-xl shadow-sm border p-5">
    <h3 class="text-base font-semibold text-gray-800 mb-3">ML Decision & Mitigation Alerts</h3>
    <div class="space-y-2.5">
        @foreach($alerts as $index => $alert)
            <div class="p-3.5 rounded-lg border flex flex-wrap items-center justify-between gap-3 transition {{ $alert['resolved'] ? 'bg-gray-50 border-gray-200 opacity-60' : 'bg-amber-50 border-amber-200' }}">
                <div>
                    <span class="text-xs font-bold uppercase text-amber-800">[{{ $alert['type'] }}]</span>
                    <span class="text-xs text-gray-500 ml-2">{{ $alert['time'] }}</span>
                    <p class="text-sm text-gray-800 mt-0.5">{{ $alert['message'] }}</p>
                </div>
                @if(!$alert['resolved'])
                    <button wire:click="resolve({{ $index }})"
                        class="px-3 py-1.5 text-xs font-medium bg-white border border-gray-300 rounded-lg hover:bg-gray-100">
                        Acknowledge
                    </button>
                @else
                    <span class="text-xs font-medium text-gray-400">Acknowledged</span>
                @endif
            </div>
        @endforeach
    </div>
</div>