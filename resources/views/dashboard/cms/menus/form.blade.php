<x-app-layout>
    <x-header-title :title="$menu->exists ? 'Edit Menu' : 'Add Menu'" />

    <div class="mt-5 rounded border bg-white p-6 shadow">
        @if ($errors->any())
            <div class="mb-5 rounded border border-red-400 bg-red-50 px-4 py-3 text-red-700" role="alert">
                <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        <form id="cms-menu-form" method="POST"
            action="{{ $menu->exists ? route('admin.cms.menus.update', $menu) : route('admin.cms.menus.store') }}"
            class="space-y-6">
            @csrf
            @if ($menu->exists) @method('PUT') @endif

            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block font-medium" for="name">Menu name</label>
                    <input class="input input-bordered w-full" id="name" name="name" maxlength="120"
                        value="{{ old('name', $menu->name) }}" required>
                    @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="mb-1 block font-medium" for="location">Display location</label>
                    <select class="select select-bordered w-full" id="location" name="location">
                        <option value="">Do not display on the website</option>
                        <option value="header" @selected(old('location', $menu->location) === 'header')>Header navigation</option>
                        <option value="footer" @selected(old('location', $menu->location) === 'footer')>Footer quick links</option>
                        <option value="footer_services" @selected(old('location', $menu->location) === 'footer_services')>Footer services</option>
                        <option value="footer_legal" @selected(old('location', $menu->location) === 'footer_legal')>Footer policies and legal links</option>
                    </select>
                    @error('location')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <section>
                <div class="mb-3 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-xl font-semibold">Menu items</h2>
                        <p class="text-sm text-gray-500">Set the numeric order to reorder links. Select a top-level item to create a submenu.</p>
                    </div>
                    <button class="btn btn-outline btn-success" id="add-item" type="button">Add item</button>
                </div>
                @error('items')<p class="mb-3 text-sm text-red-600">{{ $message }}</p>@enderror
                <div id="cms-menu-items" class="space-y-3">
                    @foreach (old('items', $items->toArray()) as $item)
                        @include('dashboard.cms.menus.item-row', ['item' => $item])
                    @endforeach
                </div>
            </section>

            <template id="cms-menu-item-template">
                @include('dashboard.cms.menus.item-row', ['item' => []])
            </template>

            <div class="flex justify-end gap-3">
                <a class="btn btn-neutral" href="{{ route('admin.cms.menus.index') }}">Cancel</a>
                <button class="btn btn-primary" type="submit">{{ $menu->exists ? 'Save Changes' : 'Create Menu' }}</button>
            </div>
        </form>
    </div>

    <script>
        (() => {
            const form = document.getElementById('cms-menu-form');
            const items = document.getElementById('cms-menu-items');
            const template = document.getElementById('cms-menu-item-template');
            const updateNames = () => {
                Array.from(items.children).forEach((row, index) => {
                    row.querySelectorAll('[data-field]').forEach((field) => {
                        field.name = `items[${index}][${field.dataset.field}]`;
                    });
                });
            };

            document.getElementById('add-item').addEventListener('click', () => {
                items.appendChild(template.content.cloneNode(true));
                updateNames();
            });
            items.addEventListener('click', (event) => {
                const row = event.target.closest('[data-menu-item]');
                if (row && event.target.closest('[data-remove-item]')) {
                    row.remove();
                    updateNames();
                }
            });
            form.addEventListener('submit', updateNames);
            updateNames();
        })();
    </script>
</x-app-layout>
