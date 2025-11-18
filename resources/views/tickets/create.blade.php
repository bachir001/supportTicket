<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Create Ticket') }}</h2>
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

                <form action="{{ route('tickets.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <x-input-label for="title" value="Title" />
                        <x-text-input id="title" name="title" type="text" class="block w-full mt-1" value="{{ old('title') }}" required maxlength="255" />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="body" value="Issue Details" />
                        <textarea id="body" name="body" class="block w-full mt-1 border-gray-300 rounded" rows="6" required>{{ old('body') }}</textarea>
                        <x-input-error :messages="$errors->get('body')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="photos" value="Screenshots (optional)" />
                        <input id="photos" name="photos[]" type="file" accept="image/*" multiple class="block w-full mt-1" />
                        <p class="text-sm text-gray-500 mt-1">Up to 3 images, 3MB each.</p>
                        <div id="photos-list" class="mt-2 space-y-1"></div>
                        <x-input-error :messages="$errors->get('photos.*')" class="mt-2" />
                    </div>

                    <script>
                        const photosInput = document.getElementById('photos');
                        const photosList = document.getElementById('photos-list');
                        const dt = new DataTransfer();
                        function renderList() {
                            photosList.innerHTML = '';
                            Array.from(dt.files).forEach((file, idx) => {
                                const row = document.createElement('div');
                                row.className = 'flex items-center justify-between text-sm';
                                const name = document.createElement('span');
                                name.textContent = file.name;
                                const btn = document.createElement('button');
                                btn.type = 'button';
                                btn.className = 'text-red-600 hover:underline';
                                btn.textContent = 'Remove';
                                btn.addEventListener('click', () => {
                                    const newDT = new DataTransfer();
                                    Array.from(dt.files).forEach((f, i) => { if (i !== idx) newDT.items.add(f); });
                                    dt.items.clear();
                                    Array.from(newDT.files).forEach(f => dt.items.add(f));
                                    photosInput.files = dt.files;
                                    renderList();
                                });
                                row.appendChild(name);
                                row.appendChild(btn);
                                photosList.appendChild(row);
                            });
                        }
                        photosInput.addEventListener('change', () => {
                            Array.from(photosInput.files).forEach(f => {
                                if (dt.files.length < 3) dt.items.add(f);
                            });
                            photosInput.value = '';
                            photosInput.files = dt.files;
                            renderList();
                        });
                    </script>

                    <div class="flex justify-end">
                        <x-primary-button>Create</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
