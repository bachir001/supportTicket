<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $ticket->title }}</h2>
            <div class="flex items-center space-x-2">
                <span class="px-2 py-1 text-xs rounded bg-gray-100 capitalize">{{ str_replace('_',' ', $ticket->status) }}</span>
                @can('update', $ticket)
                    <a href="{{ route('tickets.edit', $ticket) }}" class="inline-flex items-center px-3 py-1.5 bg-indigo-600 text-white rounded hover:bg-indigo-700">Edit</a>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
            @endif

            <div class="bg-white shadow sm:rounded-lg">
                <div class="p-6">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <div class="lg:col-span-2 space-y-4">
                            <div>
                                <div class="text-sm text-gray-500">Client</div>
                                <div class="text-gray-900">{{ $ticket->client->name }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-500">Current Assignee</div>
                                <div class="text-gray-900">{{ $ticket->currentAssignee->name ?? '-' }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-500">Issue</div>
                                <div class="prose max-w-none">{!! nl2br(e($ticket->body)) !!}</div>
                            </div>

                            

                            <div>
                                <div class="text-sm text-gray-500 mb-2">Photos</div>
                                <div class="flex flex-wrap gap-3">
                                    @forelse($ticket->photos as $photo)
                                        <a href="{{ asset('storage/'.$photo->path) }}" target="_blank">
                                            <img src="{{ asset('storage/'.$photo->path) }}" class="h-24 w-24 object-cover rounded border" />
                                        </a>
                                    @empty
                                        <div class="text-gray-500 text-sm">No photos uploaded.</div>
                                    @endforelse
                                </div>
                            </div>

                            <div>
                                <div class="text-sm text-gray-500">Status</div>
                                <div class="mt-1">
                                    <span class="px-2 py-1 text-xs rounded bg-gray-100 capitalize">{{ str_replace('_',' ', $ticket->status) }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-6">
                            @if(isset($employees) && count($employees))
                                <div class="bg-gray-50 border rounded p-4">
                                    <div class="font-medium mb-2">Assign/Reassign</div>
                                    <form action="{{ url('tickets/'.$ticket->id.'/assign') }}" method="POST" class="space-y-3">
                                        @csrf
                                        <div>
                                            <x-input-label for="assigned_to" value="Employee" />
                                            <select id="assigned_to" name="assigned_to" class="w-full border-gray-300 rounded" required>
                                                <option value="">Select employee...</option>
                                                @foreach($employees as $emp)
                                                    @if($ticket->current_assignee_id !== $emp->id)
                                                        <option value="{{ $emp->id }}">{{ $emp->name }} ({{ $emp->email }})</option>
                                                    @endif
                                                @endforeach
                                            </select>
                                            <x-input-error :messages="$errors->get('assigned_to')" class="mt-2" />
                                        </div>
                                        <div>
                                            <x-input-label for="note" value="Note (optional)" />
                                            <textarea id="note" name="note" class="w-full border-gray-300 rounded" rows="2"></textarea>
                                        </div>
                                        <x-primary-button>Assign</x-primary-button>
                                    </form>
                                </div>
                            @endif

                            <div class="bg-gray-50 border rounded p-4">
                                <div class="font-medium mb-2">Assignment History</div>
                                <div class="space-y-3 max-h-64 overflow-auto">
                                    @forelse($ticket->assignments as $a)
                                        <div class="text-sm text-gray-700">
                                            <span class="font-medium">{{ $a->created_at }}</span> —
                                            Assigned by <span class="font-medium">{{ $a->assignedBy->name }}</span>
                                            to <span class="font-medium">{{ $a->assignedTo->name }}</span>
                                            @if($a->note)
                                                <div class="text-gray-500">Note: {{ $a->note }}</div>
                                            @endif
                                        </div>
                                    @empty
                                        <div class="text-gray-500 text-sm">No assignments yet.</div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow sm:rounded-lg">
                <div class="p-6">
                    <div class="font-medium mb-3">Comments</div>
                    <div class="space-y-4">
                        @php $role = auth()->user()->role; @endphp
                        @forelse($ticket->comments->where('parent_id', null) as $comment)
                            @php $isInternal = (bool)$comment->internal; @endphp
                            @if($isInternal && $role === 'client')
                                @continue
                            @endif
                            @include('tickets.partials.comment', ['ticket' => $ticket, 'comment' => $comment])
                        @empty
                            <div class="text-gray-500 text-sm">No comments yet.</div>
                        @endforelse
                    </div>

                    @can('comment', $ticket)
                        <form action="{{ url('tickets/'.$ticket->id.'/comments') }}" method="POST" class="mt-4 space-y-3">
                            @csrf
                            <div>
                                <x-input-label for="body" value="Add Comment" />
                                <textarea id="body" name="body" class="w-full border-gray-300 rounded" rows="3" required></textarea>
                                <x-input-error :messages="$errors->get('body')" class="mt-2" />
                            </div>
                            @if(in_array(auth()->user()->role, ['employee','manager']))
                                <label class="inline-flex items-center space-x-2">
                                    <input type="checkbox" name="internal" value="1" class="rounded border-gray-300">
                                    <span>Internal</span>
                                </label>
                            @endif
                            <div>
                                <x-primary-button>Post Comment</x-primary-button>
                            </div>
                        </form>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
