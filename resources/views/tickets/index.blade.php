<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Tickets') }}</h2>
            @can('create', App\Models\Ticket::class)
                <a href="{{ route('tickets.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">New Ticket</a>
            @endcan
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="GET" action="{{ route('tickets.index') }}" class="mb-4 grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="text-sm text-gray-600">Status</label>
                            <select name="status" class="w-full border-gray-300 rounded">
                                <option value="">All</option>
                                @foreach(['new','assigned','in_progress','awaiting_client','resolved','closed'] as $s)
                                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ str_replace('_',' ', $s) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="text-sm text-gray-600">Search</label>
                            <input type="text" name="q" value="{{ request('q') }}" class="w-full border-gray-300 rounded" placeholder="Title or issue..." />
                        </div>
                        <div>
                            <label class="text-sm text-gray-600">Sort</label>
                            <select name="sort" class="w-full border-gray-300 rounded">
                                <option value="latest" @selected(request('sort','latest')==='latest')>Latest</option>
                                <option value="oldest" @selected(request('sort')==='oldest')>Oldest</option>
                            </select>
                        </div>
                        <div class="sm:col-span-3 flex items-center gap-3">
                            <x-primary-button>Filter</x-primary-button>
                            <a href="{{ route('tickets.index') }}" class="text-sm text-gray-600 hover:underline">Clear</a>
                        </div>
                    </form>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Client</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Assignee</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($tickets as $ticket)
                                    <tr>
                                        <td class="px-4 py-2">
                                            <a href="{{ route('tickets.show', $ticket) }}" class="text-indigo-600 hover:underline">{{ $ticket->title }}</a>
                                            <div class="text-xs text-gray-500">Updated {{ $ticket->updated_at->diffForHumans() }}</div>
                                        </td>
                                        <td class="px-4 py-2"><span class="px-2 py-1 text-xs rounded bg-gray-100">{{ str_replace('_',' ', $ticket->status) }}</span></td>
                                        <td class="px-4 py-2">{{ optional($ticket->client)->name }}</td>
                                        <td class="px-4 py-2">{{ optional($ticket->currentAssignee)->name ?? '-' }}</td>
                                        <td class="px-4 py-2 text-right space-x-2">
                                            <a href="{{ route('tickets.show', $ticket) }}" class="text-gray-700 hover:underline">View</a>
                                            @can('update', $ticket)
                                                <a href="{{ route('tickets.edit', $ticket) }}" class="text-indigo-600 hover:underline">Edit</a>
                                            @endcan
                                            @can('delete', $ticket)
                                                <form action="{{ route('tickets.destroy', $ticket) }}" method="POST" class="inline" onsubmit="return confirm('Delete this ticket?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="text-red-600 hover:underline">Delete</button>
                                                </form>
                                            @endcan
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">No tickets found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">{{ $tickets->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
