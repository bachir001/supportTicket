<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Edit Ticket') }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6">
                @if ($errors->any())
                    <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
                        <ul class="list-disc ms-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form id="ticket-update-form" action="{{ route('tickets.update', $ticket) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    @if(auth()->user()->role === 'client')
                        <div>
                            <x-input-label for="title" value="Title" />
                            <x-text-input id="title" name="title" type="text" class="block w-full mt-1" value="{{ old('title', $ticket->title) }}" maxlength="255" />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="body" value="Issue Details" />
                            <textarea id="body" name="body" class="block w-full mt-1 border-gray-300 rounded" rows="6">{{ old('body', $ticket->body) }}</textarea>
                            <x-input-error :messages="$errors->get('body')" class="mt-2" />
                        </div>
                    @endif

                    @if(in_array(auth()->user()->role, ['employee','manager']))
                        @if($ticket->current_assignee_id)
                            <div>
                                <x-input-label for="status" value="Status" />
                                <select id="status" name="status" class="w-full border-gray-300 rounded">
                                    @foreach(['assigned','in_progress','awaiting_client','resolved','closed'] as $s)
                                        <option value="{{ $s }}" @selected(old('status', $ticket->status) === $s)>{{ str_replace('_',' ', $s) }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('status')" class="mt-2" />
                            </div>
                        @else
                            <div class="text-sm text-gray-500">Assign this ticket to an employee to update its status.</div>
                        @endif
                    @endif

                </form>

                @if(auth()->user()->role === 'client' && auth()->id() === $ticket->client_id)
                    <div class="mt-8 border-t pt-6">
                        <div class="text-sm text-gray-500 mb-2">Photos</div>
                        <div class="flex flex-wrap gap-3 mb-4">
                            @forelse($ticket->photos as $photo)
                                <div class="relative">
                                    <a href="{{ asset('storage/'.$photo->path) }}" target="_blank">
                                        <img src="{{ asset('storage/'.$photo->path) }}" class="h-24 w-24 object-cover rounded border" />
                                    </a>
                                    <form action="{{ url('tickets/'.$ticket->id.'/photos/'.$photo->id) }}" method="POST" class="mt-1 text-center">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 text-xs hover:underline">Remove</button>
                                    </form>
                                </div>
                            @empty
                                <div class="text-gray-500 text-sm">No photos uploaded.</div>
                            @endforelse
                        </div>

                        <form action="{{ url('tickets/'.$ticket->id.'/photos') }}" method="POST" enctype="multipart/form-data" class="space-y-2">
                            @csrf
                            <div>
                                <x-input-label for="photos" value="Upload Photos" />
                                <input id="photos" name="photos[]" type="file" accept="image/*" multiple class="block w-full mt-1" />
                                <p class="text-sm text-gray-500 mt-1">Up to 3 images, 3MB each.</p>
                                <x-input-error :messages="$errors->get('photos.*')" class="mt-2" />
                            </div>
                            <x-primary-button>Upload</x-primary-button>
                        </form>
                    </div>
                @endif

                <div class="mt-6 flex justify-end">
                    <x-primary-button form="ticket-update-form">Save</x-primary-button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
