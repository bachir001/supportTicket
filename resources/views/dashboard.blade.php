<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Dashboard') }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(($mode ?? 'manager') === 'manager')
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4">
                    @foreach(['new','assigned','in_progress','awaiting_client','resolved','closed'] as $s)
                        <div class="bg-white shadow sm:rounded-lg p-4">
                            <div class="text-sm text-gray-500 capitalize">{{ str_replace('_',' ', $s) }}</div>
                            <div class="text-2xl font-semibold">{{ $counts[$s] ?? 0 }}</div>
                        </div>
                    @endforeach
                </div>

                <div class="bg-white shadow sm:rounded-lg">
                    <div class="p-6">
                        <div class="font-medium mb-3">Recently Reassigned Tickets</div>
                        <div class="divide-y">
                            @forelse($recentAssignments as $a)
                                <div class="py-3 text-sm">
                                    <a class="text-indigo-600 hover:underline" href="{{ route('tickets.show', $a->ticket) }}">#{{ $a->ticket->id }} — {{ $a->ticket->title }}</a>
                                    <div class="text-gray-600">
                                        {{ $a->created_at }} — by <span class="font-medium">{{ $a->assignedBy->name }}</span>
                                        to <span class="font-medium">{{ $a->assignedTo->name }}</span>
                                        @if($a->note)
                                            <span class="text-gray-500">(Note: {{ $a->note }})</span>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="py-6 text-gray-500 text-sm">No recent assignments.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4">
                    @foreach(['new','assigned','in_progress','awaiting_client','resolved','closed'] as $s)
                        <div class="bg-white shadow sm:rounded-lg p-4">
                            <div class="text-sm text-gray-500 capitalize">{{ str_replace('_',' ', $s) }}</div>
                            <div class="text-2xl font-semibold">{{ $counts[$s] ?? 0 }}</div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
