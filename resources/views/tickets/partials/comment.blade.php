@php $role = auth()->user()->role; $isInternal = (bool)$comment->internal; @endphp
@if(!($isInternal && $role === 'client'))
<div class="border rounded p-3">
    <div class="text-sm text-gray-600 flex items-center justify-between">
        <div>
            <span class="font-medium">{{ $comment->user->name }}</span>
            <span class="ml-2">{{ $comment->created_at }}</span>
        </div>
        @if($isInternal)
            <span class="px-2 py-0.5 text-xs rounded bg-yellow-100 text-yellow-800">Internal</span>
        @endif
    </div>
    <div class="mt-2 whitespace-pre-line">{{ $comment->body }}</div>

    <div class="mt-2 flex items-center gap-3 text-xs text-gray-600">
        @can('comment', $ticket)
            <details>
                <summary class="cursor-pointer hover:underline">Reply</summary>
                <form action="{{ url('tickets/'.$ticket->id.'/comments') }}" method="POST" class="mt-2 space-y-2">
                    @csrf
                    <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                    <textarea name="body" rows="2" class="w-full border-gray-300 rounded" required></textarea>
                    @if(in_array(auth()->user()->role, ['employee','manager']))
                        @if($isInternal)
                            <input type="hidden" name="internal" value="1">
                            <div class="text-xs text-yellow-700">Reply will be internal.</div>
                        @else
                            <label class="inline-flex items-center space-x-2">
                                <input type="checkbox" name="internal" value="1" class="rounded border-gray-300">
                                <span>Internal</span>
                            </label>
                        @endif
                    @endif
                    <div>
                        <x-primary-button>Reply</x-primary-button>
                    </div>
                </form>
            </details>
        @endcan

        @if(auth()->id() === $comment->user_id || auth()->user()->role === 'manager')
            <details>
                <summary class="cursor-pointer hover:underline">Edit</summary>
                <form action="{{ url('tickets/'.$ticket->id.'/comments/'.$comment->id) }}" method="POST" class="mt-2 space-y-2">
                    @csrf
                    @method('PUT')
                    <textarea name="body" rows="2" class="w-full border-gray-300 rounded" required>{{ $comment->body }}</textarea>
                    @if(in_array(auth()->user()->role, ['employee','manager']))
                        <label class="inline-flex items-center space-x-2">
                            <input type="checkbox" name="internal" value="1" class="rounded border-gray-300" @checked($comment->internal)>
                            <span>Internal</span>
                        </label>
                    @endif
                    <div>
                        <x-primary-button>Save</x-primary-button>
                    </div>
                </form>
            </details>
            <form action="{{ url('tickets/'.$ticket->id.'/comments/'.$comment->id) }}" method="POST" onsubmit="return confirm('Delete this comment?');">
                @csrf
                @method('DELETE')
                <button class="text-red-600 hover:underline" type="submit">Delete</button>
            </form>
        @endif
    </div>

    @if($comment->children && $comment->children->count())
        <div class="mt-3 ms-6 space-y-3">
            @foreach($comment->children as $child)
                @include('tickets.partials.comment', ['ticket' => $ticket, 'comment' => $child])
            @endforeach
        </div>
    @endif
</div>
@endif
