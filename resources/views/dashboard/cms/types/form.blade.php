<x-app-layout>
    <x-header-title :title="$contentType->exists ? __('Edit Content Type') : __('Add Content Type')" />

    <div class="mt-5 rounded border bg-white p-6 shadow">
        @if ($errors->any())
            <div class="mb-5 rounded border border-red-400 bg-red-50 px-4 py-3 text-red-700" role="alert">
                <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        <form id="cms-type-form" method="POST"
            action="{{ $contentType->exists ? route('admin.cms.types.update', $contentType) : route('admin.cms.types.store') }}"
            class="space-y-6">
            @csrf
            @if ($contentType->exists) @method('PUT') @endif

            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block font-medium" for="name">Name</label>
                    <input class="input input-bordered w-full" id="name" name="name" maxlength="120"
                        value="{{ old('name', $contentType->name) }}" required>
                    @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="mb-1 block font-medium" for="slug">URL slug</label>
                    <input class="input input-bordered w-full" id="slug" name="slug" maxlength="120"
                        value="{{ old('slug', $contentType->slug) }}" placeholder="case-studies" required>
                    @error('slug')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="mb-1 block font-medium" for="singular_label">Singular label</label>
                    <input class="input input-bordered w-full" id="singular_label" name="singular_label" maxlength="120"
                        value="{{ old('singular_label', $contentType->singular_label) }}" placeholder="Case Study" required>
                    @error('singular_label')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="mb-1 block font-medium" for="plural_label">Plural label</label>
                    <input class="input input-bordered w-full" id="plural_label" name="plural_label" maxlength="120"
                        value="{{ old('plural_label', $contentType->plural_label) }}" placeholder="Case Studies" required>
                    @error('plural_label')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <section>
                <div class="mb-3 flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-xl font-semibold">Custom fields</h2>
                        <p class="text-sm text-gray-500">Choose a field type and mark it required when needed.</p>
                    </div>
                    <button class="btn btn-outline btn-success" id="add-field" type="button">Add field</button>
                </div>
                @error('fields')<p class="mb-3 text-sm text-red-600">{{ $message }}</p>@enderror
                <div id="cms-fields" class="space-y-3">
                    @foreach (old('fields', $contentType->fields ?? []) as $field)
                        @include('dashboard.cms.types.field-row', ['field' => $field])
                    @endforeach
                </div>
            </section>

            <template id="cms-field-template">
                @include('dashboard.cms.types.field-row', ['field' => []])
            </template>

            <div class="space-y-3">
                <label class="flex items-center gap-3">
                    <input type="hidden" name="is_public" value="0">
                    <input class="checkbox checkbox-success" type="checkbox" name="is_public" value="1"
                        @checked(old('is_public', $contentType->is_public))>
                    <span>Allow published entries to appear publicly</span>
                </label>
                <label class="flex items-center gap-3">
                    <input type="hidden" name="has_archive" value="0">
                    <input class="checkbox checkbox-success" type="checkbox" name="has_archive" value="1"
                        @checked(old('has_archive', $contentType->has_archive))>
                    <span>Provide a public archive at <code>/content/{slug}</code></span>
                </label>
            </div>

            <div class="flex justify-end gap-3">
                <a class="btn btn-neutral" href="{{ route('admin.cms.types.index') }}">Cancel</a>
                <button class="btn btn-primary" type="submit">{{ $contentType->exists ? 'Save Changes' : 'Create Type' }}</button>
            </div>
        </form>
    </div>

    <script>
        (() => {
            const form = document.getElementById('cms-type-form');
            const fields = document.getElementById('cms-fields');
            const template = document.getElementById('cms-field-template');
            const updateNames = () => {
                Array.from(fields.children).forEach((row, index) => {
                    row.querySelectorAll('[data-field]').forEach((input) => {
                        input.name = `fields[${index}][${input.dataset.field}]`;
                    });
                });
            };

            document.getElementById('add-field').addEventListener('click', () => {
                fields.appendChild(template.content.cloneNode(true));
                updateNames();
            });
            fields.addEventListener('click', (event) => {
                const row = event.target.closest('[data-cms-field]');
                if (row && event.target.closest('[data-remove-field]')) {
                    row.remove();
                    updateNames();
                }
            });
            form.addEventListener('submit', updateNames);
            updateNames();
        })();
    </script>
</x-app-layout>
